<?php
declare(strict_types=1);

session_start();

// Déconnexion simple : on supprime l’ID utilisateur de la session.
unset($_SESSION['user_id']);

header('Location: /index.php');
exit;

