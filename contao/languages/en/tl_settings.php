<?php

declare(strict_types=1);

/*
 * English translations for the tl_settings fields.
 */

// ─── Legend ──────────────────────────────────────────────────────────────────
$GLOBALS['TL_LANG']['tl_settings']['gt_backend_buttons_legend'] = 'Backend buttons (directly visible operations)';

// ─── General hints & reset ───────────────────────────────────────────────────
$GLOBALS['TL_LANG']['tl_settings']['gtBtnDefaultHint']      = 'default';
$GLOBALS['TL_LANG']['tl_settings']['gtBtnTableDescription'] = 'Select the operations that should be directly visible as buttons in table "%s". Unchecked operations will appear in the dropdown menu.';
$GLOBALS['TL_LANG']['tl_settings']['gtBtnReset']            = ['Reset all backend buttons', 'Resets all checkboxes in this section back to the default visibility of Contao and installed extensions.'];
$GLOBALS['TL_LANG']['tl_settings']['gtBtnResetButton']      = 'Reset all to defaults';
$GLOBALS['TL_LANG']['tl_settings']['gtBtnResetConfirm']     = 'Do you really want to reset all backend operations to their default visibility?';
$GLOBALS['TL_LANG']['tl_settings']['gtBtnResetSuccess']     = 'All backend operations have been reset to their default visibility.';

// ─── Classic field labels (v1.x compatibility) ───────────────────────────────
$GLOBALS['TL_LANG']['tl_settings']['gtBtnPages']        = ['Pages (tl_page)', 'Select the operations that should be directly visible in the page tree.'];
$GLOBALS['TL_LANG']['tl_settings']['gtBtnArticles']     = ['Articles (tl_article)', 'Select the operations that should be directly visible in the article list.'];
$GLOBALS['TL_LANG']['tl_settings']['gtBtnContent']      = ['Content elements (tl_content)', 'Select the operations that should be directly visible for content elements.'];
$GLOBALS['TL_LANG']['tl_settings']['gtBtnNewsArchives'] = ['News archives (tl_news_archive)', 'Select the operations that should be directly visible in the news archives list.'];
$GLOBALS['TL_LANG']['tl_settings']['gtBtnNews']         = ['News (tl_news)', 'Select the operations that should be directly visible in the news list.'];
$GLOBALS['TL_LANG']['tl_settings']['gtBtnCalendars']    = ['Calendars (tl_calendar)', 'Select the operations that should be directly visible in the calendars list.'];
$GLOBALS['TL_LANG']['tl_settings']['gtBtnEvents']       = ['Events (tl_calendar_events)', 'Select the operations that should be directly visible in the event list.'];
$GLOBALS['TL_LANG']['tl_settings']['gtBtnMembers']      = ['Members (tl_member)', 'Select the operations that should be directly visible in the member list.'];
$GLOBALS['TL_LANG']['tl_settings']['gtBtnFaq']          = ['FAQ (tl_faq)', 'Select the operations that should be directly visible in the FAQ list.'];
$GLOBALS['TL_LANG']['tl_settings']['gtBtnFiles']        = ['File manager (tl_files)', 'Select the operations that should be directly visible in the file manager.'];

// ─── Additional core & bundle tables ─────────────────────────────────────────
$GLOBALS['TL_LANG']['tl_settings']['gtBtnTables'] = [
    'tl_form'                  => 'Forms',
    'tl_form_field'            => 'Form fields',
    'tl_faq_category'          => 'FAQ categories',
    'tl_newsletter_channel'    => 'Newsletter channels',
    'tl_newsletter'            => 'Newsletters',
    'tl_newsletter_recipients' => 'Newsletter recipients',
    'tl_comments'              => 'Comments',
    'tl_theme'                 => 'Themes',
    'tl_module'                => 'Front end modules',
    'tl_layout'                => 'Page layouts',
    'tl_image_size'            => 'Image sizes',
    'tl_image_size_item'       => 'Image size media queries',
    'tl_templates'             => 'Templates',
    'tl_member_group'          => 'Member groups',
    'tl_user'                  => 'Users',
    'tl_user_group'            => 'User groups',
    'tl_favorites'             => 'Favorites',
    'tl_log'                   => 'System log',
    'tl_preview_link'          => 'Preview links',
    'tl_opt_in'                => 'Double opt-in',
    'tl_undo'                  => 'Restore',
    'tl_job'                   => 'Jobs',
];

// ─── Fallback translations for standard operations ───────────────────────────
$GLOBALS['TL_LANG']['tl_settings']['gtBtnOptions'] = [
    'edit'         => 'Edit',
    'children'     => 'Child elements',
    'toggle'       => 'Publish/unpublish',
    'copy'         => 'Copy',
    'copyChildren' => 'Copy with children',
    'cut'          => 'Move',
    'delete'       => 'Delete',
    'show'         => 'Show details',
    'versions'     => 'Versions/Diff',
    'articles'     => 'Show articles',
];
