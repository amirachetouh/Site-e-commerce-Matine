<?php
/**
 * admin/deconnexion.php
 * -----------------------------------------------------------
 */

require '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifierTokenCSRF()) {
    unset($_SESSION['admin_id']);
    unset($_SESSION['admin_nom']);
}

header('Location: connexion.php');
exit;
