<?php

require_once __DIR__ . '/../config/Database.php';

$database = new Database();
$pdo = $database->connect();

$email = "admin@gmail.com";

// Remplace cette valeur par un nouveau mot de passe personnel
$nouveauMotDePasse = "MonNouveauMotDePasse2026!";

$hash = password_hash($nouveauMotDePasse, PASSWORD_DEFAULT);

$stmt = $pdo->prepare(
    "UPDATE administrateurs SET mot_de_passe = ? WHERE email = ?"
);

$stmt->execute([$hash, $email]);

echo $stmt->rowCount() > 0
    ? "Mot de passe administrateur réinitialisé."
    : "Aucune modification effectuée. Vérifie le compte.";