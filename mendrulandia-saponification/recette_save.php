<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';
$utilisateur = exigerConnexion();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: recette_new.php');
    exit;
}

$nom = trim($_POST['nom'] ?? '');
$notes = trim($_POST['notes'] ?? '');
$masseHuiles = (float) ($_POST['masse_huiles_g'] ?? 0);
$typeSoude = ($_POST['type_soude'] ?? 'NaOH') === 'KOH' ? 'KOH' : 'NaOH';
$surgraissage = (float) ($_POST['surgraissage_pct'] ?? 0);
$ratioEauSoude = (float) ($_POST['ratio_eau_soude'] ?? 2.3);
$oilIds = $_POST['oil_id'] ?? [];
$pourcentages = $_POST['pourcentage'] ?? [];

$erreurs = [];
if ($nom === '') {
    $erreurs[] = 'Le nom de la recette est obligatoire.';
}
if ($masseHuiles <= 0) {
    $erreurs[] = 'Le poids total des huiles doit être supérieur à 0.';
}
if (count($oilIds) === 0) {
    $erreurs[] = 'Ajoutez au moins un corps gras.';
}

$totalPourcentage = array_sum(array_map('floatval', $pourcentages));
if (abs($totalPourcentage - 100) > 0.5) {
    $erreurs[] = "Le total des pourcentages ({$totalPourcentage}%) doit être proche de 100%.";
}

if (!empty($erreurs)) {
    $_SESSION['erreur_recette'] = implode(' ', $erreurs);
    header('Location: recette_new.php');
    exit;
}

$placeholders = implode(',', array_fill(0, count($oilIds), '?'));
$stmt = db()->prepare("SELECT * FROM oils WHERE id IN ($placeholders)");
$stmt->execute(array_map('intval', $oilIds));
$huilesParId = [];
foreach ($stmt->fetchAll() as $h) {
    $huilesParId[(int) $h['id']] = $h;
}

$lignes = [];
foreach ($oilIds as $i => $oilId) {
    $oilId = (int) $oilId;
    if (!isset($huilesParId[$oilId])) {
        continue;
    }
    $pourcentage = (float) $pourcentages[$i];
    $lignes[] = [
        'oil' => $huilesParId[$oilId],
        'oil_id' => $oilId,
        'pourcentage' => $pourcentage,
        'grammes' => $masseHuiles * $pourcentage / 100,
    ];
}

$resultat = calculerComposition($lignes, $surgraissage, $typeSoude, $ratioEauSoude);

$pdo = db();
$pdo->beginTransaction();

$stmt = $pdo->prepare('
    INSERT INTO recettes
        (user_id, nom, notes, type_soude, masse_huiles_g, surgraissage_pct, ratio_eau_soude, soude_g, eau_g, poids_total_g,
         durete, nettoyant, conditionnant, mousse_abondante, mousse_cremeuse, iode, ins)
    VALUES
        (:user_id, :nom, :notes, :type_soude, :masse_huiles_g, :surgraissage_pct, :ratio_eau_soude, :soude_g, :eau_g, :poids_total_g,
         :durete, :nettoyant, :conditionnant, :mousse_abondante, :mousse_cremeuse, :iode, :ins)
');
$stmt->execute([
    ':user_id' => $utilisateur['id'],
    ':nom' => $nom,
    ':notes' => $notes,
    ':type_soude' => $typeSoude,
    ':masse_huiles_g' => $resultat['masse_huiles_g'],
    ':surgraissage_pct' => $surgraissage,
    ':ratio_eau_soude' => $ratioEauSoude,
    ':soude_g' => $resultat['soude_g'],
    ':eau_g' => $resultat['eau_g'],
    ':poids_total_g' => $resultat['poids_total_g'],
    ':durete' => $resultat['indices']['durete'],
    ':nettoyant' => $resultat['indices']['nettoyant'],
    ':conditionnant' => $resultat['indices']['conditionnant'],
    ':mousse_abondante' => $resultat['indices']['mousse_abondante'],
    ':mousse_cremeuse' => $resultat['indices']['mousse_cremeuse'],
    ':iode' => $resultat['indices']['iode'],
    ':ins' => $resultat['indices']['ins'],
]);

$recetteId = (int) $pdo->lastInsertId();

$stmtLigne = $pdo->prepare('INSERT INTO recette_huiles (recette_id, oil_id, pourcentage, grammes) VALUES (:recette_id, :oil_id, :pourcentage, :grammes)');
foreach ($lignes as $l) {
    $stmtLigne->execute([
        ':recette_id' => $recetteId,
        ':oil_id' => $l['oil_id'],
        ':pourcentage' => $l['pourcentage'],
        ':grammes' => $l['grammes'],
    ]);
}

$pdo->commit();

header('Location: recette_view.php?id=' . $recetteId);
exit;
