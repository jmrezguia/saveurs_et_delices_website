# Saveurs & Délices

## Présentation du projet

Saveurs & Délices est une application web développée dans le cadre de la formation Développeur Web et Web Mobile (DWWM).

Ce projet a été réalisé en équipe avec Chloé et Walid. Il s'agit d'un blog culinaire permettant aux visiteurs de consulter des recettes de cuisine et aux administrateurs de gérer le contenu du site via une interface d'administration dédiée.

L'objectif du projet était de mettre en œuvre les compétences acquises en développement front-end et back-end à travers la création d'une application web dynamique reposant sur une architecture structurée, une base de données relationnelle et une interface responsive.

---

# Fonctionnalités

## Espace public

### Page d'accueil

- Affichage dynamique des recettes
- Recherche d'articles par mot-clé
- Filtrage des recettes par catégorie
- Affichage des tags associés aux articles
- Navigation responsive

### Détail d'un article

- Consultation complète d'une recette
- Affichage des ingrédients
- Affichage des étapes de préparation
- Affichage de la catégorie
- Affichage des tags
- Affichage de l'auteur
- Affichage de la date de publication
- Incrémentation automatique du nombre de vues
- Possibilité pour le visiteur de laisser un commentaire

### Page À propos

- Présentation du blog
- Présentation du projet
- Présentation de l'équipe
- Navigation responsive

### Page Contact

- Formulaire de contact
- Coordonnées de contacts
- Enregistrement des messages dans la structure
- Email de confirmation de reception de formulaire

---

## Espace Administration

### Tableau de bord

- Vue d'ensemble des données du site
- Navigation vers les différents modules d'administration

### Gestion des articles

- Création d'articles
- Modification d'articles
- Suppression d'articles
- Consultation des articles
- Upload d'images
- Gestion des catégories
- Gestion des tags

### Gestion des commentaires

- Consultation des commentaires
- Validation des commentaires
- Suppression des commentaires

### Statistiques

- Nombre total d'articles
- Nombre total de commentaires
- Commentaires en attentes / Approuvé
- Nombre de vues
- Informations statistiques du blog

---

# Technologies utilisées

## Front-End

- HTML5
- CSS3
- JavaScript
- jQuery
- AJAX
- Font Awesome

## Back-End

- PHP 8
- PHP Orienté Objet
- PDO
- Architecture MVC simplifiée

## Base de données

- MySQL
- phpMyAdmin

## Outils

- Visual Studio Code
- Git
- GitHub
- WAMP Server
- Figma
- Lucidchart

---

# Architecture du projet

SAVEURS_ET_DELICES/

├── admin/

│ ├── Dashboard.php

│ ├── Articles.php

│ ├── Commentaires.php

│ ├── Statistiques.php

│ └── ...

├── assets/

│ ├── css/

│ ├── js/

│ └── images/

├── config/

│ └── Database.php

├── controllers/

│ └── ArticleController.php

├── models/

│ └── Article.php

├── public-pages/

│ ├── index.php

│ ├── article-details.php

│ ├── about.php

│ └── contact.php

├── uploads/

│ └── articles/

└── database/

---

# Base de données

La base de données a été conçue sous MySQL à partir d'un Modèle Entité-Association (MEA).

Elle repose notamment sur les tables suivantes :

- articles
- categories
- tags
- article_tag
- commentaires
- messages_contact
- utilisateurs

Des relations ont été mises en place afin de garantir la cohérence des données et faciliter les échanges entre les différentes fonctionnalités du site.

---

# Fonctionnement général

### Consultation d'un article

1. L'utilisateur consulte la page d'accueil.
2. Il sélectionne un article.
3. L'identifiant de l'article est transmis dans l'URL.
4. PHP récupère les informations depuis la base de données.
5. Le nombre de vues est automatiquement incrémenté.
6. Les données sont affichées dynamiquement dans la page.

### Création d'un article

1. L'administrateur remplit le formulaire.
2. JavaScript récupère les données.
3. Une requête AJAX est envoyée vers le contrôleur PHP.
4. Le contrôleur traite les données.
5. L'image est enregistrée sur le serveur.
6. Le modèle Article exécute les requêtes SQL.
7. Les données sont enregistrées dans MySQL.
8. Une réponse JSON est renvoyée à l'interface.

---

# Sécurité

Plusieurs mécanismes de sécurité ont été mis en place :

- Utilisation de PDO et de requêtes préparées
- Protection contre les injections SQL
- Utilisation de htmlspecialchars() pour prévenir les attaques XSS
- Validation des données utilisateur
- Contrôle des extensions des fichiers uploadés
- Génération de noms uniques pour les images

---

# Responsive Design

L'application a été développée selon une approche responsive afin de garantir une expérience utilisateur optimale sur :

- Ordinateur
- Tablette
- Smartphone

Des tests d'affichage ont été réalisés pour vérifier le comportement de l'interface sur différents formats d'écran.

---

# Travail collaboratif

Le projet a été réalisé en équipe à l'aide de GitHub afin de faciliter le partage du code source et le suivi des versions.

Les différentes fonctionnalités ont été réparties entre les membres de l'équipe tout en maintenant une coordination régulière afin de garantir la cohérence globale du projet.

---

# Équipe projet

- Jihen Mahmoudi
- Chloé
- Walid

Projet réalisé dans le cadre de la formation Développeur Web et Web Mobile (DWWM).
