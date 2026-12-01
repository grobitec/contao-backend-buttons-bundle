<?php

declare(strict_types=1);

/*
 * Deutsche Übersetzungen für die tl_settings-Felder.
 */

// ─── Legende ─────────────────────────────────────────────────────────────────
$GLOBALS['TL_LANG']['tl_settings']['gt_backend_buttons_legend'] = 'Backend-Buttons (direkt sichtbare Operationen)';

// ─── Allgemeine Hinweise & Reset ─────────────────────────────────────────────
$GLOBALS['TL_LANG']['tl_settings']['gtBtnDefaultHint']      = 'Standard';
$GLOBALS['TL_LANG']['tl_settings']['gtBtnTableDescription'] = 'Wählen Sie die Operationen, die in der Tabelle „%s" direkt als Button sichtbar sein sollen. Abgewählte Operationen wandern ins Dropdown-Menü.';
$GLOBALS['TL_LANG']['tl_settings']['gtBtnReset']            = ['Alle Backend-Buttons zurücksetzen', 'Setzt alle Haken in diesem Abschnitt wieder auf die Standard-Sichtbarkeit von Contao bzw. den installierten Erweiterungen zurück.'];
$GLOBALS['TL_LANG']['tl_settings']['gtBtnResetButton']      = 'Alle auf Standard zurücksetzen';
$GLOBALS['TL_LANG']['tl_settings']['gtBtnResetConfirm']     = 'Möchten Sie wirklich alle Backend-Operationen auf die Standard-Sichtbarkeit zurücksetzen?';
$GLOBALS['TL_LANG']['tl_settings']['gtBtnResetSuccess']     = 'Alle Backend-Operationen wurden auf die Standard-Sichtbarkeit zurückgesetzt.';

// ─── Klassische Feld-Labels (v1.x-Kompatibilität) ────────────────────────────
$GLOBALS['TL_LANG']['tl_settings']['gtBtnPages']        = ['Seiten (tl_page)', 'Wählen Sie die Operationen, die in der Seitenstruktur direkt sichtbar sein sollen.'];
$GLOBALS['TL_LANG']['tl_settings']['gtBtnArticles']     = ['Artikel (tl_article)', 'Wählen Sie die Operationen, die in der Artikelliste direkt sichtbar sein sollen.'];
$GLOBALS['TL_LANG']['tl_settings']['gtBtnContent']      = ['Inhaltselemente (tl_content)', 'Wählen Sie die Operationen, die bei Inhaltselementen direkt sichtbar sein sollen.'];
$GLOBALS['TL_LANG']['tl_settings']['gtBtnNewsArchives'] = ['Nachrichtenarchive (tl_news_archive)', 'Wählen Sie die Operationen, die in der Nachrichtenarchiv-Liste direkt sichtbar sein sollen.'];
$GLOBALS['TL_LANG']['tl_settings']['gtBtnNews']         = ['Nachrichten (tl_news)', 'Wählen Sie die Operationen, die in der Nachrichtenliste direkt sichtbar sein sollen.'];
$GLOBALS['TL_LANG']['tl_settings']['gtBtnCalendars']    = ['Kalender (tl_calendar)', 'Wählen Sie die Operationen, die in der Kalender-Liste direkt sichtbar sein sollen.'];
$GLOBALS['TL_LANG']['tl_settings']['gtBtnEvents']       = ['Events (tl_calendar_events)', 'Wählen Sie die Operationen, die in der Eventliste direkt sichtbar sein sollen.'];
$GLOBALS['TL_LANG']['tl_settings']['gtBtnMembers']      = ['Mitglieder (tl_member)', 'Wählen Sie die Operationen, die in der Mitgliederliste direkt sichtbar sein sollen.'];
$GLOBALS['TL_LANG']['tl_settings']['gtBtnFaq']          = ['FAQ (tl_faq)', 'Wählen Sie die Operationen, die in der FAQ-Liste direkt sichtbar sein sollen.'];
$GLOBALS['TL_LANG']['tl_settings']['gtBtnFiles']        = ['Dateiverwaltung (tl_files)', 'Wählen Sie die Operationen, die in der Dateiverwaltung direkt sichtbar sein sollen.'];

// ─── Zusätzliche Core- & Erweiterungs-Tabellen ───────────────────────────────
$GLOBALS['TL_LANG']['tl_settings']['gtBtnTables'] = [
    'tl_form'                  => 'Formulare',
    'tl_form_field'            => 'Formularfelder',
    'tl_faq_category'          => 'FAQ-Kategorien',
    'tl_newsletter_channel'    => 'Newsletter-Verteiler',
    'tl_newsletter'            => 'Newsletter',
    'tl_newsletter_recipients' => 'Newsletter-Abonnenten',
    'tl_comments'              => 'Kommentare',
    'tl_theme'                 => 'Themes',
    'tl_module'                => 'Frontend-Module',
    'tl_layout'                => 'Seitenlayouts',
    'tl_image_size'            => 'Bildgrößen',
    'tl_image_size_item'       => 'Bildgrößen-Media-Queries',
    'tl_templates'             => 'Templates',
    'tl_member_group'          => 'Mitgliedergruppen',
    'tl_user'                  => 'Benutzer',
    'tl_user_group'            => 'Benutzergruppen',
    'tl_favorites'             => 'Favoriten',
    'tl_log'                   => 'System-Log',
    'tl_preview_link'          => 'Vorschaulinks',
    'tl_opt_in'                => 'Double Opt-In',
    'tl_undo'                  => 'Wiederherstellen',
    'tl_job'                   => 'Jobs',
];

// ─── Fallback-Übersetzungen für Standard-Operationen ─────────────────────────
$GLOBALS['TL_LANG']['tl_settings']['gtBtnOptions'] = [
    'edit'         => 'Bearbeiten',
    'children'     => 'Kindelemente',
    'toggle'       => 'Veröffentlichen/Unveröffentlichen',
    'copy'         => 'Kopieren',
    'copyChildren' => 'Kopieren mit Kindelementen',
    'cut'          => 'Verschieben',
    'delete'       => 'Löschen',
    'show'         => 'Details anzeigen',
    'versions'     => 'Versionen/Unterschiede',
    'articles'     => 'Artikel anzeigen',
];
