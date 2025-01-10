# 🌸 Matine – Site E-commerce de Produits Cosmétiques

**Matine** est une boutique en ligne dédiée à la vente de produits cosmétiques et de soins. Le projet a été développé avec HTML, CSS, JavaScript, PHP et MySQL, dans le but de proposer une expérience d'achat complète, intuitive et sécurisée.

Le site intègre un espace client, un panier dynamique, un système de commande, ainsi qu'un back-office permettant à l'administrateur de gérer les produits et les commandes.

---

## ✨ Fonctionnalités principales

### 🛍️ Espace client

- Catalogue dynamique de produits cosmétiques.
- Consultation des fiches produits (description, ingrédients, prix et stock).
- Recherche de produits par mot-clé.
- Filtrage par catégorie et par prix.
- Tri des produits par nom et prix.
- Panier dynamique avec gestion des quantités.
- Inscription et authentification des clients.
- Espace personnel avec historique des commandes.
- Processus de commande avec choix de livraison (Standard ou Express).
- Application de codes promotionnels.
- Système d'avis et de notation des produits.
- Newsletter avec e-mail de bienvenue.
- E-mails automatiques de confirmation de commande.

### ⚙️ Espace administrateur

- Tableau de bord avec statistiques.
- Gestion des produits : ajout, modification et suppression.
- Téléversement et gestion des images des produits.
- Consultation des commandes.
- Modification du statut des commandes.
- Espace d'administration indépendant de l'espace client.

### 🔐 Sécurité

Plusieurs mécanismes de sécurité ont été intégrés :

- Requêtes préparées PDO contre les injections SQL.
- Hachage des mots de passe avec `password_hash()`.
- Vérification des mots de passe avec `password_verify()`.
- Protection contre les attaques XSS avec `htmlspecialchars()`.
- Protection CSRF avec des jetons de session.
- Protection contre les tentatives de connexion répétées (anti brute-force).
- Cookies de session sécurisés.
- Validation des fichiers lors de l'upload des images.
- Transactions SQL pour sécuriser l'enregistrement des commandes.
- Séparation des sessions et des accès administrateur et client.

---

## 🛠️ Technologies utilisées

| Technologie | Utilisation |
|---|---|
| HTML5 | Structure des pages |
| CSS3 | Design et responsive design |
| JavaScript | Interactivité et fonctionnalités dynamiques |
| PHP 8.x | Développement back-end |
| PDO | Connexion et accès à la base de données |
| MySQL | Gestion des données |
| phpMyAdmin | Administration de la base de données |
| WampServer | Environnement de développement local |
| PHPMailer | Envoi des e-mails |
| Mailtrap | Test des e-mails en environnement sandbox |

---

## 🗄️ Base de données

Le projet utilise une base de données MySQL nommée `matine_db`, composée de 9 tables :

| Table | Description |
|---|---|
| `categories` | Catégories des produits |
| `produits` | Catalogue des produits |
| `clients` | Comptes des clients |
| `commandes` | Informations des commandes |
| `commande_lignes` | Détails des achats |
| `admins` | Comptes administrateurs |
| `avis` | Notes et commentaires |
| `newsletter_abonnes` | Abonnés à la newsletter |
| `codes_promo` | Codes de réduction |

---

## 📁 Architecture du projet

```text
matine-site/
│
├── admin/                  # Back-office administrateur
│   ├── includes/
│   └── ...
│
├── config/                 # Configuration de la base de données
│   ├── database.php
│   └── email.php
│
├── includes/               # Fichiers communs et fonctions
│   ├── header.php
│   ├── footer.php
│   ├── fonctions.php
│   └── envoyer-email.php
│
├── lib/                    # Bibliothèque PHPMailer
│
├── css/
│   └── style.css
│
├── js/
│   └── script.js
│
├── assets/                 # Ressources graphiques et médias
├── images/                 # Images du site
├── uploads/
│   └── produits/           # Images téléversées
│
├── index.php               # Page d'accueil
├── categorie.php           # Liste des catégories
├── produit.php             # Détails d'un produit
├── recherche.php           # Recherche
├── panier.php              # Panier
├── commande.php            # Processus de commande
├── connexion.php           # Authentification
├── inscription.php         # Création de compte
└── README.md
```

---

## 🚀 Installation et exécution

Le projet fonctionne actuellement dans un environnement local avec WampServer.

### 1. Prérequis

- WampServer (Apache, PHP et MySQL).
- PHP .
- MySQL.
- Navigateur web.

### 2. Cloner le projet

Ouvrir Git Bash et exécuter :

```bash
git clone https://github.com/amirachetouh/Site-e-commerce-Matine.git
```

Puis placer le dossier du projet dans le répertoire `www` de WampServer.

**Remarque :** adapter l'URL de clonage si nécessaire à l'adresse exacte du dépôt GitHub.

### 3. Configurer la base de données

1. Démarrer WampServer.
2. Ouvrir phpMyAdmin.
3. Créer une base de données nommée `matine_db`.
4. Importer les scripts SQL fournis dans le projet.
5. Vérifier les paramètres de connexion dans `config/database.php`.

### 4. Configurer les e-mails

Configurer les paramètres SMTP dans `config/email.php`.

Le projet utilise PHPMailer avec Mailtrap en mode sandbox pour tester l'envoi des e-mails.

### 5. Lancer le site

Ouvrir le navigateur et accéder à :

```text
http://localhost/matine-site/
```

---

## 📧 Gestion des e-mails

Le système utilise PHPMailer pour :

- Envoyer les confirmations de commande.
- Envoyer les e-mails de bienvenue après inscription à la newsletter.
- Transmettre les codes promotionnels associés.

Mailtrap est utilisé pour tester les e-mails en environnement sandbox.

---

## 📊 État du projet

- [x] Interface utilisateur.
- [x] Catalogue dynamique.
- [x] Recherche et filtres.
- [x] Gestion du panier.
- [x] Authentification des clients.
- [x] Gestion des commandes.
- [x] Codes promotionnels.
- [x] Avis clients.
- [x] Back-office administrateur.
- [x] Gestion des produits et des commandes.
- [x] Sécurisation des formulaires et des sessions.
- [x] Envoi d'e-mails automatiques.

**État actuel :** projet fonctionnel en environnement local. Il n'est pas encore déployé en production.

---

## 👩‍💻 Auteur

**CHETOUH AMIRA NARIMENE**

Projet réalisé dans le cadre d'un projet de développement web.

---

⭐ Merci de consulter mon projet **Matine – Site E-commerce** !
