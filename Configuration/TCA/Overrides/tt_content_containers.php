<?php

declare(strict_types=1);

defined('TYPO3') or die();

use B13\Container\Tca\ContainerConfiguration;
use B13\Container\Tca\Registry;
use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;
use TYPO3\CMS\Core\Utility\GeneralUtility;

if (!class_exists(Registry::class)) {
    return;
}

ExtensionManagementUtility::addTcaSelectItemGroup('tt_content', 'CType', 'genf2026', 'Genf – Responsive Container');

$layouts = [
    '1col' => ['Einspalter', [12]],
    '2cols-50-50' => ['Zweispalter 50/50', [6, 6]],
    '2cols-33-67' => ['Zweispalter 33/67', [4, 8]],
    '2cols-67-33' => ['Zweispalter 67/33', [8, 4]],
    '2cols-25-75' => ['Zweispalter 25/75', [3, 9]],
    '2cols-75-25' => ['Zweispalter 75/25', [9, 3]],
    '3cols' => ['Dreispalter', [4, 4, 4]],
    '4cols' => ['Vierspalter', [3, 3, 3, 3]],
];

foreach ($layouts as $identifier => [$label, $widths]) {
    $columns = [];
    foreach ($widths as $index => $width) {
        $columns[] = [
            'name' => 'Spalte ' . ($index + 1),
            'colPos' => 210 + $index,
            'colspan' => $width,
        ];
    }
    GeneralUtility::makeInstance(Registry::class)->configureContainer(
        (new ContainerConfiguration(
            'genf-' . $identifier,
            $label,
            'Responsive Spalten; auf Smartphones untereinander.',
            [$columns]
        ))->setGroup('genf2026')
            ->setIcon('EXT:genf2026/Resources/Public/Icons/Containers/' . $identifier . '.svg')
    );
}

