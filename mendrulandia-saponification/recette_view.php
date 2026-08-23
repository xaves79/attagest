<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';
$utilisateur = exigerConnexion();

$id = (int) ($_GET['id'] ?? 0);
$stmt = db()->prepare('SELECT * FROM recettes WHERE id = :id AND user_id = :user_id');
$stmt->execute([':id' => $id, ':user_id' => $utilisateur['id']]);
$recette = $stmt->fetch();

if (!$recette) {
    header('Location: recettes.php');
    exit;
}

$stmt = db()->prepare('
    SELECT rh.pourcentage, rh.grammes, o.nom, o.type
    FROM recette_huiles rh
    JOIN oils o ON o.id = rh.oil_id
    WHERE rh.recette_id = :id
    ORDER BY rh.pourcentage DESC
');
$stmt->execute([':id' => $id]);
$ingredients = $stmt->fetchAll();

$indices = [
    'durete' => $recette['durete'], 'nettoyant' => $recette['nettoyant'], 'conditionnant' => $recette['conditionnant'],
    'mousse_abondante' => $recette['mousse_abondante'], 'mousse_cremeuse' => $recette['mousse_cremeuse'],
    'iode' => $recette['iode'], 'ins' => $recette['ins'],
];
$conseils = genererConseils($indices, $recette['surgraissage_pct'], $ingredients);
$score = scoreGlobalQualite($indices);

$plages = PLAGES_QUALITE;
$profilCles = ['durete', 'nettoyant', 'conditionnant', 'mousse_abondante', 'mousse_cremeuse'];
$donneesGraphique = [
    'labels' => array_map(fn($c) => $plages[$c]['label'], $profilCles),
    'valeurs' => array_map(fn($c) => (float) $indices[$c], $profilCles),
    'cibles' => array_map(fn($c) => ($plages[$c]['min'] + $plages[$c]['max']) / 2, $profilCles),
    'max' => max(60, max(array_map(fn($c) => (float) $indices[$c], $profilCles)) + 10),
    'iode' => (float) $indices['iode'],
    'ins' => (float) $indices['ins'],
];

$titrePage = $recette['nom'];
$pageActive = 'recettes';
require __DIR__ . '/includes/layout_header.php';
?>
<script type="application/json" id="donnees-recette"><?= json_encode($donneesGraphique) ?></script>

<div class="entete-page">
    <div>
        <h1><?= e($recette['nom']) ?></h1>
        <p class="sous-titre">Créée le <?= e(date('d/m/Y à H:i', strtotime($recette['created_at']))) ?></p>
    </div>
    <div style="display:flex;gap:8px;">
        <a href="recette_delete.php?id=<?= (int) $recette['id'] ?>" class="btn btn-danger" onclick="return confirm('Supprimer cette recette ?');">Supprimer</a>
        <a href="recette_new.php" class="btn btn-or">+ Nouvelle recette</a>
    </div>
</div>

<?php if (!empty($recette['notes'])): ?>
    <div class="carte" style="margin-bottom:20px;"><strong>Notes :</strong> <?= nl2br(e($recette['notes'])) ?></div>
<?php endif; ?>

<div class="grille grille-4" style="margin-bottom:20px;">
    <div class="carte stat"><div class="valeur"><?= formatNombre($recette['soude_g'], 0) ?> g</div><div class="libelle"><?= e($recette['type_soude']) ?></div></div>
    <div class="carte stat"><div class="valeur"><?= formatNombre($recette['eau_g'], 0) ?> g</div><div class="libelle">Eau</div></div>
    <div class="carte stat"><div class="valeur"><?= formatNombre($recette['poids_total_g'], 0) ?> g</div><div class="libelle">Poids total pâte</div></div>
    <div class="carte stat"><div class="valeur"><?= $score ?>%</div><div class="libelle">Score de qualité global</div></div>
</div>

<div class="grille grille-2" style="align-items:start;margin-bottom:20px;">
    <div class="carte">
        <h3>Composition</h3>
        <table>
            <thead><tr><th>Corps gras</th><th>%</th><th>Grammes</th></tr></thead>
            <tbody>
            <?php foreach ($ingredients as $ing): ?>
                <tr>
                    <td><?= e($ing['nom']) ?></td>
                    <td><?= formatNombre($ing['pourcentage'], 1) ?>%</td>
                    <td><?= formatNombre($ing['grammes'], 0) ?> g</td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <p class="aide" style="margin-top:12px;">
            Surgraissage : <?= formatNombre($recette['surgraissage_pct'], 1) ?>% ·
            Ratio eau:soude : <?= formatNombre($recette['ratio_eau_soude'], 2) ?>
        </p>
    </div>

    <div class="carte">
        <h3>Profil qualité</h3>
        <canvas id="graphique-radar" height="220"></canvas>
    </div>
</div>

<div class="grille grille-2" style="align-items:start;">
    <div class="carte">
        <h3>Indice d'iode &amp; INS</h3>
        <canvas id="graphique-barres" height="200"></canvas>
    </div>

    <div class="carte">
        <h3>Conseils de l'assistant</h3>
        <p class="aide" style="margin-top:-6px;">Analyse automatique de votre composition par rapport aux plages de qualité reconnues.</p>
        <div style="margin-top:10px;">
        <?php foreach ($conseils as $c): ?>
            <div class="conseil <?= e($c['type']) ?>">
                <div class="pastille-conseil"><?= $c['type'] === 'ok' ? '✓' : ($c['type'] === 'attention' ? '!' : 'i') ?></div>
                <div>
                    <h4><?= e($c['titre']) ?></h4>
                    <p><?= e($c['message']) ?></p>
                </div>
            </div>
        <?php endforeach; ?>
        </div>
    </div>
</div>

<?php require __DIR__ . '/includes/layout_footer.php'; ?>
