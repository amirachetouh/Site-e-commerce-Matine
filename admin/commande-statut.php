<?php
/**
 * admin/commande-statut.php
 * -----------------------------------------------------------
 * Change le statut d'une commande. On vérifie que la valeur
 * envoyée fait bien partie des statuts autorisés — jamais
 * confiance aveugle en ce qui vient d'un formulaire.
 * -----------------------------------------------------------
 */

require '../config/database.php';
require 'includes/verif-connexion.php';

$statutsAutorises = ['En attente', 'En préparation', 'Expédiée', 'Livrée', 'Annulée'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifierTokenCSRF()) {
        die('Requête invalide, merci de recharger la page et réessayer.');
    }

    $commandeId = (int)($_POST['commande_id'] ?? 0);
    $statut     = $_POST['statut'] ?? '';

    if ($commandeId > 0 && in_array($statut, $statutsAutorises, true)) {
        $stmt = $pdo->prepare('UPDATE commandes SET statut = ? WHERE id = ?');
        $stmt->execute([$statut, $commandeId]);
    }
}

header('Location: commandes.php');
exit;
