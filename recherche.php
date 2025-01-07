<?php
/**
 * recherche.php — recherche de produits par mot-clé
 * -----------------------------------------------------------
 * Utilisation : recherche.php?q=vitamine
 * Cherche dans le nom ET la description du produit.
 * -----------------------------------------------------------
 */

require 'config/database.php';

$recherche = isset($_GET['q']) ? trim($_GET['q']) : '';
$produits = [];

if ($recherche !== '') {
    // LIKE avec des % de chaque côté = "contient ce mot", peu importe où
    $motRecherche = '%' . $recherche . '%';

    $stmt = $pdo->prepare(
        'SELECT p.*, c.nom AS categorie_nom
         FROM produits p
         JOIN categories c ON p.categorie_id = c.id
         WHERE p.nom LIKE ? OR p.description LIKE ?
         ORDER BY p.nom ASC'
    );
    $stmt->execute([$motRecherche, $motRecherche]);
    $produits = $stmt->fetchAll();
}

$pageTitle = 'Recherche — Matine';
include 'includes/header.php';
?>

    <section class="search-page">
      <div class="search-head">
        <span class="eyebrow">Recherche</span>
        <h1>Trouver un produit</h1>
        <form method="get" action="recherche.php" class="search-form-page">
          <input type="text" name="q" value="<?= htmlspecialchars($recherche) ?>" placeholder="Rechercher un soin, un ingrédient..." autofocus>
          <button type="submit" class="btn btn-primary">Rechercher</button>
        </form>
      </div>

      <?php if ($recherche !== ''): ?>
        <p class="search-results-count">
          <?= count($produits) ?> résultat<?= count($produits) > 1 ? 's' : '' ?> pour « <?= htmlspecialchars($recherche) ?> »
        </p>

        <div class="product-grid">
          <?php if (empty($produits)): ?>
            <p>Aucun produit ne correspond à ta recherche. Essaie un autre mot-clé.</p>
          <?php else: ?>
            <?php foreach ($produits as $produit): ?>
              <article class="product-card">
                <a href="produit.php?id=<?= (int)$produit['id'] ?>" class="product-media">
                  <?php if (!empty($produit['badge'])): ?>
                    <span class="product-badge"><?= htmlspecialchars($produit['badge']) ?></span>
                  <?php endif; ?>
                  <?php $imageProduit = cheminImageProduit($produit); ?>
                  <?php if ($imageProduit): ?>
                    <img src="<?= htmlspecialchars($imageProduit) ?>" alt="<?= htmlspecialchars($produit['nom']) ?>" class="product-photo">
                  <?php else: ?>
                    <svg width="90" height="130" viewBox="0 0 90 130">
                      <rect x="30" y="16" width="30" height="12" rx="3" fill="#1F3A2E"/>
                      <rect x="36" y="6" width="18" height="10" rx="3" fill="#142A20"/>
                      <rect x="20" y="28" width="50" height="96" rx="14" fill="#FDF9F2" stroke="#1F3A2E" stroke-width="2"/>
                      <rect x="28" y="60" width="34" height="26" rx="3" fill="#E8C9BE"/>
                    </svg>
                  <?php endif; ?>
                </a>
                <div class="product-info">
                  <span class="product-cat"><?= htmlspecialchars($produit['categorie_nom']) ?></span>
                  <h3 class="product-name">
                    <a href="produit.php?id=<?= (int)$produit['id'] ?>"><?= htmlspecialchars($produit['nom']) ?></a>
                  </h3>
                  <div class="product-bottom">
                    <span class="product-price"><?= number_format((float)$produit['prix'], 0, ',', ' ') ?> DA</span>
                    <form method="post" action="ajouter-panier.php" class="add-form">
                    <?= champCSRF() ?>
                      <input type="hidden" name="produit_id" value="<?= (int)$produit['id'] ?>">
                      <input type="hidden" name="redirect" value="<?= htmlspecialchars($_SERVER['REQUEST_URI']) ?>">
                      <button type="submit" class="add-btn" aria-label="Ajouter <?= htmlspecialchars($produit['nom']) ?> au panier">+</button>
                    </form>
                  </div>
                </div>
              </article>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      <?php endif; ?>
    </section>

<?php include 'includes/footer.php'; ?>
