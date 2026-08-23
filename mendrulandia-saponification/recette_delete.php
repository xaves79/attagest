<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';
$utilisateur = exigerConnexion();

$id = (int) ($_GET['id'] ?? 0);
$stmt = db()->prepare('DELETE FROM recettes WHERE id = :id AND user_id = :user_id');
$stmt->execute([':id' => $id, ':user_id' => $utilisateur['id']]);

header('Location: recettes.php');
exit;
