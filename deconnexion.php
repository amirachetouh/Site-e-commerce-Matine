<?php
/**
 * deconnexion.php
 * -----------------------------------------------------------
 * On efface uniquement les infos du client connecté, sans
 * détruire toute la session : le panier doit être conservé.
 * -----------------------------------------------------------
 */

require 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifierTokenCSRF()) {
    unset($_SESSION['client_id']);
    unset($_SESSION['client_nom']);
}

header('Location: index.php');
exit;
