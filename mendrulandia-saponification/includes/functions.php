<?php
/**
 * Moteur de calcul de la composition (recette de saponification) et
 * assistant de conseils (système expert basé sur les plages de qualité
 * reconnues en savonnerie à froid — aucune clé API ni connexion externe
 * n'est nécessaire, tout fonctionne hors-ligne).
 */

require_once __DIR__ . '/../config.php';

/**
 * Calcule la soude, l'eau et les indices de qualité d'une composition.
 *
 * @param array $lignes Liste de ['oil' => ligne de la table oils, 'grammes' => float]
 */
function calculerComposition(array $lignes, float $surgraissagePct, string $typeSoude, float $ratioEauSoude): array
{
    $masseHuiles = 0.0;
    $soudeBrute = 0.0;
    $nutriments = ['lauric', 'myristic', 'palmitic', 'stearic', 'ricinoleic', 'oleic', 'linoleic', 'linolenic'];
    $sommeNutriments = array_fill_keys($nutriments, 0.0);
    $sommeIode = 0.0;
    $sommeIns = 0.0;

    foreach ($lignes as $ligne) {
        $huile = $ligne['oil'];
        $g = (float) $ligne['grammes'];
        $masseHuiles += $g;

        $indiceSoude = $typeSoude === 'KOH' ? (float) $huile['indice_koh'] : (float) $huile['indice_naoh'];
        $soudeBrute += $g * $indiceSoude;

        foreach ($nutriments as $n) {
            $sommeNutriments[$n] += $g * (float) $huile[$n];
        }
        $sommeIode += $g * (float) $huile['indice_iode'];
        $sommeIns += $g * (float) $huile['ins'];
    }

    $soudeG = $soudeBrute * (1 - $surgraissagePct / 100);
    $eauG = $soudeG * $ratioEauSoude;
    $poidsTotal = $masseHuiles + $soudeG + $eauG;
    $concentrationLessive = ($soudeG + $eauG) > 0 ? $soudeG / ($soudeG + $eauG) * 100 : 0;

    $profil = [];
    foreach ($nutriments as $n) {
        $profil[$n] = $masseHuiles > 0 ? $sommeNutriments[$n] / $masseHuiles : 0;
    }

    $indices = [
        'durete'           => round($profil['lauric'] + $profil['myristic'] + $profil['palmitic'] + $profil['stearic'], 1),
        'nettoyant'        => round($profil['lauric'] + $profil['myristic'], 1),
        'conditionnant'    => round($profil['oleic'] + $profil['linoleic'] + $profil['linolenic'] + $profil['ricinoleic'], 1),
        'mousse_abondante' => round($profil['lauric'] + $profil['myristic'] + $profil['ricinoleic'], 1),
        'mousse_cremeuse'  => round($profil['palmitic'] + $profil['stearic'] + $profil['ricinoleic'], 1),
        'iode'             => round($masseHuiles > 0 ? $sommeIode / $masseHuiles : 0, 1),
        'ins'              => round($masseHuiles > 0 ? $sommeIns / $masseHuiles : 0, 1),
    ];

    return [
        'masse_huiles_g'          => round($masseHuiles, 1),
        'type_soude'              => $typeSoude,
        'soude_g'                 => round($soudeG, 1),
        'eau_g'                   => round($eauG, 1),
        'poids_total_g'           => round($poidsTotal, 1),
        'concentration_lessive'   => round($concentrationLessive, 1),
        'surgraissage_pct'        => $surgraissagePct,
        'ratio_eau_soude'         => $ratioEauSoude,
        'indices'                 => $indices,
        'conseils'                => genererConseils($indices, $surgraissagePct, $lignes),
    ];
}

/**
 * Système expert : compare les indices calculés aux plages idéales et
 * produit des conseils concrets et actionnables.
 */
function genererConseils(array $indices, float $surgraissagePct, array $lignes): array
{
    $conseils = [];
    $plages = PLAGES_QUALITE;

    $suggestionsHausse = [
        'durete'           => "huile de coco, palmiste ou beurre de karité/cacao",
        'nettoyant'        => "huile de coco ou de palmiste",
        'conditionnant'    => "huile d'olive, de colza ou de ricin",
        'mousse_abondante' => "huile de coco, de palmiste ou de ricin",
        'mousse_cremeuse'  => "beurre de karité, de cacao ou huile de palme",
        'iode'             => "huile de tournesol, de colza ou de soja (huiles plus insaturées)",
        'ins'              => "huile de coco ou de palmiste",
    ];
    $suggestionsBaisse = [
        'durete'           => "huile d'olive, de colza ou de tournesol",
        'nettoyant'        => "huile d'olive, de colza ou de tournesol",
        'conditionnant'    => "huile de coco ou de palmiste",
        'mousse_abondante' => "huile d'olive ou de colza",
        'mousse_cremeuse'  => "huile d'olive, de colza ou de tournesol",
        'iode'             => "huile de coco, de palme ou beurre de karité (huiles plus saturées)",
        'ins'              => "huile d'olive ou de colza",
    ];

    foreach ($plages as $cle => $plage) {
        $valeur = $indices[$cle];
        if ($valeur < $plage['min']) {
            $conseils[] = [
                'type'    => 'attention',
                'titre'   => $plage['label'] . " trop bas ({$valeur}, cible {$plage['min']}–{$plage['max']})",
                'message' => "Augmentez la part de " . $suggestionsHausse[$cle] . " pour remonter cet indice.",
            ];
        } elseif ($valeur > $plage['max']) {
            $conseils[] = [
                'type'    => 'attention',
                'titre'   => $plage['label'] . " trop élevé ({$valeur}, cible {$plage['min']}–{$plage['max']})",
                'message' => "Réduisez la part de " . $suggestionsHausse[$cle] . " au profit de " . $suggestionsBaisse[$cle] . ".",
            ];
        } else {
            $conseils[] = [
                'type'    => 'ok',
                'titre'   => $plage['label'] . " dans la plage idéale ({$valeur})",
                'message' => "Aucun ajustement nécessaire sur cet indice.",
            ];
        }
    }

    // Conseils complémentaires sur le procédé
    if ($surgraissagePct < 3) {
        $conseils[] = [
            'type'    => 'info',
            'titre'   => "Surgraissage faible ({$surgraissagePct}%)",
            'message' => "Un surgraissage sous 3% donne un savon plus nettoyant mais potentiellement asséchant. 5–8% est souvent un bon compromis pour un savon doux.",
        ];
    } elseif ($surgraissagePct > 10) {
        $conseils[] = [
            'type'    => 'info',
            'titre'   => "Surgraissage élevé ({$surgraissagePct}%)",
            'message' => "Au-delà de 10%, le savon peut devenir mou et rancir (points orange) plus vite. Pensez à un antioxydant (extrait de pépins de pamplemousse, vitamine E) et à une cure prolongée.",
        ];
    }

    $pourcentageTotal = 0.0;
    foreach ($lignes as $l) {
        $pourcentageTotal += (float) ($l['pourcentage'] ?? 0);
    }
    if ($pourcentageTotal > 0 && abs($pourcentageTotal - 100) > 0.5) {
        $conseils[] = [
            'type'    => 'attention',
            'titre'   => "Le total des huiles fait {$pourcentageTotal}% et non 100%",
            'message' => "Ajustez les pourcentages des corps gras pour que la somme atteigne exactement 100%.",
        ];
    }

    // Recommandation de cure en fonction de la dureté
    if ($indices['durete'] < $plages['durete']['min']) {
        $conseils[] = [
            'type'    => 'info',
            'titre'   => 'Cure recommandée : 6 à 8 semaines',
            'message' => "Avec une dureté sous la cible, prévoyez une cure plus longue avant utilisation pour un savon plus dur et plus durable.",
        ];
    } else {
        $conseils[] = [
            'type'    => 'info',
            'titre'   => 'Cure recommandée : 4 à 6 semaines',
            'message' => "Laissez sécher les savons à l'air libre, à plat et retournés régulièrement, avant utilisation ou vente.",
        ];
    }

    return $conseils;
}

function scoreGlobalQualite(array $indices): int
{
    $plages = PLAGES_QUALITE;
    $dansLaPlage = 0;
    $total = 0;
    foreach ($plages as $cle => $plage) {
        $total++;
        if ($indices[$cle] >= $plage['min'] && $indices[$cle] <= $plage['max']) {
            $dansLaPlage++;
        }
    }
    return $total > 0 ? (int) round($dansLaPlage / $total * 100) : 0;
}

function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

function formatNombre(float $n, int $decimales = 1): string
{
    return number_format($n, $decimales, ',', ' ');
}
