<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

if (utilisateurConnecte()) {
    header('Location: dashboard.php');
    exit;
}

$erreur = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (($_POST['mot_de_passe'] ?? '') !== ($_POST['mot_de_passe_confirmation'] ?? '')) {
        $erreur = 'Les mots de passe ne correspondent pas.';
    } else {
        $resultat = inscrireUtilisateur($_POST['nom'] ?? '', $_POST['email'] ?? '', $_POST['mot_de_passe'] ?? '');
        if ($resultat['ok']) {
            header('Location: dashboard.php');
            exit;
        }
        $erreur = $resultat['erreur'];
    }
}

$titrePage = 'Créer un compte';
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
                <label for="nom">Nom</label>
                <input type="text" id="nom" name="nom" required autofocus value="<?= e($_POST['nom'] ?? '') ?>">
            </div>
            <div class="champ">
                <label for="email">Adresse e-mail</label>
                <input type="email" id="email" name="email" required value="<?= e($_POST['email'] ?? '') ?>">
            </div>
            <div class="champ">
                <label for="mot_de_passe">Mot de passe</label>
                <input type="password" id="mot_de_passe" name="mot_de_passe" required minlength="6">
                <p class="aide">6 caractères minimum.</p>
            </div>
            <div class="champ">
                <label for="mot_de_passe_confirmation">Confirmer le mot de passe</label>
                <input type="password" id="mot_de_passe_confirmation" name="mot_de_passe_confirmation" required minlength="6">
            </div>
            <button type="submit" class="btn" style="width:100%;justify-content:center;">Créer mon compte</button>
        </form>
        <p class="aide" style="text-align:center;margin-top:18px;">
            Déjà inscrit ? <a href="login.php">Se connecter</a>
        </p>
    </div>
</div>
<?php require __DIR__ . '/includes/layout_footer.php'; ?>
