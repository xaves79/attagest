<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

if (utilisateurConnecte()) {
    header('Location: dashboard.php');
    exit;
}

$erreur = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $resultat = connecterUtilisateur($_POST['email'] ?? '', $_POST['mot_de_passe'] ?? '');
    if ($resultat['ok']) {
        header('Location: dashboard.php');
        exit;
    }
    $erreur = $resultat['erreur'];
}

$titrePage = 'Connexion';
require __DIR__ . '/includes/layout_header.php';
?>
<div class="page-auth">
    <div class="carte">
        <div class="logo-auth">
            <h1>🧼 <?= e(APP_NOM) ?></h1>
            <p class="aide"><?= e(APP_BASELINE) ?></p>
        </div>

        <?php if ($erreur): ?>
            <div class="alerte alerte-erreur"><?= e($erreur) ?></div>
        <?php endif; ?>

        <form method="post">
            <div class="champ">
                <label for="email">Adresse e-mail</label>
                <input type="email" id="email" name="email" required autofocus value="<?= e($_POST['email'] ?? '') ?>">
            </div>
            <div class="champ">
                <label for="mot_de_passe">Mot de passe</label>
                <input type="password" id="mot_de_passe" name="mot_de_passe" required>
            </div>
            <button type="submit" class="btn" style="width:100%;justify-content:center;">Se connecter</button>
        </form>
        <p class="aide" style="text-align:center;margin-top:18px;">
            Pas encore de compte ? <a href="register.php">Créer un compte</a>
        </p>
    </div>
</div>
<?php require __DIR__ . '/includes/layout_footer.php'; ?>
