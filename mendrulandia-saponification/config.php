<?php
/**
 * Configuration de l'application Mendrulandia — Atelier de Saponification.
 */

define('APP_NOM', 'Mendrulandia');
define('APP_BASELINE', 'Atelier de Saponification');
define('APP_VERSION', '1.0.0');

define('BASE_DIR', __DIR__);
define('DATA_DIR', __DIR__ . '/data');
define('DB_PATH', DATA_DIR . '/mendrulandia.sqlite');

// Plages de référence des indices de qualité d'un savon (méthode SoapCalc,
// utilisées par la quasi-totalité des ateliers de saponification à froid).
define('PLAGES_QUALITE', [
    'durete'            => ['label' => 'Dureté',              'min' => 29,  'max' => 54,  'unite' => ''],
    'nettoyant'         => ['label' => 'Pouvoir nettoyant',    'min' => 12,  'max' => 22,  'unite' => ''],
    'conditionnant'     => ['label' => 'Conditionnant',        'min' => 44,  'max' => 69,  'unite' => ''],
    'mousse_abondante'  => ['label' => 'Mousse abondante',     'min' => 14,  'max' => 46,  'unite' => ''],
    'mousse_cremeuse'   => ['label' => 'Mousse crémeuse',      'min' => 16,  'max' => 48,  'unite' => ''],
    'iode'              => ['label' => "Indice d'iode",        'min' => 41,  'max' => 70,  'unite' => ''],
    'ins'               => ['label' => 'INS',                  'min' => 136, 'max' => 170, 'unite' => ''],
]);

date_default_timezone_set('Indian/Antananarivo');
