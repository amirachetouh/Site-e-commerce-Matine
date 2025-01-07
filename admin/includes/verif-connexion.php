<?php
/**
 * admin/includes/verif-connexion.php
 * -----------------------------------------------------------
 * À inclure en haut de CHAQUE page admin protégée, juste après
 * require '../config/database.php'. Renvoie vers connexion.php
 * si personne n'est connecté en tant qu'admin.
 * -----------------------------------------------------------
 */

if (!isset($_SESSION['admin_id'])) {
    header('Location: connexion.php');
    exit;
}
