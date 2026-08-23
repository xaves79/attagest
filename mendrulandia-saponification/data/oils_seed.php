<?php
/**
 * Bibliothèque de référence des corps gras utilisés en saponification.
 *
 * indice_naoh / indice_koh : grammes de soude nécessaires pour saponifier
 *   1 g du corps gras (valeurs de référence usuelles en savonnerie à froid).
 * indice_iode, ins : indices qualité usuels (méthode SoapCalc).
 * Profils d'acides gras exprimés en pourcentage (valeurs indicatives).
 *
 * Ces valeurs sont des références de savonnerie artisanale ; chaque lot de
 * matière première réel peut varier légèrement. Les huiles personnalisées
 * ajoutées par les utilisateurs permettent d'affiner avec les valeurs
 * fournisseur exactes.
 */

return [
    ['nom' => "Huile d'olive",                 'type' => 'huile',  'naoh' => 0.134, 'iode' => 80,  'ins' => 109, 'lauric' => 0,  'myristic' => 0,  'palmitic' => 13, 'stearic' => 3,  'ricinoleic' => 0,  'oleic' => 71, 'linoleic' => 10, 'linolenic' => 1],
    ['nom' => 'Huile de coco (coprah)',         'type' => 'huile',  'naoh' => 0.183, 'iode' => 10,  'ins' => 258, 'lauric' => 48, 'myristic' => 18, 'palmitic' => 8,  'stearic' => 2,  'ricinoleic' => 0,  'oleic' => 6,  'linoleic' => 2,  'linolenic' => 0],
    ['nom' => 'Huile de palme',                 'type' => 'huile',  'naoh' => 0.141, 'iode' => 53,  'ins' => 145, 'lauric' => 0,  'myristic' => 1,  'palmitic' => 44, 'stearic' => 5,  'ricinoleic' => 0,  'oleic' => 39, 'linoleic' => 10, 'linolenic' => 0],
    ['nom' => 'Huile de palmiste',              'type' => 'huile',  'naoh' => 0.156, 'iode' => 17,  'ins' => 227, 'lauric' => 48, 'myristic' => 16, 'palmitic' => 8,  'stearic' => 2,  'ricinoleic' => 0,  'oleic' => 15, 'linoleic' => 2,  'linolenic' => 0],
    ['nom' => 'Huile de tournesol',             'type' => 'huile',  'naoh' => 0.134, 'iode' => 133, 'ins' => 63,  'lauric' => 0,  'myristic' => 0,  'palmitic' => 6,  'stearic' => 4,  'ricinoleic' => 0,  'oleic' => 20, 'linoleic' => 66, 'linolenic' => 0],
    ['nom' => 'Huile de colza (canola)',        'type' => 'huile',  'naoh' => 0.124, 'iode' => 100, 'ins' => 56,  'lauric' => 0,  'myristic' => 0,  'palmitic' => 4,  'stearic' => 2,  'ricinoleic' => 0,  'oleic' => 61, 'linoleic' => 21, 'linolenic' => 9],
    ['nom' => 'Huile de ricin (castor)',        'type' => 'huile',  'naoh' => 0.1286,'iode' => 85,  'ins' => 95,  'lauric' => 0,  'myristic' => 0,  'palmitic' => 0,  'stearic' => 0,  'ricinoleic' => 90, 'oleic' => 4,  'linoleic' => 4,  'linolenic' => 0],
    ['nom' => 'Huile de soja',                  'type' => 'huile',  'naoh' => 0.135, 'iode' => 130, 'ins' => 61,  'lauric' => 0,  'myristic' => 0,  'palmitic' => 11, 'stearic' => 4,  'ricinoleic' => 0,  'oleic' => 23, 'linoleic' => 51, 'linolenic' => 7],
    ['nom' => "Huile d'amande douce",           'type' => 'huile',  'naoh' => 0.136, 'iode' => 100, 'ins' => 97,  'lauric' => 0,  'myristic' => 0,  'palmitic' => 6,  'stearic' => 2,  'ricinoleic' => 0,  'oleic' => 70, 'linoleic' => 20, 'linolenic' => 0],
    ['nom' => 'Huile de sésame',                'type' => 'huile',  'naoh' => 0.133, 'iode' => 108, 'ins' => 81,  'lauric' => 0,  'myristic' => 0,  'palmitic' => 9,  'stearic' => 5,  'ricinoleic' => 0,  'oleic' => 40, 'linoleic' => 42, 'linolenic' => 0],
    ['nom' => 'Huile de jojoba',                'type' => 'huile',  'naoh' => 0.069, 'iode' => 82,  'ins' => -10, 'lauric' => 0,  'myristic' => 0,  'palmitic' => 0,  'stearic' => 0,  'ricinoleic' => 0,  'oleic' => 15, 'linoleic' => 0,  'linolenic' => 0],
    ['nom' => 'Beurre de karité',               'type' => 'beurre', 'naoh' => 0.128, 'iode' => 60,  'ins' => 116, 'lauric' => 0,  'myristic' => 0,  'palmitic' => 5,  'stearic' => 40, 'ricinoleic' => 0,  'oleic' => 45, 'linoleic' => 6,  'linolenic' => 0],
    ['nom' => 'Beurre de cacao',                'type' => 'beurre', 'naoh' => 0.137, 'iode' => 37,  'ins' => 157, 'lauric' => 0,  'myristic' => 0,  'palmitic' => 26, 'stearic' => 34, 'ricinoleic' => 0,  'oleic' => 35, 'linoleic' => 3,  'linolenic' => 0],
    ['nom' => 'Saindoux',                       'type' => 'graisse','naoh' => 0.138, 'iode' => 65,  'ins' => 139, 'lauric' => 0,  'myristic' => 1,  'palmitic' => 26, 'stearic' => 14, 'ricinoleic' => 0,  'oleic' => 44, 'linoleic' => 10, 'linolenic' => 0],
    ['nom' => 'Suif de bœuf',                   'type' => 'graisse','naoh' => 0.140, 'iode' => 45,  'ins' => 147, 'lauric' => 0,  'myristic' => 3,  'palmitic' => 26, 'stearic' => 20, 'ricinoleic' => 0,  'oleic' => 42, 'linoleic' => 3,  'linolenic' => 0],
    ['nom' => 'Huile de coton',                 'type' => 'huile',  'naoh' => 0.139, 'iode' => 105, 'ins' => 89,  'lauric' => 0,  'myristic' => 0,  'palmitic' => 24, 'stearic' => 2,  'ricinoleic' => 0,  'oleic' => 18, 'linoleic' => 53, 'linolenic' => 0],
    ['nom' => 'Huile de maïs',                  'type' => 'huile',  'naoh' => 0.136, 'iode' => 120, 'ins' => 69,  'lauric' => 0,  'myristic' => 0,  'palmitic' => 12, 'stearic' => 2,  'ricinoleic' => 0,  'oleic' => 28, 'linoleic' => 55, 'linolenic' => 0],
    ['nom' => 'Huile de pépins de raisin',      'type' => 'huile',  'naoh' => 0.126, 'iode' => 130, 'ins' => 66,  'lauric' => 0,  'myristic' => 0,  'palmitic' => 7,  'stearic' => 4,  'ricinoleic' => 0,  'oleic' => 16, 'linoleic' => 70, 'linolenic' => 0],
    ['nom' => "Huile d'avocat",                 'type' => 'huile',  'naoh' => 0.133, 'iode' => 86,  'ins' => 99,  'lauric' => 0,  'myristic' => 0,  'palmitic' => 20, 'stearic' => 1,  'ricinoleic' => 0,  'oleic' => 60, 'linoleic' => 12, 'linolenic' => 0],
    ['nom' => "Cire d'abeille",                 'type' => 'cire',   'naoh' => 0.069, 'iode' => 10,  'ins' => 84,  'lauric' => 0,  'myristic' => 0,  'palmitic' => 5,  'stearic' => 0,  'ricinoleic' => 0,  'oleic' => 0,  'linoleic' => 0,  'linolenic' => 0],
    ['nom' => 'Huile de chanvre',               'type' => 'huile',  'naoh' => 0.134, 'iode' => 150, 'ins' => 39,  'lauric' => 0,  'myristic' => 0,  'palmitic' => 6,  'stearic' => 2,  'ricinoleic' => 0,  'oleic' => 12, 'linoleic' => 55, 'linolenic' => 20],
    ['nom' => 'Huile de babassu',               'type' => 'huile',  'naoh' => 0.175, 'iode' => 15,  'ins' => 230, 'lauric' => 45, 'myristic' => 20, 'palmitic' => 10, 'stearic' => 4,  'ricinoleic' => 0,  'oleic' => 13, 'linoleic' => 2,  'linolenic' => 0],
    ['nom' => 'Huile de noisette',              'type' => 'huile',  'naoh' => 0.135, 'iode' => 95,  'ins' => 94,  'lauric' => 0,  'myristic' => 0,  'palmitic' => 5,  'stearic' => 2,  'ricinoleic' => 0,  'oleic' => 75, 'linoleic' => 16, 'linolenic' => 0],
    ['nom' => 'Huile de macadamia',             'type' => 'huile',  'naoh' => 0.139, 'iode' => 75,  'ins' => 119, 'lauric' => 0,  'myristic' => 0,  'palmitic' => 8,  'stearic' => 3,  'ricinoleic' => 0,  'oleic' => 58, 'linoleic' => 2,  'linolenic' => 0],
    ['nom' => 'Huile de neem',                  'type' => 'huile',  'naoh' => 0.139, 'iode' => 65,  'ins' => 124, 'lauric' => 0,  'myristic' => 0,  'palmitic' => 17, 'stearic' => 18, 'ricinoleic' => 0,  'oleic' => 50, 'linoleic' => 12, 'linolenic' => 0],
    ['nom' => 'Huile de germe de blé',          'type' => 'huile',  'naoh' => 0.131, 'iode' => 115, 'ins' => 58,  'lauric' => 0,  'myristic' => 0,  'palmitic' => 17, 'stearic' => 1,  'ricinoleic' => 0,  'oleic' => 20, 'linoleic' => 55, 'linolenic' => 7],
];
