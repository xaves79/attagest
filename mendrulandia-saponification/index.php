<?php
require_once __DIR__ . '/includes/auth.php';

header('Location: ' . (utilisateurConnecte() ? 'dashboard.php' : 'login.php'));
exit;
