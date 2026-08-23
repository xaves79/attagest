<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';
$utilisateur = exigerConnexion();

$stmt = db()->prepare('SELECT * FROM recettes WHERE user_id = :user_id ORDER BY created_at DESC');
$stmt->execute([':user_id' => $utilisateur['id']]);
$recettes = $stmt->fetchAll();

$titrePage = 'Historique des recettes';
$pageActive = 'recettes';
require __DIR__ . '/includes/layout_header.php';
?>

<div class="entete-page">
    <div>
        <h1>Historique des compositions</h1>
        <p class="sous-titre"><?= count($recettes) ?> recette(s) enregistrée(s).</p>
    </div>
    <a href="recette_new.php" class="btn btn-or">+ Nouvelle recette</a>
</div>

<?php if (empty($recettes)): ?>
    <div class="carte" style="text-align:center;padding:50px 20px;">
        <p>Vous n'avez encore aucune composition enregistrée.</p>
        <a href="recette_new.php" class="btn" style="margin-top:10px;">Créer ma première recette</a>
    </div>
<?php else: ?>
    <div class="carte">
        <div style="overflow-x:auto;">
        <table>
            <thead>
                <tr>
                    <th>Recette</th><th>Soude</th><th>Poids total</th><th>Score qualité</th><th>Créée le</th><th></th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($recettes as $r):
                $indices = [
                    'durete' => $r['durete'], 'nettoyant' => $r['nettoyant'], 'conditionnant' => $r['conditionnant'],
                    'mousse_abondante' => $r['mousse_abondante'], 'mousse_cremeuse' => $r['mousse_cremeuse'],
                    'iode' => $r['iode'], 'ins' => $r['ins'],
                ];
                $score = scoreGlobalQualite($indices);
            ?>
                <tr>
                    <td><a href="recette_view.php?id=<?= (int) $r['id'] ?>"><strong><?= e($r['nom']) ?></strong></a></td>
                    <td><?= formatNombre($r['soude_g'], 0) ?> g <?= e($r['type_soude']) ?></td>
                    <td><?= formatNombre($r['poids_total_g'], 0) ?> g</td>
                    <td><span class="badge <?= $score >= 70 ? 'badge-ok' : ($score >= 40 ? 'badge-info' : 'badge-attention') ?>"><?= $score ?>%</span></td>
                    <td><?= e(date('d/m/Y', strtotime($r['created_at']))) ?></td>
                    <td style="display:flex;gap:6px;">
                        <a class="btn btn-sm btn-fantome" href="recette_view.php?id=<?= (int) $r['id'] ?>">Voir</a>
                        <a class="btn btn-sm btn-danger" href="recette_delete.php?id=<?= (int) $r['id'] ?>" onclick="return confirm('Supprimer cette recette ?');">Suppr.</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div>
    </div>
<?php endif; ?>

<?php require __DIR__ . '/includes/layout_footer.php'; ?>
