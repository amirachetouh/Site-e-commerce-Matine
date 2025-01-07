<?php
/**
 * categorie.php — liste des produits d'une catégorie
 * -----------------------------------------------------------
 * Utilisation : categorie.php?id=1
 * Le numéro correspond à l'id de la table "categories".
 * -----------------------------------------------------------
 */

require 'config/database.php';

// On récupère l'id envoyé dans l'URL (?id=1). On force en entier (int)
// par sécurité : ça empêche d'injecter autre chose qu'un nombre.
$categorieId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// 1) On cherche la catégorie elle-même (pour son nom et sa description)
$stmtCat = $pdo->prepare('SELECT * FROM categories WHERE id = ?');
$stmtCat->execute([$categorieId]);
$categorie = $stmtCat->fetch();

// Si aucune catégorie ne correspond à cet id, on arrête proprement
if (!$categorie) {
    $pageTitle = 'Catégorie introuvable — Matine';
    include 'includes/header.php';
    echo '<section class="category-page"><p>Cette catégorie n\'existe pas. <a href="index.php">Retour à l\'accueil</a></p></section>';
    include 'includes/footer.php';
    exit;
}

// 2) On récupère les produits de cette catégorie, avec filtres optionnels
//    (prix min/max) et un tri choisi par l'utilisateur.
$prixMin = (isset($_GET['prix_min']) && $_GET['prix_min'] !== '') ? (float)$_GET['prix_min'] : null;
$prixMax = (isset($_GET['prix_max']) && $_GET['prix_max'] !== '') ? (float)$_GET['prix_max'] : null;
$tri = $_GET['tri'] ?? 'nom_asc';

// Sécurité : on ne construit JAMAIS le "ORDER BY" à partir du texte
// envoyé par l'utilisateur directement. On passe par cette liste
// blanche de valeurs autorisées, sinon on retombe sur un tri par défaut.
$triAutorises = [
    'nom_asc'   => 'nom ASC',
    'prix_asc'  => 'prix ASC',
    'prix_desc' => 'prix DESC',
];
$ordreSql = $triAutorises[$tri] ?? 'nom ASC';

$sql = 'SELECT * FROM produits WHERE categorie_id = ?';
$params = [$categorieId];

if ($prixMin !== null) {
    $sql .= ' AND prix >= ?';
    $params[] = $prixMin;
}
if ($prixMax !== null) {
    $sql .= ' AND prix <= ?';
    $params[] = $prixMax;
}

$sql .= " ORDER BY $ordreSql";

$stmtProduits = $pdo->prepare($sql);
$stmtProduits->execute($params);
$produits = $stmtProduits->fetchAll();

$pageTitle = $categorie['nom'] . ' — Matine';
include 'includes/header.php';
?>

    <section class="category-page">
      <div class="category-page-head">
        <span class="eyebrow">Collection</span>
        <h1><?= htmlspecialchars($categorie['nom']) ?></h1>
        <?php if (!empty($categorie['description'])): ?>
          <p><?= htmlspecialchars($categorie['description']) ?></p>
        <?php endif; ?>
      </div>

      <form method="get" action="categorie.php" class="filter-bar">
        <input type="hidden" name="id" value="<?= (int)$categorieId ?>">
        <div class="filter-group">
          <label for="prix_min">Prix min</label>
          <input type="number" id="prix_min" name="prix_min" min="0" step="100" placeholder="0" value="<?= $prixMin !== null ? htmlspecialchars((string)$prixMin) : '' ?>">
        </div>
        <div class="filter-group">
          <label for="prix_max">Prix max</label>
          <input type="number" id="prix_max" name="prix_max" min="0" step="100" placeholder="5000" value="<?= $prixMax !== null ? htmlspecialchars((string)$prixMax) : '' ?>">
        </div>
        <div class="filter-group">
          <label for="tri">Trier par</label>
          <select id="tri" name="tri">
            <option value="nom_asc" <?= $tri === 'nom_asc' ? 'selected' : '' ?>>Nom (A-Z)</option>
            <option value="prix_asc" <?= $tri === 'prix_asc' ? 'selected' : '' ?>>Prix croissant</option>
            <option value="prix_desc" <?= $tri === 'prix_desc' ? 'selected' : '' ?>>Prix décroissant</option>
          </select>
        </div>
        <button type="submit" class="btn btn-ghost btn-sm">Filtrer</button>
      </form>

      <div class="product-grid">
        <?php if (empty($produits)): ?>
          <p>Aucun produit dans cette catégorie pour le moment.</p>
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
                <span class="product-cat"><?= htmlspecialchars($categorie['nom']) ?></span>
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
    </section>

<?php include 'includes/footer.php'; ?>
