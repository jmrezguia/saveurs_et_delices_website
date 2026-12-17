
<?php
session_start();

// Supprimer les variables de session
$_SESSION = [];

// Détruire la session administrateur
session_destroy();

// Retourner à l'accueil
header("Location: /index.php");
exit;
