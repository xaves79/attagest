<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';
$utilisateur = exigerConnexion();

$erreur = null;
$succes = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $type = $_POST['type'] ?? 'huile';
    $naoh = (float) str_replace(',', '.', $_POST['indice_naoh'] ?? '0');

    if ($nom === '' || $naoh <= 0) {
        $erreur = "Le nom et l'indice NaOH (supérieur à 0) sont obligatoires.";
    } else {
        $stmt = db()->prepare('
            INSERT INTO oils
                (nom, type, indice_naoh, indice_koh, indice_iode, ins, lauric, myristic, palmitic, stearic, ricinoleic, oleic, linoleic, linolenic, est_personnalisee, user_id)
            VALUES
                (:nom, :type, :naoh, :koh, :iode, :ins, :lauric, :myristic, :palmitic, :stearic, :ricinoleic, :oleic, :linoleic, :linolenic, 1, :user_id)
        ');
        $stmt->execute([
            ':nom' => $nom,
            ':type' => $type,
            ':naoh' => $naoh,
            ':koh' => round($naoh * 1.403, 4),
            ':iode' => (float) str_replace(',', '.', $_POST['indice_iode'] ?? '0'),
            ':ins' => (float) str_replace(',', '.', $_POST['ins'] ?? '0'),
            ':lauric' => (float) str_replace(',', '.', $_POST['lauric'] ?? '0'),
            ':myristic' => (float) str_replace(',', '.', $_POST['myristic'] ?? '0'),
            ':palmitic' => (float) str_replace(',', '.', $_POST['palmitic'] ?? '0'),
            ':stearic' => (float) str_replace(',', '.', $_POST['stearic'] ?? '0'),
            ':ricinoleic' => (float) str_replace(',', '.', $_POST['ricinoleic'] ?? '0'),
            ':oleic' => (float) str_replace(',', '.', $_POST['oleic'] ?? '0'),
            ':linoleic' => (float) str_replace(',', '.', $_POST['linoleic'] ?? '0'),
            ':linolenic' => (float) str_replace(',', '.', $_POST['linolenic'] ?? '0'),
            ':user_id' => $utilisateur['id'],
        ]);
        $succes = "Corps gras « {$nom} » ajouté à votre bibliothèque.";
    }
}

$stmt = db()->prepare('
    SELECT * FROM oils
    WHERE est_personnalisee = 0 OR user_id = :user_id
    ORDER BY est_personnalisee ASC, nom ASC
');
$stmt->execute([':user_id' => $utilisateur['id']]);
$huiles = $stmt->fetchAll();

$titrePage = 'Bibliothèque de corps gras';
$pageActive = 'huiles';
require __DIR__ . '/includes/layout_header.php';
?>

<div class="entete-page">
    <div>
        <h1>Bibliothèque de corps gras</h1>
        <p class="sous-titre">Huiles, graisses et beurres de référence avec leurs indices de saponification.</p>
    </div>
</div>

<?php if ($succes): ?><div class="alerte alerte-succes"><?= e($succes) ?></div><?php endif; ?>
<?php if ($erreur): ?><div class="alerte alerte-erreur"><?= e($erreur) ?></div><?php endif; ?>

<div class="grille" style="grid-template-columns: 2fr 1fr; align-items:start;">
    <div class="carte">
        <h3 style="margin-bottom:14px;">Corps gras disponibles (<?= count($huiles) ?>)</h3>
        <div style="overflow-x:auto;">
        <table>
            <thead>
                <tr><th>Nom</th><th>Type</th><th>NaOH</th><th>KOH</th><th>Iode</th><th>INS</th><th></th></tr>
            </thead>
            <tbody>
            <?php foreach ($huiles as $h): ?>
                <tr>
                    <td>
                        <?= e($h['nom']) ?>
                        <?php if ($h['est_personnalisee']): ?><span class="tag-huile">personnalisée</span><?php endif; ?>
                    </td>
                    <td><?= e($h['type']) ?></td>
                    <td><?= formatNombre($h['indice_naoh'], 3) ?></td>
                    <td><?= formatNombre($h['indice_koh'], 3) ?></td>
                    <td><?= formatNombre($h['indice_iode'], 0) ?></td>
                    <td><?= formatNombre($h['ins'], 0) ?></td>
                    <td>
                        <?php if ($h['est_personnalisee'] && $h['user_id'] == $utilisateur['id']): ?>
                            <a class="btn btn-sm btn-danger" href="huile_delete.php?id=<?= (int) $h['id'] ?>" onclick="return confirm('Supprimer ce corps gras ?');">Supprimer</a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div>
    </div>

    <div class="carte">
        <h3>Ajouter un corps gras personnalisé</h3>
        <p class="aide" style="margin-bottom:16px;">Utilisez les valeurs exactes de votre fournisseur pour plus de précision.</p>
        <form method="post">
            <div class="champ">
                <label for="nom">Nom</label>
                <input type="text" id="nom" name="nom" required>
            </div>
            <div class="champ">
                <label for="type">Type</label>
                <select id="type" name="type">
                    <option value="huile">Huile</option>
                    <option value="graisse">Graisse</option>
                    <option value="beurre">Beurre</option>
                    <option value="cire">Cire</option>
                </select>
            </div>
            <div class="champ">
                <label for="indice_naoh">Indice de saponification NaOH</label>
                <input type="text" id="indice_naoh" name="indice_naoh" placeholder="ex : 0.135" required>
            </div>
            <div class="champ">
                <label for="indice_iode">Indice d'iode</label>
                <input type="text" id="indice_iode" name="indice_iode" placeholder="ex : 80">
            </div>
            <div class="champ">
                <label for="ins">INS</label>
                <input type="text" id="ins" name="ins" placeholder="ex : 109">
            </div>
            <p class="aide" style="margin-bottom:10px;">Profil d'acides gras (%), facultatif :</p>
            <div class="grille grille-2">
                <div class="champ"><label for="lauric">Laurique</label><input type="text" id="lauric" name="lauric"></div>
                <div class="champ"><label for="myristic">Myristique</label><input type="text" id="myristic" name="myristic"></div>
                <div class="champ"><label for="palmitic">Palmitique</label><input type="text" id="palmitic" name="palmitic"></div>
                <div class="champ"><label for="stearic">Stéarique</label><input type="text" id="stearic" name="stearic"></div>
                <div class="champ"><label for="ricinoleic">Ricinoléique</label><input type="text" id="ricinoleic" name="ricinoleic"></div>
                <div class="champ"><label for="oleic">Oléique</label><input type="text" id="oleic" name="oleic"></div>
                <div class="champ"><label for="linoleic">Linoléique</label><input type="text" id="linoleic" name="linoleic"></div>
                <div class="champ"><label for="linolenic">Linolénique</label><input type="text" id="linolenic" name="linolenic"></div>
            </div>
            <button type="submit" class="btn btn-or" style="width:100%;justify-content:center;margin-top:6px;">Ajouter à ma bibliothèque</button>
        </form>
    </div>
</div>

<?php require __DIR__ . '/includes/layout_footer.php'; ?>
