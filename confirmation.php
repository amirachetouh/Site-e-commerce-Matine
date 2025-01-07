<?php
/**
 * confirmation.php — récapitulatif après commande
 * -----------------------------------------------------------
 * Utilisation : confirmation.php?id=12
 * On vérifie que la commande appartient bien au client connecté,
 * pour qu'on ne puisse pas voir la commande de quelqu'un d'autre
 * juste en changeant le numéro dans l'URL.
 * -----------------------------------------------------------
 */

require 'config/database.php';

if (!isset($_SESSION['client_id'])) {
    header('Location: connexion.php');
    exit;
}

$commandeId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $pdo->prepare('SELECT * FROM commandes WHERE id = ? AND client_id = ?');
$stmt->execute([$commandeId, $_SESSION['client_id']]);
$commande = $stmt->fetch();

if (!$commande) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM commande_lignes WHERE commande_id = ?');
$stmt->execute([$commandeId]);
$lignes = $stmt->fetchAll();

$pageTitle = 'Commande confirmée — Matine';
include 'includes/header.php';
?>

    <section class="confirmation-page">
      <div class="confirmation-icon">✓</div>
      <h1>Merci <?= htmlspecialchars($_SESSION['client_nom']) ?> !</h1>
      <p>Ta commande <strong>#<?= (int)$commande['id'] ?></strong> a bien été enregistrée. Tu recevras un e-mail de confirmation sous peu.</p>
      <p class="confirmation-status">
        Statut actuel :
        <span class="admin-badge admin-badge-<?= statutClasse($commande['statut']) ?>"><?= htmlspecialchars($commande['statut']) ?></span>
      </p>

      <div class="confirmation-details">
        <h2>Détails de la commande</h2>

        <?php foreach ($lignes as $ligne): ?>
          <div class="checkout-line">
            <span><?= htmlspecialchars($ligne['nom_produit']) ?> × <?= (int)$ligne['quantite'] ?></span>
            <span><?= number_format((float)($ligne['prix_unitaire'] * $ligne['quantite']), 0, ',', ' ') ?> DA</span>
          </div>
        <?php endforeach; ?>

        <?php if (!empty($commande['code_promo']) && (float)$commande['reduction'] > 0): ?>
          <div class="checkout-line checkout-line-discount">
            <span>Code promo (<?= htmlspecialchars($commande['code_promo']) ?>)</span>
            <span>-<?= number_format((float)$commande['reduction'], 0, ',', ' ') ?> DA</span>
          </div>
        <?php endif; ?>

        <div class="checkout-total">
          <span>Total</span>
          <strong><?= number_format((float)$commande['total'], 0, ',', ' ') ?> DA</strong>
        </div>

        <p class="confirmation-address">
          Livraison (<?= htmlspecialchars($commande['mode_livraison']) ?>) à :
          <?= htmlspecialchars($commande['adresse']) ?>, <?= htmlspecialchars($commande['ville']) ?>
        </p>
      </div>

      <a href="index.php" class="btn btn-primary">Retour à la boutique</a>
    </section>

<?php include 'includes/footer.php'; ?>
