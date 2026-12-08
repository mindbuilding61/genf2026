<?php
declare(strict_types=1);
defined('TYPO3') or die();
$number = static fn(string $label, int $default, int $min, int $max): array => [
    'label'=>$label, 'config'=>['type'=>'number','default'=>$default,'range'=>['lower'=>$min,'upper'=>$max]],
];
$color = static fn(string $label, string $default): array => [
    'label'=>$label, 'config'=>['type'=>'color','default'=>$default,'required'=>true],
];
return [
    'ctrl' => [
        'title'=>'Genf – Button', 'label'=>'label', 'tstamp'=>'tstamp', 'crdate'=>'crdate',
        'delete'=>'deleted', 'sortby'=>'sorting', 'hideTable'=>true,
        'enablecolumns'=>['disabled'=>'hidden'], 'languageField'=>'sys_language_uid',
        'transOrigPointerField'=>'l10n_parent', 'transOrigDiffSourceField'=>'l10n_diffsource',
        'versioningWS'=>true, 'security'=>['ignorePageTypeRestriction'=>true],
        'iconfile'=>'EXT:genf2026/Resources/Public/Icons/Extension.svg',
    ],
    'types'=>['0'=>['showitem'=>'label, link, icon, --div--;Gestaltung, background, foreground, hover_background, hover_foreground, border_color, border_width, padding_x, padding_y, radius, font_size, font_weight, --div--;Zugriff, hidden']],
    'columns'=>[
        'parentid'=>['config'=>['type'=>'passthrough']],
        'label'=>['label'=>'Beschriftung','config'=>['type'=>'input','required'=>true,'eval'=>'trim','max'=>255]],
        'link'=>['label'=>'Link','config'=>['type'=>'link','required'=>true,'allowedTypes'=>['page','url','file','email','telephone']]],
        'icon'=>['label'=>'Symbol','config'=>['type'=>'select','renderType'=>'selectSingle','default'=>'none','items'=>[
            ['label'=>'Keines','value'=>'none'],['label'=>'Pfeil rechts','value'=>'arrow'],['label'=>'Download','value'=>'download'],['label'=>'Plus','value'=>'plus'],
        ]]],
        'background'=>$color('Hintergrundfarbe','#164e83'),
        'foreground'=>$color('Schriftfarbe','#ffffff'),
        'hover_background'=>$color('Hover-Hintergrundfarbe','#10395f'),
        'hover_foreground'=>$color('Hover-Schriftfarbe','#ffffff'),
        'border_color'=>$color('Rahmenfarbe','#164e83'),
        'border_width'=>$number('Rahmenstärke (px)',0,0,12),
        'padding_x'=>$number('Padding horizontal (px)',24,0,100),
        'padding_y'=>$number('Padding vertikal (px)',12,0,60),
        'radius'=>$number('Eckenradius (px)',6,0,100),
        'font_size'=>$number('Schriftgröße (px)',16,10,48),
        'font_weight'=>['label'=>'Schriftstärke','config'=>['type'=>'select','renderType'=>'selectSingle','default'=>'600','items'=>[
            ['label'=>'Normal','value'=>'400'],['label'=>'Medium','value'=>'500'],['label'=>'Halbfett','value'=>'600'],['label'=>'Fett','value'=>'700'],
        ]]],
    ],
];
