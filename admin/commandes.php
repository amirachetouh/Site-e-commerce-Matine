<?php
/**
 * admin/commandes.php — liste des commandes (lecture seule)
 * -----------------------------------------------------------
 */

require '../config/database.php';
require 'includes/verif-connexion.php';

$statutsAutorises = ['En attente', 'En préparation', 'Expédiée', 'Livrée', 'Annulée'];

$commandes = $pdo->query(
    'SELECT co.*, cl.nom AS client_nom, cl.email AS client_email
     FROM commandes co
     JOIN clients cl ON co.client_id = cl.id
     ORDER BY co.created_at DESC'
)->fetchAll();

$pageTitle = 'Commandes — Admin Matine';
include 'includes/admin-header.php';
?>

      <h1>Commandes</h1>

      <table class="admin-table">
        <thead>
          <tr>
            <th>#</th>
            <th>Client</th>
            <th>Date</th>
            <th>Total</th>
            <th>Livraison</th>
            <th>Statut</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($commandes)): ?>
            <tr><td colspan="6">Aucune commande pour le moment.</td></tr>
          <?php endif; ?>

          <?php foreach ($commandes as $commande): ?>
            <tr>
              <td>#<?= (int)$commande['id'] ?></td>
              <td>
                <?= htmlspecialchars($commande['client_nom']) ?><br>
                <small><?= htmlspecialchars($commande['client_email']) ?></small>
              </td>
              <td><?= date('d/m/Y H:i', strtotime($commande['created_at'])) ?></td>
              <td><?= number_format((float)$commande['total'], 0, ',', ' ') ?> DA</td>
              <td><?= htmlspecialchars($commande['mode_livraison']) ?></td>
              <td>
                <form method="post" action="commande-statut.php" class="status-form">
                  <?= champCSRF() ?>
                  <input type="hidden" name="commande_id" value="<?= (int)$commande['id'] ?>">
                  <select name="statut" onchange="this.form.submit()" class="admin-status-select admin-status-<?= statutClasse($commande['statut']) ?>">
                    <?php foreach ($statutsAutorises as $statutOption): ?>
                      <option value="<?= htmlspecialchars($statutOption) ?>" <?= $commande['statut'] === $statutOption ? 'selected' : '' ?>>
                        <?= htmlspecialchars($statutOption) ?>
                      </option>
                    <?php endforeach; ?>
                  </select>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>

<?php include 'includes/admin-footer.php'; ?>
