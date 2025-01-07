<?php
/**
 * ajouter-panier.php
 * -----------------------------------------------------------
 * Reçoit un produit (en POST) et l'ajoute au panier stocké en
 * session, puis renvoie l'utilisateur d'où il vient.
 *
 * Le panier est simplement un tableau en session :
 *      $_SESSION['panier'] = [ produit_id => quantite, ... ]
 * -----------------------------------------------------------
 */

require 'config/database.php';

// On n'accepte que les envois en POST (pas une simple visite d'URL)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

if (!verifierTokenCSRF()) {
    die('Requête invalide, merci de recharger la page et réessayer.');
}

$produitId = isset($_POST['produit_id']) ? (int)$_POST['produit_id'] : 0;
$quantite  = isset($_POST['quantite']) ? max(1, (int)$_POST['quantite']) : 1;
$redirect  = $_POST['redirect'] ?? 'index.php';

// Sécurité : on ne redirige que vers une page du même site
// (on refuse toute URL externe du type https://autre-site.com)
if (strpos($redirect, '://') !== false || substr($redirect, 0, 2) === '//') {
    $redirect = 'index.php';
}

if ($produitId > 0) {
    // On vérifie que le produit existe vraiment avant de l'ajouter
    $stmt = $pdo->prepare('SELECT id FROM produits WHERE id = ?');
    $stmt->execute([$produitId]);

    if ($stmt->fetch()) {
        if (!isset($_SESSION['panier'])) {
            $_SESSION['panier'] = [];
        }

        if (isset($_SESSION['panier'][$produitId])) {
            $_SESSION['panier'][$produitId] += $quantite;
        } else {
            $_SESSION['panier'][$produitId] = $quantite;
        }
    }
}

header('Location: ' . $redirect);
exit;
