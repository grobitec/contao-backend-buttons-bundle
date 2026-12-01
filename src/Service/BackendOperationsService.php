<?php

declare(strict_types=1);

namespace Grobitec\ContaoBackendButtonsBundle\Service;

use Contao\Config;
use Contao\Controller;
use Contao\CoreBundle\Framework\ContaoFramework;
use Contao\DC_File;
use Contao\StringUtil;
use Contao\System;
use Symfony\Component\Config\FileLocator;
use Symfony\Contracts\Service\ResetInterface;

/**
 * Zentrale Erkennungs- und Konfigurations-Registry für Backend-Operationen.
 *
 * Erkennt automatisch alle im Contao-Backend registrierten Tabellen ($GLOBALS['BE_MOD']
 * inkl. Tabellen aus Drittanbieter-Erweiterungen) sowie sämtliche darauf definierten
 * Listen-Operationen ($GLOBALS['TL_DCA'][$table]['list']['operations']).
 *
 * Speichert pro Request einen Snapshot der ursprünglichen (nativen) Operationen,
 * bevor der BackendButtonsListener den 'primary'-Status anpasst. Dadurch bleiben
 * die Standard-Sichtbarkeiten von Contao und Drittanbieter-Erweiterungen bekannt.
 */
class BackendOperationsService implements ResetInterface
{
    /**
     * Aktuelle Konfigurationsversion (v2 = vollständige Liste aller sichtbaren Operationen,
     * inklusive der standardmäßig primären Buttons wie Bearbeiten/Sichtbarkeit).
     */
    public const CONFIG_VERSION = 2;

    /**
     * Config-Key für die gespeicherte Konfigurationsversion in localconfig.php.
     */
    public const CONFIG_VERSION_KEY = 'gtBtnConfigVersion';

    /**
     * Prefix für dynamisch erzeugte Einstellungsfelder neuer Tabellen.
     */
    public const DYNAMIC_FIELD_PREFIX = 'gtBtnTable_';

    /**
     * Bestehende Zuordnung (v1.x): Feldname in tl_settings → Tabellenname.
     * Wird für 100 % Abwärtskompatibilität zu bestehenden localconfig.php-Einträgen beibehalten.
     *
     * @var array<string, string>
     */
    public const LEGACY_TABLE_FIELD_MAP = [
        'gtBtnPages'        => 'tl_page',
        'gtBtnArticles'     => 'tl_article',
        'gtBtnContent'      => 'tl_content',
        'gtBtnNewsArchives' => 'tl_news_archive',
        'gtBtnNews'         => 'tl_news',
        'gtBtnCalendars'    => 'tl_calendar',
        'gtBtnEvents'       => 'tl_calendar_events',
        'gtBtnMembers'      => 'tl_member',
        'gtBtnFaq'          => 'tl_faq',
        'gtBtnFiles'        => 'tl_files',
    ];

    /**
     * Invertierte Legacy-Zuordnung: Tabellenname → Feldname.
     *
     * @var array<string, string>|null
     */
    private static array|null $legacyReverseMap = null;

    /**
     * Pro-Request-Snapshot der nativen Operationen je Tabelle (vor Mutation durch dieses Bundle).
     *
     * @var array<string, array{
     *     operations: array<string, array{label: string, nativePrimary: bool}>,
     *     nativePrimaryNames: list<string>,
     * }>
     */
    private array $nativeSnapshots = [];

    public function __construct(
        private readonly ContaoFramework $framework,
        private readonly FileLocator $resourceLocator,
    ) {
    }

    public function reset(): void
    {
        $this->nativeSnapshots = [];
    }

    /**
     * Gibt den tl_settings-Feldnamen für eine beliebige Tabelle zurück.
     * Für die 10 klassischen Tabellen werden die bisherigen Feldnamen (gtBtnPages etc.) verwendet,
     * für alle weiteren (Core- und Drittanbieter-)Tabellen gtBtnTable_<tabellenname>.
     */
    public function getFieldNameForTable(string $table): string
    {
        if (null === self::$legacyReverseMap) {
            self::$legacyReverseMap = array_flip(self::LEGACY_TABLE_FIELD_MAP);
        }

        if (isset(self::$legacyReverseMap[$table])) {
            return self::$legacyReverseMap[$table];
        }

        $sanitized = preg_replace('/[^a-zA-Z0-9_]/', '_', $table) ?? $table;

        return self::DYNAMIC_FIELD_PREFIX . $sanitized;
    }

    /**
     * Prüft, ob es sich um eines der 10 klassischen v1-Felder handelt.
     */
    public function isLegacyField(string $fieldName): bool
    {
        return isset(self::LEGACY_TABLE_FIELD_MAP[$fieldName]);
    }

    /**
     * Prüft, ob die gespeicherte Konfiguration noch aus Version 1.x stammt.
     */
    public function isLegacyConfig(): bool
    {
        return (int) Config::get(self::CONFIG_VERSION_KEY) < self::CONFIG_VERSION;
    }

    /**
     * Erstellt einmalig pro Request einen Snapshot der ursprünglichen Operationen einer Tabelle,
     * BEVOR BackendButtonsListener 'primary' verändert.
     */
    public function snapshotTableOperations(string $table): void
    {
        if (isset($this->nativeSnapshots[$table])) {
            return;
        }

        $rawOperations = $GLOBALS['TL_DCA'][$table]['list']['operations'] ?? null;

        if (!\is_array($rawOperations)) {
            $this->nativeSnapshots[$table] = [
                'operations' => [],
                'nativePrimaryNames' => [],
            ];

            return;
        }

        // In Contao 5.7 gilt: Hat KEINE Operation einen gesetzten 'primary'-Wert (ungleich null),
        // greift der Legacy-Fallback und ALLE Operationen werden direkt sichtbar gerendert.
        $hasAnyPrimaryKey = false;
        foreach ($rawOperations as $opName => $opConfig) {
            if (!\is_array($opConfig) || 'new' === $opName) {
                continue;
            }

            if (\array_key_exists('primary', $opConfig) && null !== $opConfig['primary']) {
                $hasAnyPrimaryKey = true;
                break;
            }
        }

        $operations = [];
        $nativePrimaryNames = [];

        foreach ($rawOperations as $opName => $opConfig) {
            if (!\is_array($opConfig) || 'new' === $opName || !\is_string($opName) || '' === $opName) {
                continue;
            }

            $isNativePrimary = $hasAnyPrimaryKey
                ? (bool) ($opConfig['primary'] ?? false)
                : true;

            $operations[$opName] = [
                'label' => $this->resolveOperationLabel($table, $opName, $opConfig),
                'nativePrimary' => $isNativePrimary,
            ];

            if ($isNativePrimary) {
                $nativePrimaryNames[] = $opName;
            }
        }

        $this->nativeSnapshots[$table] = [
            'operations' => $operations,
            'nativePrimaryNames' => $nativePrimaryNames,
        ];
    }

    /**
     * Gibt die gespeicherten Snapshot-Daten für eine Tabelle zurück.
     *
     * @return array{
     *     operations: array<string, array{label: string, nativePrimary: bool}>,
     *     nativePrimaryNames: list<string>,
     * }
     */
    public function getTableSnapshot(string $table): array
    {
        if (!isset($this->nativeSnapshots[$table])) {
            $this->snapshotTableOperations($table);
        }

        return $this->nativeSnapshots[$table];
    }

    /**
     * Ermittelt die effektiv sichtbaren Operationen für eine Tabelle aus tl_settings.
     *
     * Gibt null zurück, wenn der Benutzer diese Tabelle noch nie konfiguriert hat
     * (in diesem Fall bleiben die Contao-/Erweiterungs-Defaults unverändert).
     *
     * @return list<string>|null
     */
    public function getConfiguredVisibleOperations(string $table): array|null
    {
        $fieldName = $this->getFieldNameForTable($table);

        if (!Config::has($fieldName)) {
            return null;
        }

        $rawValue = Config::get($fieldName);
        $savedOps = array_values(array_filter(
            StringUtil::deserialize($rawValue, true),
            static fn (mixed $v): bool => \is_string($v) && '' !== $v
        ));

        // Abwärtskompatibilität zu v1.x:
        // In v1.x wurden nur ZUSÄTZLICHE (nicht-primäre) Operationen gespeichert.
        // Solange gtBtnConfigVersion < 2 ist, bleiben nativ primäre Buttons erhalten.
        if ($this->isLegacyConfig() && $this->isLegacyField($fieldName)) {
            if (empty($savedOps)) {
                return null;
            }

            $snapshot = $this->getTableSnapshot($table);

            return array_values(array_unique(array_merge($snapshot['nativePrimaryNames'], $savedOps)));
        }

        return $savedOps;
    }

    /**
     * Liefert die vorausgewählten Checkbox-Werte für tl_settings (load_callback).
     *
     * - Noch nicht konfiguriert → alle nativ primären Operationen vorausgewählt.
     * - Legacy v1.x konfiguriert → nativ primäre + gespeicherte Extra-Operationen.
     * - v2 konfiguriert → exakt die gespeicherten Operationen (auch [] wenn alle abgewählt).
     *
     * @return list<string>
     */
    public function getSettingsCheckboxValue(string $table, string $fieldName): array
    {
        $snapshot = $this->getTableSnapshot($table);

        if (!Config::has($fieldName)) {
            return $snapshot['nativePrimaryNames'];
        }

        $savedOps = array_values(array_filter(
            StringUtil::deserialize(Config::get($fieldName), true),
            static fn (mixed $v): bool => \is_string($v) && '' !== $v
        ));

        if ($this->isLegacyConfig() && $this->isLegacyField($fieldName)) {
            return array_values(array_unique(array_merge($snapshot['nativePrimaryNames'], $savedOps)));
        }

        return $savedOps;
    }

    /**
     * Ermittelt alle im Contao-Backend verfügbaren Tabellen (Core + Drittanbieter-Erweiterungen)
     * samt ihren erkannten Operationen und übersetzten Labels.
     *
     * @return list<array{
     *     table: string,
     *     fieldName: string,
     *     label: string,
     *     description: string,
     *     operations: array<string, array{label: string, nativePrimary: bool}>,
     *     nativePrimaryNames: list<string>,
     * }>
     */
    public function discoverBackendTables(): array
    {
        $controllerAdapter = $this->framework->getAdapter(Controller::class);
        $systemAdapter = $this->framework->getAdapter(System::class);

        $systemAdapter->loadLanguageFile('modules');
        $systemAdapter->loadLanguageFile('default');
        $systemAdapter->loadLanguageFile('tl_settings');

        // 1. Alle Tabellen aus $GLOBALS['BE_MOD'] sammeln (inkl. Drittanbieter-Module)
        /** @var array<string, array{group: string, module: string, isPrimaryTable: bool}> $tableMeta */
        $tableMeta = [];

        foreach ($GLOBALS['BE_MOD'] ?? [] as $groupKey => $modules) {
            if (!\is_array($modules)) {
                continue;
            }

            foreach ($modules as $moduleKey => $moduleConfig) {
                if (!\is_array($moduleConfig) || empty($moduleConfig['tables']) || !\is_array($moduleConfig['tables'])) {
                    continue;
                }

                foreach (array_values($moduleConfig['tables']) as $index => $table) {
                    if (!\is_string($table) || '' === $table || 'tl_settings' === $table) {
                        continue;
                    }

                    if (!isset($tableMeta[$table])) {
                        $tableMeta[$table] = [
                            'group' => (string) $groupKey,
                            'module' => (string) $moduleKey,
                            'isPrimaryTable' => 0 === $index,
                        ];
                    }
                }
            }
        }

        // 2. Reihenfolge bestimmen: Klassische 10 Tabellen zuerst (sofern installiert),
        //    danach alle weiteren Tabellen in der Reihenfolge aus $GLOBALS['BE_MOD'].
        $orderedTables = [];
        foreach (self::LEGACY_TABLE_FIELD_MAP as $legacyTable) {
            if (isset($tableMeta[$legacyTable])) {
                $orderedTables[] = $legacyTable;
            }
        }
        foreach (array_keys($tableMeta) as $table) {
            if (!\in_array($table, $orderedTables, true)) {
                $orderedTables[] = $table;
            }
        }

        // 3. DCAs sicher laden (inkl. evtl. Kindtabellen aus config.ctable) und Operationen auslesen
        $discovered = [];
        $processed = [];

        for ($i = 0; $i < \count($orderedTables); ++$i) {
            $table = $orderedTables[$i];

            if (isset($processed[$table]) || 'tl_settings' === $table) {
                continue;
            }
            $processed[$table] = true;

            if (!$this->dcaExists($table)) {
                continue;
            }

            try {
                $controllerAdapter->loadDataContainer($table);
                $systemAdapter->loadLanguageFile($table);
            } catch (\Throwable) {
                // Eine fehlerhafte Drittanbieter-DCA darf System → Einstellungen niemals blockieren
                continue;
            }

            // DC_File-Tabellen (z. B. eigene Einstellungs-Tabellen) besitzen keine Listenansicht
            $driver = $GLOBALS['TL_DCA'][$table]['config']['dataContainer'] ?? null;
            if (\is_string($driver) && is_a($driver, DC_File::class, true)) {
                continue;
            }

            // Eventuelle Kindtabellen (ctable), die nicht direkt in BE_MOD stehen, ebenfalls prüfen
            foreach ($GLOBALS['TL_DCA'][$table]['config']['ctable'] ?? [] as $childTable) {
                if (\is_string($childTable) && '' !== $childTable && !isset($processed[$childTable]) && 'tl_settings' !== $childTable) {
                    if (!isset($tableMeta[$childTable])) {
                        $tableMeta[$childTable] = [
                            'group' => $tableMeta[$table]['group'] ?? 'content',
                            'module' => $tableMeta[$table]['module'] ?? $table,
                            'isPrimaryTable' => false,
                        ];
                    }
                    $orderedTables[] = $childTable;
                }
            }

            // Snapshot sicherstellen (wird regulär durch BackendButtonsListener erstellt)
            $snapshot = $this->getTableSnapshot($table);

            if (empty($snapshot['operations'])) {
                continue;
            }

            $fieldName = $this->getFieldNameForTable($table);
            $meta = $tableMeta[$table] ?? ['group' => '', 'module' => $table, 'isPrimaryTable' => true];
            [$label, $description] = $this->resolveTableLabel($table, $fieldName, $meta);

            $discovered[] = [
                'table' => $table,
                'fieldName' => $fieldName,
                'label' => $label,
                'description' => $description,
                'operations' => $snapshot['operations'],
                'nativePrimaryNames' => $snapshot['nativePrimaryNames'],
            ];
        }

        return $discovered;
    }

    /**
     * Prüft ohne Deprecation-Warnung, ob für eine Tabelle überhaupt eine DCA-Definition existiert.
     */
    private function dcaExists(string $table): bool
    {
        if (isset($GLOBALS['TL_DCA'][$table])) {
            return true;
        }

        try {
            $files = $this->resourceLocator->locate('dca/' . $table . '.php', null, false);

            return !empty($files);
        } catch (\InvalidArgumentException) {
            return false;
        }
    }

    /**
     * Löst das benutzerfreundliche Label einer Operation auf.
     *
     * Reihenfolge:
     * 1. Direktes 'label' in der Operations-Definition (von Contao/Erweiterung oder DefaultLabelsListener)
     * 2. $GLOBALS['TL_LANG'][$table][$opName]
     * 3. $GLOBALS['TL_LANG']['DCA'][$opName]
     * 4. Fallback $GLOBALS['TL_LANG']['tl_settings']['gtBtnOptions'][$opName]
     * 5. Technischer Schlüssel ($opName)
     *
     * @param array<string, mixed> $operationConfig
     */
    private function resolveOperationLabel(string $table, string $operationName, array $operationConfig): string
    {
        $candidates = [
            $operationConfig['label'] ?? null,
            $GLOBALS['TL_LANG'][$table][$operationName] ?? null,
            $GLOBALS['TL_LANG']['DCA'][$operationName] ?? null,
        ];

        foreach ($candidates as $candidate) {
            if (\is_array($candidate)) {
                $text = $candidate[0] ?? $candidate[1] ?? null;
                if (\is_string($text) && '' !== trim($text)) {
                    return $this->cleanLabelPlaceholder($text);
                }
            } elseif (\is_string($candidate) && '' !== trim($candidate)) {
                return $this->cleanLabelPlaceholder($candidate);
            }
        }

        if (isset($GLOBALS['TL_LANG']['tl_settings']['gtBtnOptions'][$operationName])) {
            return (string) $GLOBALS['TL_LANG']['tl_settings']['gtBtnOptions'][$operationName];
        }

        return $operationName;
    }

    /**
     * Entfernt Platzhalter wie "ID %s" oder "%s", falls eine Erweiterung nur einen Titel-String
     * (Index 1) statt eines kurzen Button-Labels (Index 0) gepflegt hat.
     */
    private function cleanLabelPlaceholder(string $label): string
    {
        $cleaned = preg_replace('/\s*\bID\s*%s\b/u', '', $label) ?? $label;
        $cleaned = str_replace('%s', '', $cleaned);
        $cleaned = preg_replace('/\s{2,}/', ' ', $cleaned) ?? $cleaned;

        return trim($cleaned);
    }

    /**
     * Löst Titel und Beschreibung für das Einstellungsfeld einer Tabelle auf.
     *
     * @param array{group: string, module: string, isPrimaryTable: bool} $meta
     *
     * @return array{0: string, 1: string}
     */
    private function resolveTableLabel(string $table, string $fieldName, array $meta): array
    {
        // 1. Explizite Übersetzung für das Feld (z. B. gtBtnPages)
        $fieldLang = $GLOBALS['TL_LANG']['tl_settings'][$fieldName] ?? null;
        if (\is_array($fieldLang) && !empty($fieldLang[0])) {
            return [
                (string) $fieldLang[0],
                (string) ($fieldLang[1] ?? $this->buildGenericDescription($table)),
            ];
        }

        // 2. Explizite Tabellen-Übersetzung aus unseren Sprachdateien (z. B. tl_form, tl_theme ...)
        $tableLang = $GLOBALS['TL_LANG']['tl_settings']['gtBtnTables'][$table] ?? null;
        if (\is_string($tableLang) && '' !== $tableLang) {
            return [
                \sprintf('%s (%s)', $tableLang, $table),
                $this->buildGenericDescription($table),
            ];
        }

        // 3. Übersetzung des zugehörigen Backend-Moduls ($GLOBALS['TL_LANG']['MOD'][$module])
        $modLang = $GLOBALS['TL_LANG']['MOD'][$meta['module']] ?? null;
        $modLabel = \is_array($modLang) ? ($modLang[0] ?? null) : (\is_string($modLang) ? $modLang : null);

        if (\is_string($modLabel) && '' !== $modLabel) {
            if ($meta['isPrimaryTable']) {
                return [
                    \sprintf('%s (%s)', $modLabel, $table),
                    $this->buildGenericDescription($table),
                ];
            }

            return [
                \sprintf('%s – %s', $modLabel, $table),
                $this->buildGenericDescription($table),
            ];
        }

        // 4. Fallback: Technischer Tabellenname
        return [
            $table,
            $this->buildGenericDescription($table),
        ];
    }

    private function buildGenericDescription(string $table): string
    {
        $template = $GLOBALS['TL_LANG']['tl_settings']['gtBtnTableDescription']
            ?? 'Wählen Sie die Operationen, die in der Tabelle "%s" direkt als Button sichtbar sein sollen.';

        return \sprintf((string) $template, $table);
    }
}
