<?php
/**
 * admin/index.php — tableau de bord
 * -----------------------------------------------------------
 */

require '../config/database.php';
require 'includes/verif-connexion.php';

$totalProduits    = $pdo->query('SELECT COUNT(*) FROM produits')->fetchColumn();
$totalCommandes   = $pdo->query('SELECT COUNT(*) FROM commandes')->fetchColumn();
$totalClients     = $pdo->query('SELECT COUNT(*) FROM clients')->fetchColumn();
$chiffreAffaires  = $pdo->query('SELECT COALESCE(SUM(total), 0) FROM commandes')->fetchColumn();

$pageTitle = 'Tableau de bord — Admin Matine';
include 'includes/admin-header.php';
?>

      <h1>Tableau de bord</h1>

      <div class="admin-stats">
        <div class="admin-stat-card">
          <span>Produits</span>
          <strong><?= (int)$totalProduits ?></strong>
        </div>
        <div class="admin-stat-card">
          <span>Commandes</span>
          <strong><?= (int)$totalCommandes ?></strong>
        </div>
        <div class="admin-stat-card">
          <span>Clients</span>
          <strong><?= (int)$totalClients ?></strong>
        </div>
        <div class="admin-stat-card">
          <span>Chiffre d'affaires</span>
          <strong><?= number_format((float)$chiffreAffaires, 0, ',', ' ') ?> DA</strong>
        </div>
      </div>

      <div class="admin-quick-links">
        <a href="produit-form.php" class="btn btn-primary">+ Ajouter un produit</a>
        <a href="produits.php" class="btn btn-ghost">Voir tous les produits</a>
      </div>

<?php include 'includes/admin-footer.php'; ?>
