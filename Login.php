<?php
session_start();

require_once __DIR__ . '/../config/Database.php';

$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email'] ?? '');
    $motDePasse = $_POST['mot_de_passe'] ?? '';

    try {
        $database = new Database();
        $pdo = $database->connect();

        $stmt = $pdo->prepare(
            "SELECT id, nom, email, mot_de_passe
             FROM administrateurs
             WHERE email = ?"
        );

        $stmt->execute([$email]);

        $admin = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($admin && password_verify($motDePasse, $admin['mot_de_passe'])) {

            session_regenerate_id(true);

            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_nom'] = $admin['nom'];

            header("Location: /admin/Dashboard.php");
            exit;

        } else {
            $erreur = "Adresse email ou mot de passe incorrect.";
        }

    } catch (PDOException $e) {
    $erreur = "Erreur technique : " . $e->getMessage();
}
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Connexion administrateur | Saveurs & Délices</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="/assets/css/pages/login.css">

    <script src="/assets/js/main.js" defer></script>
</head>

<body>

    <!-- header -->
    <header class="en-tete">

        <a href="/index.php" class="logo">
            <img src="/assets/images/logos/logo.webp"
                 class="logo-img"
                 alt="Logo Saveurs & Délices"
                 width="81"
                 height="66">

            <div class="logo-textes">
                <span class="logo-titre">SAVEURS & DÉLICES</span>
                <span class="logo-sous-titre">Blog culinaire gourmand</span>
            </div>
        </a>

        <nav class="navigation" id="navigationPrincipale" aria-label="Menu principal">
            <a href="/index.php">
                <i class="fa-solid fa-house" aria-hidden="true"></i> Accueil
            </a>

            <a href="/apropos.php">
                <i class="fa-solid fa-circle-info" aria-hidden="true"></i> À propos
            </a>

            <a href="/contact.php">
                <i class="fa-solid fa-envelope" aria-hidden="true"></i> Contact
            </a>
        </nav>

        <a href="/Login.php" class="connexion">
            <i class="fa-solid fa-arrow-right-to-bracket" aria-hidden="true"></i>
            Connexion
        </a>

        <button class="declencheur-menu" id="declencheurMenu" aria-label="Ouvrir le menu">
            <i class="fa-solid fa-bars" aria-hidden="true"></i>
        </button>

    </header>

    <!-- Container -->
    <main class="conteneur-admin">

        <div class="introduction-admin">
            <h1>Espace Administration</h1>
            <p>Connectez-vous pour gérer votre blog</p>
        </div>

        <div class="carte-connexion">

            <form action="/Login.php" method="POST">

                <?php if (!empty($erreur)): ?>
                    <p class="erreur-connexion">
                        <?= htmlspecialchars($erreur) ?>
                    </p>
                <?php endif; ?>

                <div class="groupe-champ">
                    <label for="champEmail">Adresse email</label>

                    <div class="enveloppe-champ">
                        <i class="fa-regular fa-envelope"></i>

                        <input
                            type="email"
                            id="champEmail"
                            name="email"
                            placeholder="email@exemple.com"
                            value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                            required>
                    </div>
                </div>

                <div class="groupe-champ">
                    <label for="champMotDePasse">Mot de passe</label>

                    <div class="enveloppe-champ">
                        <i class="fa-solid fa-lock"></i>

                        <input
                            type="password"
                            id="champMotDePasse"
                            name="mot_de_passe"
                            placeholder="******"
                            required>
                    </div>
                </div>

                <div class="mot-de-passe-oublie">
                    <a href="#">Mot de passe oublié ?</a>
                </div>

                <button type="submit" class="bouton-connexion">
                    Se connecter
                </button>

            </form>

            <div class="retour-accueil">
                <a href="/index.php">Retour à l'accueil</a>
            </div>

        </div>

    </main>

    <!-- footer -->
    <footer>

        <h3>© 2026 Saveurs & Délices. Tous droits réservés.</h3>

        <p>Un blog culinaire pour partager la passion de la cuisine</p>

        <div class="reseaux-sociaux">

            <a href="https://www.instagram.com/saveurs_et_delices_traiteur/"
               target="_blank"
               aria-label="Instagram">
                <i class="fa-brands fa-instagram" aria-hidden="true"></i>
                SAVEURSDELICES
            </a>

            <a href="https://www.facebook.com/saveursetdelices.net/"
               target="_blank"
               aria-label="Facebook">
                <i class="fa-brands fa-facebook" aria-hidden="true"></i>
                @saveursdelices
            </a>

            <a href="https://www.youtube.com/channel/UCkjZTxEpBRsdzaHDBz9t2GQ/videos"
               target="_blank"
               aria-label="Youtube">
                <i class="fa-brands fa-youtube" aria-hidden="true"></i>
                SAVEURSDELICES
            </a>

        </div>

    </footer>

</body>
</html>