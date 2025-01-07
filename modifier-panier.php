<?php
/**
 * modifier-panier.php
 * -----------------------------------------------------------
 * Gère 2 actions envoyées depuis panier.php :
 *  - action=update -> change la quantité d'un produit
 *  - action=remove -> retire complètement le produit
 * -----------------------------------------------------------
 */

require 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifierTokenCSRF()) {
        die('Requête invalide, merci de recharger la page et réessayer.');
    }

    $produitId = isset($_POST['produit_id']) ? (int)$_POST['produit_id'] : 0;
    $action    = $_POST['action'] ?? '';

    if ($produitId > 0 && isset($_SESSION['panier'][$produitId])) {
        if ($action === 'remove') {
            unset($_SESSION['panier'][$produitId]);
        } elseif ($action === 'update') {
            $quantite = isset($_POST['quantite']) ? (int)$_POST['quantite'] : 1;

            if ($quantite <= 0) {
                unset($_SESSION['panier'][$produitId]);
            } else {
                $_SESSION['panier'][$produitId] = min($quantite, 99);
            }
        }
    }
}

header('Location: panier.php');
exit;
