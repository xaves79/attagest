<?php
/**
 * Authentification multi-utilisateurs (sessions PHP + mots de passe hachés).
 */

require_once __DIR__ . '/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function utilisateurConnecte(): ?array
{
    if (empty($_SESSION['user_id'])) {
        return null;
    }
    static $cache = null;
    if ($cache !== null) {
        return $cache;
    }
    $stmt = db()->prepare('SELECT id, nom, email, created_at FROM users WHERE id = :id');
    $stmt->execute([':id' => $_SESSION['user_id']]);
    $u = $stmt->fetch();
    if (!$u) {
        session_destroy();
        return null;
    }
    return $cache = $u;
}

function exigerConnexion(): array
{
    $u = utilisateurConnecte();
    if (!$u) {
        header('Location: login.php');
        exit;
    }
    return $u;
}

function inscrireUtilisateur(string $nom, string $email, string $motDePasse): array
{
    $nom = trim($nom);
    $email = strtolower(trim($email));

    if ($nom === '' || $email === '' || $motDePasse === '') {
        return ['ok' => false, 'erreur' => 'Tous les champs sont obligatoires.'];
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return ['ok' => false, 'erreur' => 'Adresse e-mail invalide.'];
    }
    if (strlen($motDePasse) < 6) {
        return ['ok' => false, 'erreur' => 'Le mot de passe doit contenir au moins 6 caractères.'];
    }

    $stmt = db()->prepare('SELECT id FROM users WHERE email = :email');
    $stmt->execute([':email' => $email]);
    if ($stmt->fetch()) {
        return ['ok' => false, 'erreur' => 'Un compte existe déjà avec cet e-mail.'];
    }

    $hash = password_hash($motDePasse, PASSWORD_DEFAULT);
    $stmt = db()->prepare('INSERT INTO users (nom, email, mot_de_passe) VALUES (:nom, :email, :hash)');
    $stmt->execute([':nom' => $nom, ':email' => $email, ':hash' => $hash]);

    $_SESSION['user_id'] = (int) db()->lastInsertId();
    return ['ok' => true];
}

function connecterUtilisateur(string $email, string $motDePasse): array
{
    $email = strtolower(trim($email));
    $stmt = db()->prepare('SELECT * FROM users WHERE email = :email');
    $stmt->execute([':email' => $email]);
    $u = $stmt->fetch();

    if (!$u || !password_verify($motDePasse, $u['mot_de_passe'])) {
        return ['ok' => false, 'erreur' => 'E-mail ou mot de passe incorrect.'];
    }

    $_SESSION['user_id'] = (int) $u['id'];
    return ['ok' => true];
}

function deconnecterUtilisateur(): void
{
    $_SESSION = [];
    session_destroy();
}
