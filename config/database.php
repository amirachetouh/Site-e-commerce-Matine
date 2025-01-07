<?php
/**
 * config/database.php
 * -----------------------------------------------------------
 * Ce fichier ouvre une connexion à la base MySQL "seve_db"
 * en utilisant PDO (PHP Data Objects), et démarre la session
 * PHP (nécessaire pour le panier : $_SESSION['panier']).
 *
 * On utilise PDO plutôt que mysqli car :
 *  - il permet les "requêtes préparées" (protection contre les
 *    injections SQL, une faille de sécurité très courante)
 *  - la syntaxe est plus simple à réutiliser partout sur le site
 *
 * Pour l'utiliser dans une autre page PHP, il suffira d'écrire :
 *      require 'config/database.php';
 * et la variable $pdo ainsi que $_SESSION seront disponibles.
 * -----------------------------------------------------------
 */

// session_start() DOIT être appelé avant tout affichage HTML.
// On le fait ici car ce fichier est toujours inclus en tout premier.
if (session_status() === PHP_SESSION_NONE) {
    // Réglages de sécurité du cookie de session, à faire AVANT session_start() :
    // - httponly : le cookie est invisible pour JavaScript (empêche le vol de
    //   session via une faille XSS)
    // - samesite=Lax : le cookie n'est pas envoyé si un AUTRE site déclenche
    //   une requête vers le nôtre (protection CSRF supplémentaire)
    // - secure : le cookie ne circule que via HTTPS — activé automatiquement
    //   seulement si le site tourne déjà en HTTPS (jamais le cas sur WAMP en
    //   local, donc ça ne casse rien ici ; ça s'activera tout seul une fois
    //   le site en ligne avec un certificat SSL)
    $enHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');

    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'secure'   => $enHttps,
    ]);

    session_start();
}

// Informations de connexion (valeurs par défaut de WAMP)
$host   = '127.0.0.1';   // adresse du serveur MySQL (local)
$dbname = 'seve_db';     // nom de la base créée à l'étape 1
$user   = 'root';        // utilisateur par défaut de WAMP
$pass   = '';            // mot de passe par défaut de WAMP (vide)
$charset = 'utf8mb4';

// Le DSN (Data Source Name) décrit comment se connecter
$dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";

// Options recommandées pour PDO
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // affiche les erreurs SQL clairement
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,        // les résultats seront des tableaux associatifs
    PDO::ATTR_EMULATE_PREPARES   => false,                   // vraies requêtes préparées (plus sûr)
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    // Si la connexion échoue, on arrête tout avec un message clair
    die('Erreur de connexion à la base de données : ' . $e->getMessage());
}

// Fonctions réutilisables (ex: afficher la vraie photo d'un produit)
require __DIR__ . '/../includes/fonctions.php';
