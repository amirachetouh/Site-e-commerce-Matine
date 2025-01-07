<?php
/**
 * admin/produits.php — liste des produits
 * -----------------------------------------------------------
 */

require '../config/database.php';
require 'includes/verif-connexion.php';

$produits = $pdo->query(
    'SELECT p.*, c.nom AS categorie_nom
     FROM produits p
     JOIN categories c ON p.categorie_id = c.id
     ORDER BY p.id DESC'
)->fetchAll();

$pageTitle = 'Produits — Admin Matine';
include 'includes/admin-header.php';
?>

      <div class="admin-page-head">
        <h1>Produits</h1>
        <a href="produit-form.php" class="btn btn-primary">+ Ajouter un produit</a>
      </div>

      <?php if (isset($_GET['supprime'])): ?>
        <div class="admin-banner admin-banner-success">Produit supprimé avec succès.</div>
      <?php elseif (isset($_GET['erreur']) && $_GET['erreur'] === 'commande'): ?>
        <div class="admin-banner admin-banner-error">
          Impossible de supprimer ce produit : il fait partie d'une commande déjà passée.
          Tu peux modifier son stock à 0 à la place.
        </div>
      <?php endif; ?>

      <table class="admin-table">
        <thead>
          <tr>
            <th></th>
            <th>Nom</th>
            <th>Catégorie</th>
            <th>Prix</th>
            <th>Stock</th>
            <th>Badge</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($produits)): ?>
            <tr><td colspan="7">Aucun produit pour le moment.</td></tr>
          <?php endif; ?>

          <?php foreach ($produits as $produit): ?>
            <tr>
              <td>
                <?php $imageProduit = cheminImageProduit($produit, '../'); ?>
                <?php if ($imageProduit): ?>
                  <img src="<?= htmlspecialchars($imageProduit) ?>" alt="" class="admin-thumb">
                <?php else: ?>
                  <div class="admin-thumb admin-thumb-empty"></div>
                <?php endif; ?>
              </td>
              <td><?= htmlspecialchars($produit['nom']) ?></td>
              <td><?= htmlspecialchars($produit['categorie_nom']) ?></td>
              <td><?= number_format((float)$produit['prix'], 0, ',', ' ') ?> DA</td>
              <td><?= (int)$produit['stock'] ?></td>
              <td><?= $produit['badge'] ? htmlspecialchars($produit['badge']) : '—' ?></td>
              <td class="admin-table-actions">
                <a href="produit-form.php?id=<?= (int)$produit['id'] ?>">Modifier</a>
                <form method="post" action="produit-supprimer.php" onsubmit="return confirm('Supprimer ce produit ?');">
                  <?= champCSRF() ?>
                  <input type="hidden" name="id" value="<?= (int)$produit['id'] ?>">
                  <button type="submit">Supprimer</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>

<?php include 'includes/admin-footer.php'; ?>
