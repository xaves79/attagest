<?php
/**
 * Endpoint AJAX : calcul en direct pour l'aperçu du formulaire de recette.
 * Ne persiste rien en base — utilisé uniquement pour la prévisualisation.
 */

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

header('Content-Type: application/json; charset=utf-8');

if (!utilisateurConnecte()) {
    http_response_code(401);
    echo json_encode(['erreur' => 'Non authentifié.']);
    exit;
}

$lignesBrutes = json_decode($_GET['lignes'] ?? '[]', true);
$masseHuiles = (float) ($_GET['masse_huiles_g'] ?? 1000);
$surgraissage = (float) ($_GET['surgraissage_pct'] ?? 5);
$typeSoude = ($_GET['type_soude'] ?? 'NaOH') === 'KOH' ? 'KOH' : 'NaOH';
$ratioEauSoude = (float) ($_GET['ratio_eau_soude'] ?? 2.3);

if (!is_array($lignesBrutes) || count($lignesBrutes) === 0) {
    echo json_encode(['erreur' => 'Ajoutez au moins un corps gras.']);
    exit;
}

$oilIds = array_map(fn($l) => (int) $l['oil_id'], $lignesBrutes);
$placeholders = implode(',', array_fill(0, count($oilIds), '?'));
$stmt = db()->prepare("SELECT * FROM oils WHERE id IN ($placeholders)");
$stmt->execute($oilIds);
$huilesParId = [];
foreach ($stmt->fetchAll() as $h) {
    $huilesParId[(int) $h['id']] = $h;
}

$lignes = [];
foreach ($lignesBrutes as $l) {
    $oilId = (int) $l['oil_id'];
    if (!isset($huilesParId[$oilId])) {
        continue;
    }
    $pourcentage = (float) $l['pourcentage'];
    $lignes[] = [
        'oil' => $huilesParId[$oilId],
        'pourcentage' => $pourcentage,
        'grammes' => $masseHuiles * $pourcentage / 100,
    ];
}

if (count($lignes) === 0) {
    echo json_encode(['erreur' => 'Corps gras invalide.']);
    exit;
}

$resultat = calculerComposition($lignes, $surgraissage, $typeSoude, $ratioEauSoude);
$resultat['plages'] = PLAGES_QUALITE;

echo json_encode($resultat);
