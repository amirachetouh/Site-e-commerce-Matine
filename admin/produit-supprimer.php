<?php
/**
 * admin/produit-supprimer.php
 * -----------------------------------------------------------
 * Si le produit fait partie d'une commande déjà passée, la
 * suppression est bloquée par la base (contrainte de clé
 * étrangère) — on l'attrape proprement au lieu de planter.
 * -----------------------------------------------------------
 */

require '../config/database.php';
require 'includes/verif-connexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifierTokenCSRF()) {
        die('Requête invalide, merci de recharger la page et réessayer.');
    }

    $id = (int)($_POST['id'] ?? 0);

    if ($id > 0) {
        try {
            $stmt = $pdo->prepare('DELETE FROM produits WHERE id = ?');
            $stmt->execute([$id]);
            header('Location: produits.php?supprime=1');
            exit;
        } catch (PDOException $e) {
            header('Location: produits.php?erreur=commande');
            exit;
        }
    }
}

header('Location: produits.php');
exit;
