<?php
/**
 * avis-ajouter.php
 * -----------------------------------------------------------
 * Enregistre l'avis d'un client sur un produit.
 * Grâce à la contrainte UNIQUE (produit_id, client_id) en base,
 * "ON DUPLICATE KEY UPDATE" modifie l'avis existant au lieu
 * d'en créer un deuxième si le client a déjà noté ce produit.
 * -----------------------------------------------------------
 */

require 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_SESSION['client_id'])) {
    header('Location: index.php');
    exit;
}

if (!verifierTokenCSRF()) {
    die('Requête invalide, merci de recharger la page et réessayer.');
}

$produitId   = isset($_POST['produit_id']) ? (int)$_POST['produit_id'] : 0;
$note        = isset($_POST['note']) ? (int)$_POST['note'] : 0;
$commentaire = trim($_POST['commentaire'] ?? '');

if ($produitId > 0 && $note >= 1 && $note <= 5) {
    $stmt = $pdo->prepare(
        'INSERT INTO avis (produit_id, client_id, note, commentaire)
         VALUES (?, ?, ?, ?)
         ON DUPLICATE KEY UPDATE note = VALUES(note), commentaire = VALUES(commentaire)'
    );
    $stmt->execute([$produitId, $_SESSION['client_id'], $note, $commentaire]);
}

header('Location: produit.php?id=' . $produitId . '#avis');
exit;
