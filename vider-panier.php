<?php
/**
 * vider-panier.php
 * -----------------------------------------------------------
 * Remet le panier à zéro.
 * -----------------------------------------------------------
 */

require 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifierTokenCSRF()) {
    $_SESSION['panier'] = [];
}

header('Location: panier.php');
exit;
