<?php
declare(strict_types=1);
defined('TYPO3') or die();
$input = static fn(string $label): array => ['label' => $label, 'config' => ['type' => 'input']];
$select = static fn(string $label, array $items, string $default): array => ['label' => $label, 'config' => ['type' => 'select', 'renderType' => 'selectSingle', 'items' => array_map(static fn($v, $k) => ['label' => $v, 'value' => $k], $items, array_keys($items)), 'default' => $default]];
$file = static fn(string $label): array => ['label' => $label, 'config' => ['type' => 'file', 'allowed' => 'common-image-types', 'maxitems' => 1]];
return [
    'ctrl' => [
        'title' => 'Hero-Slide', 'label' => 'headline', 'tstamp' => 'tstamp', 'crdate' => 'crdate',
        'delete' => 'deleted', 'sortby' => 'sorting', 'enablecolumns' => ['disabled' => 'hidden'],
        'hideTable' => true, 'versioningWS' => true, 'languageField' => 'sys_language_uid',
        'transOrigPointerField' => 'l10n_parent', 'transOrigDiffSourceField' => 'l10n_diffsource',
    ],
    'types' => ['0' => ['showitem' => 'eyebrow,headline,description,image,mobile_image,--div--;Buttons,button1_text,button1_link,button2_text,button2_link,--div--;Gestaltung,alignment,text_color,overlay,image_position,--div--;Zugriff,hidden']],
    'columns' => [
        'parentid' => ['config' => ['type' => 'passthrough']],
        'hidden' => ['label' => 'Deaktiviert', 'config' => ['type' => 'check', 'renderType' => 'checkboxToggle']],
        'eyebrow' => $input('Dachzeile'),
        'headline' => ['label' => 'Headline', 'config' => ['type' => 'text', 'rows' => 2]],
        'description' => ['label' => 'Beschreibung', 'config' => ['type' => 'text', 'rows' => 3]],
        'image' => $file('Hintergrundbild'), 'mobile_image' => $file('Mobiles Hintergrundbild'),
        'button1_text' => $input('Button 1 – Text'), 'button2_text' => $input('Button 2 – Text'),
        'button1_link' => ['label' => 'Button 1 – Link', 'config' => ['type' => 'link']],
        'button2_link' => ['label' => 'Button 2 – Link', 'config' => ['type' => 'link']],
        'alignment' => $select('Textposition', ['left'=>'Links','center'=>'Mittig','right'=>'Rechts'], 'left'),
        'text_color' => $select('Textfarbe', ['light'=>'Hell','dark'=>'Dunkel'], 'light'),
        'overlay' => $select('Overlay', ['none'=>'Keines','soft'=>'Leicht','strong'=>'Stark'], 'none'),
        'image_position' => $select('Bildposition', ['center'=>'Mittig','left'=>'Links','right'=>'Rechts'], 'center'),
    ],
];
