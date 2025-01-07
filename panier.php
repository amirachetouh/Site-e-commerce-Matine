<?php
/**
 * panier.php — affiche le contenu du panier
 * -----------------------------------------------------------
 */

require 'config/database.php';

$panier = $_SESSION['panier'] ?? [];
$lignes = [];
$total = 0;

if (!empty($panier)) {
    // On récupère en une seule requête tous les produits présents dans le panier
    $ids = array_keys($panier);
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $pdo->prepare("SELECT * FROM produits WHERE id IN ($placeholders)");
    $stmt->execute($ids);
    $produitsPanier = $stmt->fetchAll();

    foreach ($produitsPanier as $produit) {
        $quantite  = $panier[$produit['id']];
        $sousTotal = $produit['prix'] * $quantite;
        $total    += $sousTotal;

        $lignes[] = [
            'produit'    => $produit,
            'quantite'   => $quantite,
            'sous_total' => $sousTotal,
        ];
    }
}

$pageTitle = 'Mon panier — Matine';
include 'includes/header.php';
?>

    <section class="cart-page">
      <h1>Mon panier</h1>

      <?php if (empty($lignes)): ?>
        <p class="cart-empty">Votre panier est vide pour le moment. <a href="index.php">Découvrir nos produits →</a></p>
      <?php else: ?>

        <div class="cart-table">
          <?php foreach ($lignes as $ligne): $p = $ligne['produit']; ?>
            <form method="post" action="modifier-panier.php" class="cart-row">
              <?= champCSRF() ?>
              <input type="hidden" name="produit_id" value="<?= (int)$p['id'] ?>">

              <div class="cart-row-media">
                <?php $imageProduit = cheminImageProduit($p); ?>
                <?php if ($imageProduit): ?>
                  <img src="<?= htmlspecialchars($imageProduit) ?>" alt="<?= htmlspecialchars($p['nom']) ?>" class="cart-row-photo">
                <?php else: ?>
                  <svg width="54" height="78" viewBox="0 0 90 130">
                    <rect x="30" y="16" width="30" height="12" rx="3" fill="#1F3A2E"/>
                    <rect x="36" y="6" width="18" height="10" rx="3" fill="#142A20"/>
                    <rect x="20" y="28" width="50" height="96" rx="14" fill="#FDF9F2" stroke="#1F3A2E" stroke-width="2"/>
                    <rect x="28" y="60" width="34" height="26" rx="3" fill="#E8C9BE"/>
                  </svg>
                <?php endif; ?>
              </div>

              <div class="cart-row-info">
                <h3><a href="produit.php?id=<?= (int)$p['id'] ?>"><?= htmlspecialchars($p['nom']) ?></a></h3>
                <span class="cart-row-price"><?= number_format((float)$p['prix'], 0, ',', ' ') ?> DA / unité</span>
              </div>

              <div class="cart-row-qty">
                <input type="number" name="quantite" value="<?= (int)$ligne['quantite'] ?>" min="1" max="99">
                <button type="submit" name="action" value="update" class="btn btn-ghost btn-sm">Mettre à jour</button>
              </div>

              <div class="cart-row-subtotal">
                <?= number_format((float)$ligne['sous_total'], 0, ',', ' ') ?> DA
              </div>

              <button type="submit" name="action" value="remove" class="cart-row-remove" aria-label="Retirer <?= htmlspecialchars($p['nom']) ?> du panier">✕</button>
            </form>
          <?php endforeach; ?>
        </div>

        <div class="cart-summary">
          <div class="cart-total">
            <span>Total</span>
            <strong><?= number_format((float)$total, 0, ',', ' ') ?> DA</strong>
          </div>
          <div class="cart-actions">
            <form method="post" action="vider-panier.php">
              <?= champCSRF() ?>
              <button type="submit" class="btn btn-ghost">Vider le panier</button>
            </form>
            <a href="commande.php" class="btn btn-primary">Passer la commande</a>
          </div>
        </div>

      <?php endif; ?>
    </section>

<?php include 'includes/footer.php'; ?>
