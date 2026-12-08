<?php
declare(strict_types=1);
defined('TYPO3') or die();
use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;
ExtensionManagementUtility::addTcaSelectItemGroup('tt_content', 'CType', 'genf_elements', 'Genf – Inhaltselemente');
ExtensionManagementUtility::addTcaSelectItem('tt_content', 'CType', [
    'label' => 'Genf – Buttons', 'value' => 'genf_buttons', 'icon' => 'genf-content-buttons', 'group' => 'genf_elements',
    'description' => 'Ein oder mehrere individuell gestaltbare Buttons',
]);
ExtensionManagementUtility::addTCAcolumns('tt_content', [
    'tx_genf_buttons' => ['label' => 'Buttons', 'config' => [
        'type' => 'inline', 'foreign_table' => 'tx_genf_button', 'foreign_field' => 'parentid',
        'foreign_sortby' => 'sorting', 'maxitems' => 50,
        'appearance' => ['useSortable' => true, 'newRecordLinkTitle' => 'Button hinzufügen'],
        'behaviour' => ['allowLanguageSynchronization' => true],
    ]],
    'tx_genf_button_alignment' => ['label' => 'Ausrichtung', 'config' => [
        'type' => 'select', 'renderType' => 'selectSingle', 'default' => 'start',
        'items' => [['label'=>'Links','value'=>'start'],['label'=>'Mittig','value'=>'center'],['label'=>'Rechts','value'=>'end']],
    ]],
    'tx_genf_button_gap' => ['label' => 'Abstand zwischen Buttons (px)', 'config' => [
        'type' => 'number', 'default' => 12, 'range' => ['lower'=>0,'upper'=>100],
    ]],
]);
$GLOBALS['TCA']['tt_content']['ctrl']['typeicon_classes']['genf_buttons'] = 'genf-content-buttons';
$GLOBALS['TCA']['tt_content']['types']['genf_buttons'] = [
    'showitem' => '--palette--;;general, header, header_layout, tx_genf_buttons, tx_genf_button_alignment, tx_genf_button_gap,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:appearance,
        --palette--;;frames, --palette--;;appearanceLinks,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:language, --palette--;;language,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:access, --palette--;;hidden, --palette--;;access',
];
