<?php
/**
 * En-tête HTML commun. Variables optionnelles avant inclusion :
 *   $titrePage (string) — titre affiché dans <title>
 *   $pageActive (string) — clé du lien de nav actif
 */
require_once __DIR__ . '/auth.php';
$utilisateur = utilisateurConnecte();
$titrePage = $titrePage ?? APP_NOM;
$pageActive = $pageActive ?? '';
?>
<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($titrePage) ?> · <?= e(APP_NOM) ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
<link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>🧼</text></svg>">
</head>
<body>
<header class="entete">
    <div class="conteneur barre">
        <a href="<?= $utilisateur ? 'dashboard.php' : 'index.php' ?>" class="marque">
            <span class="pastille">🧼</span>
            <span>
                <?= e(APP_NOM) ?>
                <span class="baseline"><?= e(APP_BASELINE) ?></span>
            </span>
        </a>
        <?php if ($utilisateur): ?>
        <nav class="nav-liens">
            <a href="dashboard.php" class="<?= $pageActive === 'dashboard' ? 'actif' : '' ?>">Tableau de bord</a>
            <a href="recette_new.php" class="<?= $pageActive === 'nouvelle' ? 'actif' : '' ?>">Nouvelle recette</a>
            <a href="recettes.php" class="<?= $pageActive === 'recettes' ? 'actif' : '' ?>">Historique</a>
            <a href="huiles.php" class="<?= $pageActive === 'huiles' ? 'actif' : '' ?>">Corps gras</a>
        </nav>
        <div class="nav-utilisateur">
            <span><?= e($utilisateur['nom']) ?></span>
            <a href="logout.php">Déconnexion</a>
        </div>
        <?php endif; ?>
    </div>
</header>
<main class="page">
<div class="conteneur">
