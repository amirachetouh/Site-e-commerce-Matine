<?php

require 'config/database.php';

$produitId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// On récupère le produit ET le nom/id de sa catégorie en une seule requête (JOIN)
$stmt = $pdo->prepare(
    'SELECT p.*, c.id AS categorie_id, c.nom AS categorie_nom
     FROM produits p
     JOIN categories c ON p.categorie_id = c.id
     WHERE p.id = ?'
);
$stmt->execute([$produitId]);
$produit = $stmt->fetch();


if (!$produit) {
    $pageTitle = 'Produit introuvable — Matine';
    include 'includes/header.php';
    echo '<section class="product-detail"><p>Ce produit n\'existe pas. <a href="index.php">Retour à l\'accueil</a></p></section>';
    include 'includes/footer.php';
    exit;
}

// Moyenne et nombre total d'avis pour ce produit
$stmtStatsAvis = $pdo->prepare('SELECT AVG(note) AS moyenne, COUNT(*) AS total FROM avis WHERE produit_id = ?');
$stmtStatsAvis->execute([$produitId]);
$statsAvis = $stmtStatsAvis->fetch();

// Liste de tous les avis, avec le nom du client qui l'a laissé
$stmtListeAvis = $pdo->prepare(
    'SELECT a.*, c.nom AS client_nom
     FROM avis a
     JOIN clients c ON a.client_id = c.id
     WHERE a.produit_id = ?
     ORDER BY a.created_at DESC'
);
$stmtListeAvis->execute([$produitId]);
$listeAvis = $stmtListeAvis->fetchAll();

// Si le client connecté a déjà laissé un avis, on le retrouve pour
// pré-remplir le formulaire (et lui permettre de le modifier)
$monAvis = null;
if (isset($_SESSION['client_id'])) {
    foreach ($listeAvis as $avis) {
        if ((int)$avis['client_id'] === (int)$_SESSION['client_id']) {
            $monAvis = $avis;
            break;
        }
    }
}

$pageTitle = $produit['nom'] . ' — Matine';
include 'includes/header.php';
?>

    <section class="product-detail">
      <div class="product-detail-media">
        <?php $imageProduit = cheminImageProduit($produit); ?>
        <?php if ($imageProduit): ?>
          <img src="<?= htmlspecialchars($imageProduit) ?>" alt="<?= htmlspecialchars($produit['nom']) ?>" class="product-detail-photo">
        <?php else: ?>
          <div class="blob blob-2" aria-hidden="true"></div>
          <svg class="hero-bottle" viewBox="0 0 220 320" width="220" height="320" aria-hidden="true">
            <rect x="70" y="40" width="80" height="26" rx="6" fill="#1F3A2E"/>
            <rect x="85" y="18" width="50" height="26" rx="8" fill="#0F2A1F"/>
            <rect x="55" y="66" width="110" height="220" rx="26" fill="#FDF9F2" stroke="#1F3A2E" stroke-width="2"/>
            <rect x="70" y="140" width="80" height="60" rx="4" fill="#E8C9BE"/>
            <text x="110" y="175" text-anchor="middle" font-family="Manrope, sans-serif" font-size="11" letter-spacing="2" fill="#1F3A2E">Matine</text>
          </svg>
        <?php endif; ?>
      </div>

      <div class="product-detail-info">
        <a href="categorie.php?id=<?= (int)$produit['categorie_id'] ?>" class="product-cat product-cat-link">
          <?= htmlspecialchars($produit['categorie_nom']) ?>
        </a>

        <?php if (!empty($produit['badge'])): ?>
          <span class="product-badge product-badge-static"><?= htmlspecialchars($produit['badge']) ?></span>
        <?php endif; ?>

        <h1><?= htmlspecialchars($produit['nom']) ?></h1>
        <p class="product-detail-price"><?= number_format((float)$produit['prix'], 0, ',', ' ') ?> DA</p>

        <?php if (!empty($produit['description'])): ?>
          <p class="product-detail-desc"><?= nl2br(htmlspecialchars($produit['description'])) ?></p>
        <?php endif; ?>

        <p class="product-stock">
          <?php if ((int)$produit['stock'] > 0): ?>
            <span class="stock-ok">●</span> En stock — <?= (int)$produit['stock'] ?> disponibles
          <?php else: ?>
            <span class="stock-out">●</span> Rupture de stock
          <?php endif; ?>
        </p>

        <form method="post" action="ajouter-panier.php" class="add-form-detail">
          <?= champCSRF() ?>
          <input type="hidden" name="produit_id" value="<?= (int)$produit['id'] ?>">
          <input type="hidden" name="redirect" value="<?= htmlspecialchars($_SERVER['REQUEST_URI']) ?>">
          <label for="quantite" class="qty-label">Quantité</label>
          <input type="number" id="quantite" name="quantite" value="1" min="1" max="99">
          <button type="submit" class="btn btn-primary">Ajouter au panier</button>
        </form>

        <?php if (!empty($produit['ingredients'])): ?>
          <div class="product-ingredients">
            <h3>Ingrédients (INCI)</h3>
            <p><?= htmlspecialchars($produit['ingredients']) ?></p>
          </div>
        <?php endif; ?>
      </div>
    </section>

    <section class="product-reviews" id="avis">
      <h2>Avis clients (<?= (int)$statsAvis['total'] ?>)</h2>

      <?php if ((int)$statsAvis['total'] > 0): ?>
        <?php $moyenneArrondie = (int)round((float)$statsAvis['moyenne']); ?>
        <div class="reviews-summary">
          <span class="reviews-average"><?= number_format((float)$statsAvis['moyenne'], 1) ?></span>
          <span class="reviews-stars"><?= str_repeat('★', $moyenneArrondie) . str_repeat('☆', 5 - $moyenneArrondie) ?></span>
          <span class="reviews-count">sur <?= (int)$statsAvis['total'] ?> avis</span>
        </div>
      <?php endif; ?>

      <?php if (isset($_SESSION['client_id'])): ?>
        <form method="post" action="avis-ajouter.php" class="review-form">
          <?= champCSRF() ?>
          <input type="hidden" name="produit_id" value="<?= (int)$produit['id'] ?>">

          <span class="review-form-label">Ta note</span>
          <div class="star-rating">
            <?php for ($i = 5; $i >= 1; $i--): ?>
              <input type="radio" id="etoile<?= $i ?>" name="note" value="<?= $i ?>" <?= ($monAvis && (int)$monAvis['note'] === $i) ? 'checked' : '' ?> required>
              <label for="etoile<?= $i ?>" title="<?= $i ?> étoile<?= $i > 1 ? 's' : '' ?>">★</label>
            <?php endfor; ?>
          </div>

          <label for="commentaire">Ton commentaire (optionnel)</label>
          <textarea id="commentaire" name="commentaire" rows="3" placeholder="Qu'as-tu pensé de ce produit ?"><?= $monAvis ? htmlspecialchars($monAvis['commentaire']) : '' ?></textarea>

          <button type="submit" class="btn btn-primary btn-sm">
            <?= $monAvis ? 'Modifier mon avis' : 'Publier mon avis' ?>
          </button>
        </form>
      <?php else: ?>
        <p class="review-login-note">
          <a href="connexion.php?redirect=<?= urlencode('produit.php?id=' . $produit['id'] . '#avis') ?>">Connecte-toi</a>
          pour laisser un avis sur ce produit.
        </p>
      <?php endif; ?>

      <div class="reviews-list">
        <?php if (empty($listeAvis)): ?>
          <p class="reviews-empty">Sois le premier ou la première à donner ton avis sur ce produit !</p>
        <?php else: ?>
          <?php foreach ($listeAvis as $avis): ?>
            <div class="review-card">
              <div class="review-stars"><?= str_repeat('★', (int)$avis['note']) . str_repeat('☆', 5 - (int)$avis['note']) ?></div>
              <?php if (!empty($avis['commentaire'])): ?>
                <p><?= nl2br(htmlspecialchars($avis['commentaire'])) ?></p>
              <?php endif; ?>
              <span class="review-author"><?= htmlspecialchars($avis['client_nom']) ?> — <?= date('d/m/Y', strtotime($avis['created_at'])) ?></span>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </section>

<?php include 'includes/footer.php'; ?>
