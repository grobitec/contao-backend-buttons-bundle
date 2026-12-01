<?php

declare(strict_types=1);

namespace Grobitec\ContaoBackendButtonsBundle\EventListener;

use Contao\CoreBundle\DependencyInjection\Attribute\AsHook;
use Contao\CoreBundle\Routing\ScopeMatcher;
use Grobitec\ContaoBackendButtonsBundle\Service\BackendOperationsService;
use Symfony\Component\HttpFoundation\RequestStack;

/**
 * loadDataContainer-Hook Listener.
 *
 * Wird mit niedriger Priorität (-512) ausgeführt – also NACH dem
 * DefaultOperationsListener (200), NACH Drittanbieter-Hooks (Standard 0)
 * und NACH dem DefaultLabelsListener (-255).
 *
 * Dadurch sind sowohl sämtliche Contao-Standard-Operationen als auch eigene
 * Operationen anderer Erweiterungen samt deren Übersetzungen bereits vorhanden.
 *
 * 1. Erstellt vor jeder Änderung einen Snapshot der nativen Operationen.
 * 2. Wendet für konfigurierte Tabellen die gewünschte Sichtbarkeit ('primary' => true/false)
 *    auf alle Operationen an – sowohl für Core- als auch für Drittanbieter-Tabellen.
 */
#[AsHook('loadDataContainer', priority: -512)]
class BackendButtonsListener
{
    public function __construct(
        private readonly BackendOperationsService $operationsService,
        private readonly ScopeMatcher $scopeMatcher,
        private readonly RequestStack $requestStack,
    ) {
    }

    public function __invoke(string $table): void
    {
        if ('tl_settings' === $table || !isset($GLOBALS['TL_DCA'][$table])) {
            return;
        }

        // CSS für das saubere Verhalten der Icon-Leiste bei Platzmangel einmalig im Backend injizieren
        $this->injectBackendCss();

        // 1. Nativen Zustand (vor Mutation) für diese Tabelle festhalten
        $this->operationsService->snapshotTableOperations($table);

        // 2. Konfigurierte Sichtbarkeit aus tl_settings lesen
        $visibleOperations = $this->operationsService->getConfiguredVisibleOperations($table);

        if (null === $visibleOperations) {
            return;
        }

        // 3. Sichtbarkeit auf alle vorhandenen Operationen anwenden
        $this->applyOperationsVisibility($table, $visibleOperations);

        // 4. Falls andere Erweiterungen erst im config.onload_callback Operationen ergänzen,
        //    Sichtbarkeit am Ende der onload-Kette nochmals anwenden.
        $GLOBALS['TL_DCA'][$table]['config']['onload_callback']['gt_backend_buttons'] = function () use ($table): void {
            $configured = $this->operationsService->getConfiguredVisibleOperations($table);

            if (null !== $configured) {
                $this->applyOperationsVisibility($table, $configured);
            }
        };
    }

    /**
     * Setzt 'primary' => true für gewünschte sichtbare Operationen und 'primary' => false
     * für Operationen, die ins Dropdown-Menü verschoben werden sollen.
     *
     * Hinweis zu Contao 5.7: Durch das explizite Setzen von booleschem false (statt unset)
     * bleibt $has_primary im DataContainerOperationsBuilder true, sodass selbst beim
     * Ausblenden ALLER Buttons das Dropdown-Menü korrekt angezeigt wird.
     *
     * @param string   $table             Der Tabellenname (z. B. 'tl_page' oder 'tl_my_extension')
     * @param string[] $visibleOperations Liste der Operationsnamen, die direkt sichtbar sein sollen
     */
    private function applyOperationsVisibility(string $table, array $visibleOperations): void
    {
        if (!isset($GLOBALS['TL_DCA'][$table]['list']['operations']) || !\is_array($GLOBALS['TL_DCA'][$table]['list']['operations'])) {
            return;
        }

        foreach ($GLOBALS['TL_DCA'][$table]['list']['operations'] as $operationName => &$operationConfig) {
            if (!\is_array($operationConfig) || 'new' === $operationName) {
                continue;
            }

            $operationConfig['primary'] = \in_array($operationName, $visibleOperations, true);
        }

        unset($operationConfig);
    }

    /**
     * Injiziert das Backend-CSS einmalig pro Backend-Request über ScopeMatcher
     * (Contao 5-kompatibel ohne entferntes TL_MODE).
     */
    private function injectBackendCss(): void
    {
        if (isset($GLOBALS['TL_HEAD']['gt_backend_buttons_css'])) {
            return;
        }

        $request = $this->requestStack->getCurrentRequest();

        if (null === $request || !$this->scopeMatcher->isBackendRequest($request)) {
            return;
        }

        $GLOBALS['TL_HEAD']['gt_backend_buttons_css'] = '<style>
            .tl_listing .operations > ul {
                display: flex;
                flex-wrap: nowrap;
            }
            .tl_listing .operations > ul > li {
                flex-shrink: 1;
                min-width: 0;
                overflow: hidden;
            }
            .tl_listing .operations > ul > li:has(> .edit),
            .tl_listing .operations > ul > li:has(> .children),
            .tl_listing .operations > ul > li.operations-menu-container {
                flex-shrink: 0;
                overflow: visible;
            }
        </style>';
    }

    /**
     * Gibt die klassischen Legacy-Tabellen und ihre Feldnamen zurück (Abwärtskompatibilität).
     *
     * @return array<string, string>
     */
    public static function getTableFieldMap(): array
    {
        return BackendOperationsService::LEGACY_TABLE_FIELD_MAP;
    }
}
