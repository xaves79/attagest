<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';
$utilisateur = exigerConnexion();

$stmt = db()->prepare('SELECT COUNT(*) n FROM recettes WHERE user_id = :id');
$stmt->execute([':id' => $utilisateur['id']]);
$nbRecettes = (int) $stmt->fetch()['n'];

$stmt = db()->prepare('SELECT COUNT(*) n FROM oils WHERE est_personnalisee = 1 AND user_id = :id');
$stmt->execute([':id' => $utilisateur['id']]);
$nbHuilesPerso = (int) $stmt->fetch()['n'];

$stmt = db()->prepare('SELECT * FROM recettes WHERE user_id = :id ORDER BY created_at DESC LIMIT 5');
$stmt->execute([':id' => $utilisateur['id']]);
$dernieresRecettes = $stmt->fetchAll();

$scoreMoyen = 0;
if ($nbRecettes > 0) {
    $stmt = db()->prepare('SELECT durete, nettoyant, conditionnant, mousse_abondante, mousse_cremeuse, iode, ins FROM recettes WHERE user_id = :id');
    $stmt->execute([':id' => $utilisateur['id']]);
    $scores = array_map('scoreGlobalQualite', $stmt->fetchAll());
    $scoreMoyen = (int) round(array_sum($scores) / count($scores));
}

$titrePage = 'Tableau de bord';
$pageActive = 'dashboard';
require __DIR__ . '/includes/layout_header.php';
?>

<div class="entete-page">
    <div>
        <h1>Bonjour <?= e($utilisateur['nom']) ?> 👋</h1>
        <p class="sous-titre">Voici l'état de votre atelier de saponification.</p>
    </div>
    <a href="recette_new.php" class="btn btn-or">+ Nouvelle recette</a>
</div>

<div class="grille grille-3" style="margin-bottom:26px;">
    <div class="carte stat">
        <div class="valeur"><?= $nbRecettes ?></div>
        <div class="libelle">Compositions enregistrées</div>
    </div>
    <div class="carte stat">
        <div class="valeur"><?= $scoreMoyen ?>%</div>
        <div class="libelle">Score qualité moyen</div>
    </div>
    <div class="carte stat">
        <div class="valeur"><?= $nbHuilesPerso ?></div>
        <div class="libelle">Corps gras personnalisés</div>
    </div>
</div>

<div class="carte">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
        <h3 style="margin:0;">Dernières recettes</h3>
        <a href="recettes.php" class="aide">Voir tout l'historique →</a>
    </div>

    <?php if (empty($dernieresRecettes)): ?>
        <p class="aide">Aucune recette pour le moment. <a href="recette_new.php">Créez votre première composition</a>.</p>
    <?php else: ?>
        <table>
            <thead><tr><th>Recette</th><th>Soude</th><th>Poids total</th><th>Score</th><th>Date</th></tr></thead>
            <tbody>
            <?php foreach ($dernieresRecettes as $r):
                $indices = ['durete'=>$r['durete'],'nettoyant'=>$r['nettoyant'],'conditionnant'=>$r['conditionnant'],'mousse_abondante'=>$r['mousse_abondante'],'mousse_cremeuse'=>$r['mousse_cremeuse'],'iode'=>$r['iode'],'ins'=>$r['ins']];
                $score = scoreGlobalQualite($indices);
            ?>
                <tr>
                    <td><a href="recette_view.php?id=<?= (int) $r['id'] ?>"><?= e($r['nom']) ?></a></td>
                    <td><?= formatNombre($r['soude_g'], 0) ?> g <?= e($r['type_soude']) ?></td>
                    <td><?= formatNombre($r['poids_total_g'], 0) ?> g</td>
                    <td><span class="badge <?= $score >= 70 ? 'badge-ok' : ($score >= 40 ? 'badge-info' : 'badge-attention') ?>"><?= $score ?>%</span></td>
                    <td><?= e(date('d/m/Y', strtotime($r['created_at']))) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/includes/layout_footer.php'; ?>
