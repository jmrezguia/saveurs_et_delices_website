<?php

// Chargement des dépendances
require_once "../config/Database.php";
require_once "../models/Article.php";

// Connexion à la base de données
$database = new Database();
$pdo = $database->connect();

// Initialisation du modèle Article
$articleModel = new Article($pdo);

// Récupération des articles
$articles = $articleModel->getAll();

?>

<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Administration</title>

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link rel="stylesheet" href="/SAVEURS_ET_DELICES/assets/css/pages/dashboard.css">

  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="/SAVEURS_ET_DELICES/assets/js/main.js" defer></script>
  <script src="/SAVEURS_ET_DELICES/assets/js/articles.js" defer></script>
</head>

<body>

  <!-- Header -->
  <header class="header">

    <a href="/SAVEURS_ET_DELICES/public-pages/index.php" class="logo" aria-label="Retour à l'accueil">
      <img
        src="/SAVEURS_ET_DELICES/assets/images/logos/logo.webp"
        class="logo-img"
        alt="Logo Saveurs & Délices"
        width="81"
        height="66">

      <div class="logo-texts">
        <span class="logo-text">SAVEURS & DÉLICES</span>
        <span class="logo-sub">Blog culinaire gourmand</span>
      </div>
    </a>

    <button class="nav-toggle" aria-label="Ouvrir le menu" aria-expanded="false">
      <i class="fa-solid fa-bars" aria-hidden="true"></i>
    </button>

    <nav class="nav" aria-label="Navigation principale">
      <a href="/SAVEURS_ET_DELICES/public-pages/index.php">
        <i class="fa-solid fa-house" aria-hidden="true"></i>
        Accueil
      </a>

      <a href="#">
        <i class="fa-solid fa-circle-info" aria-hidden="true"></i>
        À propos
      </a>

      <a href="#">
        <i class="fa-solid fa-envelope" aria-hidden="true"></i>
        Contacts
      </a>
    </nav>

    <a href="#" class="logout" aria-label="Se déconnecter">
      <i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i>
      Déconnexion
    </a>

  </header>
  <!-- Fin Header -->

  <div class="menu-overlay"></div>

  <!-- Contenu principal -->
  <main class="container">

    <!-- Administration -->
    <section class="admin-title" aria-labelledby="admin-title">
      <h1 id="admin-title">Administration</h1>

      <div class="tabs" role="navigation" aria-label="Navigation administration">
        <div class="tab-box">
          <i class="fa-regular fa-file-lines" aria-hidden="true"></i>
          <button type="button">Articles</button>
        </div>

        <div class="tab-box">
          <i class="fa-regular fa-comments" aria-hidden="true"></i>
          <button type="button">Commentaires</button>
        </div>

        <div class="tab-box">
          <i class="fa-solid fa-chart-column" aria-hidden="true"></i>
          <button type="button">Statistiques</button>
        </div>
      </div>
    </section>
    

    <!-- Gestion des articles -->
    <section class="section-header" aria-labelledby="articles-title">
      <h2 id="articles-title">Gestion des articles</h2>

      <a
        href="/SAVEURS_ET_DELICES/admin/articles/create.php"
        class="btn-add"
        aria-label="Créer un nouvel article">
        <i class="fa-solid fa-plus" aria-hidden="true"></i>
        Nouvel Article
      </a>
    </section>

    <section class="filters" aria-label="Filtres des articles">
      <div class="filter-group">
        <label for="searchArticle">
          <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
          Rechercher
        </label>

        <input
          type="text"
          id="searchArticle"
          placeholder="Rechercher par titre, catégorie ou auteur...">
      </div>

      <div class="filter-group">
        <label for="dateFilter">
          <i class="fa-regular fa-calendar" aria-hidden="true"></i>
          Filtrer par date
        </label>

        <select id="dateFilter">
          <option>Toutes les dates</option>
          <option>Janvier 2025</option>
          <option>Février 2025</option>
        </select>
      </div>

      <p class="results">
        <?= count($articles); ?> article(s) trouvé(s)
      </p>
    </section>
    

    <!-- Tableau des articles -->
    <section class="table-container" aria-label="Liste des articles">
      <table>
        <thead>
          <tr>
            <th scope="col">Titre</th>
            <th scope="col">Catégorie</th>
            <th scope="col">Auteur</th>
            <th scope="col">Date</th>
            <th scope="col">Vues</th>
            <th scope="col">Actions</th>
          </tr>
        </thead>

        <tbody>

          <?php foreach ($articles as $article): ?>

            <tr>
              <td data-label="Titre">
                <?= htmlspecialchars($article["titre"]); ?>
              </td>

              <td data-label="Catégorie">
                <span class="badge">
                  <?= htmlspecialchars($article["categorie"]); ?>
                </span>
              </td>

              <td data-label="Auteur">
               <?= htmlspecialchars($article["auteur"]); ?>
                 </td>

              <td data-label="Date">
                <?= date("d/m/Y", strtotime($article["created_at"])); ?>
              </td>

              <td data-label="Vues">
                <i class="fa-regular fa-eye" aria-hidden="true"></i>
                <?= htmlspecialchars($article["vues"]); ?>
              </td>

              <td data-label="Actions">
                <div class="actions">

                  <a
                    href="/SAVEURS_ET_DELICES/admin/articles/edit.php?id=<?= htmlspecialchars($article["id"]); ?>"
                    aria-label="Modifier l'article <?= htmlspecialchars($article["titre"]); ?>">
                    <i class="fa-solid fa-pen-to-square edit" aria-hidden="true"></i>
                  </a>

                  <button
                    type="button"
                    class="deleteArticleBtn"
                    data-id="<?= htmlspecialchars($article["id"]); ?>"
                    aria-label="Supprimer l'article <?= htmlspecialchars($article["titre"]); ?>">
                    <i class="fa-solid fa-trash delete" aria-hidden="true"></i>
                  </button>

                </div>
              </td>
            </tr>

          <?php endforeach; ?>

        </tbody>
      </table>
    </section>
    <!-- Fin Tableau des articles -->

  </main>
  <!-- Fin Contenu principal -->

  <!-- Footer -->
  <footer>
    <h3>© 2025 Saveurs & Délices. Tous droits réservés.</h3>

    <p>
      Un blog culinaire pour partager la passion de la cuisine
    </p>

    <div class="socials">
      <a href="#" aria-label="Instagram">
        <i class="fa-brands fa-instagram" aria-hidden="true"></i>
        SAVEURSDELICES
      </a>

      <a href="#" aria-label="Twitter">
        <i class="fa-brands fa-twitter" aria-hidden="true"></i>
        @saveursdelices
      </a>

      <a href="#" aria-label="Youtube">
        <i class="fa-brands fa-youtube" aria-hidden="true"></i>
        SAVEURSDELICES
      </a>
    </div>
  </footer>
 

</body>
</html>

