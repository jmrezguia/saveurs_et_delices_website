
<?php

require_once __DIR__ . "/../config/Database.php";
$nom = "admin";
$email = "admin@gmail.com";
$motDePasse = "ChangeMoi123!";

// Générer un hash sécurisé
$hash = password_hash($motDePasse, PASSWORD_DEFAULT);

// Connexion à la base de données
$database = new Database();
$pdo = $database->connect();

// Vérifier si l'administrateur existe déjà
$check = $pdo->prepare("SELECT id FROM administrateurs WHERE email = ?");
$check->execute([$email]);

if ($check->fetch()) {
    exit("Cet administrateur existe déjà.");
}

// Ajouter l'administrateur
$sql = "INSERT INTO administrateurs (nom, email, mot_de_passe)
        VALUES (?, ?, ?)";

$stmt = $pdo->prepare($sql);
$stmt->execute([$nom, $email, $hash]);

echo "Administrateur créé avec succès !";
