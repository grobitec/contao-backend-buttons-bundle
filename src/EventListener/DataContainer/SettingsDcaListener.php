<?php

declare(strict_types=1);

namespace Grobitec\ContaoBackendButtonsBundle\EventListener\DataContainer;

use Contao\Config;
use Contao\Controller;
use Contao\CoreBundle\DataContainer\PaletteManipulator;
use Contao\CoreBundle\DependencyInjection\Attribute\AsCallback;
use Contao\DataContainer;
use Contao\Input;
use Contao\Message;
use Contao\StringUtil;
use Contao\System;
use Grobitec\ContaoBackendButtonsBundle\Service\BackendOperationsService;
use Symfony\Contracts\Service\ResetInterface;

/**
 * Erzeugt die Einstellungsfelder für Backend-Buttons in tl_settings dynamisch.
 *
 * Beim Öffnen von "System → Einstellungen" werden automatisch alle im Backend
 * registrierten Tabellen (Core + Drittanbieter-Erweiterungen) sowie sämtliche
 * deren Listen-Operationen ermittelt und als Checkbox-Gruppen zur Palette hinzugefügt.
 */
class SettingsDcaListener implements ResetInterface
{
    private const RESET_FIELD_NAME = 'gtBtnReset';
    private const RESET_SUBMIT_NAME = 'gtBtnResetSubmit';

    /**
     * Speichert pro Request die beim Absenden validierten Feldwerte (für saubere v1→v2-Migration).
     *
     * @var array<string, list<string>>
     */
    private array $submittedValues = [];

    public function __construct(
        private readonly BackendOperationsService $operationsService,
    ) {
    }

    public function reset(): void
    {
        $this->submittedValues = [];
    }

    #[AsCallback(table: 'tl_settings', target: 'config.onload')]
    public function onLoad(DataContainer $dc): void
    {
        // Reset-Button wurde geklickt (POST innerhalb des tl_settings-Formulars inkl. Contao-CSRF-Prüfung)
        if ('tl_settings' === Input::post('FORM_SUBMIT') && null !== Input::post(self::RESET_SUBMIT_NAME)) {
            $this->resetAllBackendButtonSettings();
        }

        $discoveredTables = $this->operationsService->discoverBackendTables();

        if (empty($discoveredTables)) {
            return;
        }

        $defaultHint = (string) ($GLOBALS['TL_LANG']['tl_settings']['gtBtnDefaultHint'] ?? 'Standard');
        $fieldNames = [self::RESET_FIELD_NAME];

        // Reset-Button als eigenes Feld am Anfang des Abschnitts einfügen
        $GLOBALS['TL_DCA']['tl_settings']['fields'][self::RESET_FIELD_NAME] = [
            'label' => &$GLOBALS['TL_LANG']['tl_settings'][self::RESET_FIELD_NAME],
            'input_field_callback' => fn (DataContainer $dc): string => $this->renderResetButton($dc),
            'eval' => ['tl_class' => 'clr long'],
        ];

        foreach ($discoveredTables as $index => $tableInfo) {
            $table = $tableInfo['table'];
            $fieldName = $tableInfo['fieldName'];
            $fieldNames[] = $fieldName;

            $options = [];
            foreach ($tableInfo['operations'] as $opName => $opMeta) {
                $opLabel = $opMeta['label'];
                if ($opMeta['nativePrimary']) {
                    $opLabel .= ' (' . $defaultHint . ')';
                }
                $options[$opName] = $opLabel;
            }

            $GLOBALS['TL_DCA']['tl_settings']['fields'][$fieldName] = [
                'label' => [$tableInfo['label'], $tableInfo['description']],
                'inputType' => 'checkbox',
                'options' => $options,
                'eval' => [
                    'multiple' => true,
                    'isAssociative' => true,
                    'tl_class' => 0 === $index % 2 ? 'clr w50' : 'w50',
                ],
                'load_callback' => [
                    fn (mixed $value): array => $this->operationsService->getSettingsCheckboxValue($table, $fieldName),
                ],
                'save_callback' => [
                    function (mixed $value) use ($fieldName): string {
                        $normalized = array_values(array_filter(
                            StringUtil::deserialize($value, true),
                            static fn (mixed $v): bool => \is_string($v) && '' !== $v
                        ));

                        $this->submittedValues[$fieldName] = $normalized;

                        // Immer als serialisiertes Array speichern (auch 'a:0:{}' wenn alle abgewählt wurden),
                        // damit "bewusst alle ausblenden" klar von "noch nie konfiguriert" unterscheidbar bleibt.
                        return serialize($normalized);
                    },
                ],
            ];
        }

        PaletteManipulator::create()
            ->addLegend('gt_backend_buttons_legend', 'global_legend', PaletteManipulator::POSITION_AFTER)
            ->addField($fieldNames, 'gt_backend_buttons_legend', PaletteManipulator::POSITION_APPEND)
            ->applyToPalette('default', 'tl_settings')
        ;
    }

    /**
     * Rendert den Button zum Zurücksetzen aller Backend-Operationen inkl. Sicherheitsabfrage.
     */
    public function renderResetButton(DataContainer $dc): string
    {
        $label = (string) ($GLOBALS['TL_LANG']['tl_settings'][self::RESET_FIELD_NAME][0] ?? 'Alle Backend-Buttons zurücksetzen');
        $buttonText = (string) ($GLOBALS['TL_LANG']['tl_settings']['gtBtnResetButton'] ?? 'Alle auf Standard zurücksetzen');
        $confirmText = (string) ($GLOBALS['TL_LANG']['tl_settings']['gtBtnResetConfirm']
            ?? 'Möchten Sie wirklich alle Backend-Operationen auf die Standard-Sichtbarkeit zurücksetzen?');

        $escapedConfirm = StringUtil::specialchars(str_replace(['\\', "'"], ['\\\\', "\\'"], $confirmText), false, true);

        return \sprintf(
            '<div class="widget clr long">'
            . '<h3>%s</h3>'
            . '<button type="submit" name="%s" value="1" class="tl_submit" onclick="if(!confirm(\'%s\'))return false">%s</button>'
            . '%s'
            . '</div>',
            StringUtil::specialchars($label),
            self::RESET_SUBMIT_NAME,
            $escapedConfirm,
            StringUtil::specialchars($buttonText),
            $dc->help()
        );
    }

    #[AsCallback(table: 'tl_settings', target: 'config.onsubmit', priority: -512)]
    public function onSubmit(DataContainer $dc): void
    {
        if ($this->operationsService->isLegacyConfig()) {
            // Einmalige Migration bestehender v1.x-Konfigurationen in das v2-Format:
            // Bestehende Legacy-Felder übernehmen ihre vollständige Auswahl (inkl. nativ primärer Buttons).
            foreach (BackendOperationsService::LEGACY_TABLE_FIELD_MAP as $legacyField => $legacyTable) {
                if (!Config::has($legacyField)) {
                    continue;
                }

                $migratedValue = $this->submittedValues[$legacyField]
                    ?? $this->operationsService->getSettingsCheckboxValue($legacyTable, $legacyField);

                Config::persist($legacyField, serialize($migratedValue));
                Config::set($legacyField, $migratedValue);
            }

            Config::persist(BackendOperationsService::CONFIG_VERSION_KEY, BackendOperationsService::CONFIG_VERSION);
            Config::set(BackendOperationsService::CONFIG_VERSION_KEY, BackendOperationsService::CONFIG_VERSION);
        }

        // Contao schreibt Änderungen aus Config::persist() regulär erst in Config::__destruct() –
        // also NACH Response::send() / fastcgi_finish_request(). Bei schnellen Redirects
        // (insbesondere Hotwire Turbo im Contao-5.7-Backend) lädt der folgende GET-Request
        // dadurch noch die alte localconfig.php. Durch explizites Speichern hier im onsubmit_callback
        // wird localconfig.php garantiert VOR dem 303-Redirect geschrieben und im OPcache invalidiert.
        $this->flushLocalConfigIfModified();
    }

    /**
     * Entfernt sämtliche gespeicherten Backend-Button-Einstellungen aus localconfig.php,
     * schreibt die Datei sofort auf die Platte und lädt die Einstellungsseite neu.
     */
    private function resetAllBackendButtonSettings(): never
    {
        System::loadLanguageFile('tl_settings');

        $keysToRemove = array_keys(BackendOperationsService::LEGACY_TABLE_FIELD_MAP);
        $keysToRemove[] = BackendOperationsService::CONFIG_VERSION_KEY;

        foreach (array_keys($GLOBALS['TL_CONFIG'] ?? []) as $configKey) {
            if (\is_string($configKey) && str_starts_with($configKey, BackendOperationsService::DYNAMIC_FIELD_PREFIX)) {
                $keysToRemove[] = $configKey;
            }
        }

        foreach (array_unique($keysToRemove) as $key) {
            if (Config::has($key)) {
                Config::remove($key);
                unset($GLOBALS['TL_CONFIG'][$key]);
            }
        }

        $this->flushLocalConfigIfModified();

        $confirmation = (string) ($GLOBALS['TL_LANG']['tl_settings']['gtBtnResetSuccess']
            ?? 'Alle Backend-Operationen wurden auf die Standard-Sichtbarkeit zurückgesetzt.');

        Message::addConfirmation($confirmation);
        Controller::reload();
    }

    /**
     * Schreibt ausstehende Config-Änderungen sofort auf die Platte, sofern Config tatsächlich
     * als geändert markiert ist (wichtig, da Config::save() ohne vorheriges markModified()
     * ein leeres $arrData schreiben würde).
     */
    private function flushLocalConfigIfModified(): void
    {
        $config = Config::getInstance();
        $isModifiedProperty = new \ReflectionProperty(Config::class, 'blnIsModified');

        if (true === $isModifiedProperty->getValue($config)) {
            $config->save();
        }
    }
}
