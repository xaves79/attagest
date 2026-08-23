<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';
$utilisateur = exigerConnexion();

$id = (int) ($_GET['id'] ?? 0);
$stmt = db()->prepare('DELETE FROM oils WHERE id = :id AND user_id = :user_id AND est_personnalisee = 1');
$stmt->execute([':id' => $id, ':user_id' => $utilisateur['id']]);

header('Location: huiles.php');
exit;
