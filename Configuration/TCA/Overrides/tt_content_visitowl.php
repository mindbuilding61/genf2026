<?php

declare(strict_types=1);

defined('TYPO3') or die();

use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;

ExtensionManagementUtility::addTcaSelectItemGroup('tt_content', 'frame_class', 'visitowl', 'Visit OWL');

$frames = [
    'owl-hero' => 'Visit OWL: Auftakt – Zweispalter',
    'owl-hero-copy' => 'Visit OWL: Auftakttext',
    'owl-art' => 'Visit OWL: Landschaftsbild',
    'owl-discover' => 'Visit OWL: Themenbereich – Einspalter',
    'owl-section-heading' => 'Visit OWL: Abschnittsüberschrift',
    'owl-cards' => 'Visit OWL: Themenkarten – Dreispalter',
    'owl-card-green' => 'Visit OWL: Karte – Grün',
    'owl-card-walk' => 'Visit OWL: Karte – Sand',
    'owl-card-family' => 'Visit OWL: Karte – Apricot',
    'owl-shortcuts' => 'Visit OWL: Themenbox – Zweispalter',
    'owl-quick-links' => 'Visit OWL: Themenlinks als Liste',
    'owl-places' => 'Visit OWL: Ortsbereich – Einspalter',
    'owl-place-links' => 'Visit OWL: Ortsmenü',
];

foreach ($frames as $value => $label) {
    ExtensionManagementUtility::addTcaSelectItem('tt_content', 'frame_class', [
        'label' => $label,
        'value' => $value,
        'group' => 'visitowl',
    ]);
}
