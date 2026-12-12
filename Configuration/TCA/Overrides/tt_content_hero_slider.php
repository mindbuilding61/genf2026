<?php
declare(strict_types=1);
use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;
defined('TYPO3') or die();
ExtensionManagementUtility::addTCAcolumns('tt_content', [
    'tx_genf_hero_slides' => [
        'label' => 'Slides',
        'config' => [
            'type' => 'inline',
            'foreign_table' => 'tx_genf_hero_slide',
            'foreign_field' => 'parentid',
            'foreign_sortby' => 'sorting',
            'appearance' => ['useSortable' => true, 'collapseAll' => true, 'newRecordLinkTitle' => 'Slide hinzufügen'],
        ],
    ],
]);
ExtensionManagementUtility::addTcaSelectItem('tt_content', 'CType', [
    'label' => 'Genf Hero-Slider',
    'value' => 'genf_hero_slider',
    'icon' => 'content-image',
    'group' => 'default',
]);
$GLOBALS['TCA']['tt_content']['ctrl']['typeicon_classes']['genf_hero_slider'] = 'content-image';
$GLOBALS['TCA']['tt_content']['types']['genf_hero_slider'] = [
    'showitem' => '--div--;Allgemein,--palette--;;general,header;Interner Titel,tx_genf_hero_slides,--div--;Zugriff,--palette--;;hidden,--palette--;;access',
];

$GLOBALS['TCA']['tx_genf_hero_slide']['ctrl']['security']['ignorePageTypeRestriction'] = true;
