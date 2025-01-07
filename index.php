<?php
/**
 * index.php — page d'accueil
 * -----------------------------------------------------------
 */

require 'config/database.php';

// On récupère les produits + le nom de leur catégorie (jointure)
// LIMIT 4 pour la section "Les essentiels" (les 4 premiers produits).
$stmt = $pdo->query(
    'SELECT p.id, p.nom, p.prix, p.badge, p.image, c.nom AS categorie_nom
     FROM produits p
     JOIN categories c ON p.categorie_id = c.id
     ORDER BY p.id ASC
     LIMIT 4'
);
$produits = $stmt->fetchAll();

// Deuxième sélection pour la section "Nos produits les mieux notés"
// (les 4 produits suivants, en attendant un vrai système de notation).
$stmtPopulaires = $pdo->query(
    'SELECT p.id, p.nom, p.prix, p.badge, p.image, c.nom AS categorie_nom
     FROM produits p
     JOIN categories c ON p.categorie_id = c.id
     ORDER BY p.id DESC
     LIMIT 4'
);
$produitsPopulaires = $stmtPopulaires->fetchAll();

// Un petit carrousel de produits phares pour chaque catégorie
// (même esprit que les sections "Mains / Visage / Corps" de nos références).
$categoriesCarrousel = [
    1 => 'Soin Visage',
    2 => 'Soin Corps',
    3 => 'Cheveux',
    4 => 'Maquillage',
    5 => 'Parfums',
];

$stmtCarrousel = $pdo->prepare(
    'SELECT p.id, p.nom, p.prix, p.badge, p.image
     FROM produits p
     WHERE p.categorie_id = ?
     ORDER BY p.id ASC
     LIMIT 6'
);

foreach ($categoriesCarrousel as $catId => $catNom) {
    $stmtCarrousel->execute([$catId]);
    $categoriesCarrousel[$catId] = [
        'nom'      => $catNom,
        'produits' => $stmtCarrousel->fetchAll(),
    ];
}

$pageTitle = 'Matine — Cosmétique végétale';
include 'includes/header.php';
?>

    <!-- Hero -->
    <section class="hero">
      <div class="hero-media">
        <video class="hero-video" autoplay muted loop playsinline poster="assets/hero-poster.jpg">
          <source src="assets/hero-video.mp4?v=<?= filemtime(__DIR__ . '/assets/hero-video.mp4') ?>" type="video/mp4">
        </video>
        <button class="hero-video-toggle" id="heroVideoToggle" aria-label="Mettre la vidéo en pause">
          <svg id="heroVideoIcon" viewBox="0 0 24 24" width="16" height="16" fill="currentColor">
            <rect x="6" y="5" width="4" height="14" rx="1"/>
            <rect x="14" y="5" width="4" height="14" rx="1"/>
          </svg>
        </button>
      </div>
      <div class="hero-content">
        <div class="hero-rating" aria-hidden="true">
          ★★★★★ <span>+de 2 000 clientes conquises</span>
        </div>
        <h1>La beauté,<br><em>cultivée</em> avec soin.</h1>
        <p>Des formules végétales concentrées, pensées et fabriquées pour révéler l'éclat naturel de votre peau — sans compromis sur les ingrédients.</p>
        <ul class="hero-points">
          <li>98% d'ingrédients d'origine naturelle</li>
          <li>Formulé et fabriqué en Algérie</li>
          <li>Flacons rechargeables &amp; recyclables</li>
        </ul>
        <div class="hero-cta">
          <a href="#bestsellers" class="btn btn-primary">Découvrir la collection</a>
        </div>
      </div>
    </section>

    <a href="#avis" class="side-tab">Avis</a>

    <!-- Nouveautés (grille) -->
    <section class="bestsellers" id="bestsellers">
      <div class="section-head">
        <h2>Les essentiels</h2>
      </div>
      <div class="product-grid" id="productGrid">
        <?php if (empty($produits)): ?>
          <p>Aucun produit disponible pour le moment.</p>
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
    </section>

    <!-- Avis clients (bandeau plein écran) -->
    <section class="reviews-banner" id="avis">
      <div class="reviews-banner-head">
        <h2>Nos clientes en parlent mieux que nous.</h2>
        <div class="reviews-score">4,8/5 sur +de 500 avis <span class="stars-inline">★★★★★</span></div>
      </div>
      <div class="reviews-carousel">
        <button class="reviews-nav prev" aria-label="Avis précédent">‹</button>
        <div class="reviews-track">
          <article class="review-card-banner">
            <div class="stars">★★★★★</div>
            <p>« Ma peau n'a jamais été aussi lumineuse depuis que j'utilise le sérum vitamine C. »</p>
            <span class="author">Amina R. · vérifiée</span>
          </article>
          <article class="review-card-banner">
            <div class="stars">★★★★★</div>
            <p>« J'apprécie la transparence sur les ingrédients, ça change tout. »</p>
            <span class="author">Lina B. · vérifiée</span>
          </article>
          <article class="review-card-banner">
            <div class="stars">★★★★☆</div>
            <p>« Livraison rapide, emballage soigné, je recommande. »</p>
            <span class="author">Nadia K. · vérifiée</span>
          </article>
        </div>
        <button class="reviews-nav next" aria-label="Avis suivant">›</button>
      </div>
    </section>

    <!-- Bannière mission -->
    <section class="mission-banner">
      <div class="mission-visual">
        <video
            class="mission-video"
            autoplay
            muted
            loop
            playsinline
            preload="metadata"
        >
            <source src="assets/mission-video.mp4?v=<?= filemtime(__DIR__ . '/assets/mission-video.mp4') ?>" type="video/mp4">
        </video>
      </div>

      <div class="mission-text">
        <p>Des formules efficaces.<br>Des parfums délicats.</p>
        <p>Une mission simple :<br>prendre soin de vous, naturellement.</p>
      </div>
    </section>

    <!-- Catégories (tuiles) -->
    <section class="categories" id="categories">
  <h2>Explorer par rituel</h2>

  <div class="category-grid">

    <a href="categorie.php?id=1" class="category-card">
      <div class="category-image">
        <img src="images/soin visage.jpg" alt="Soin Visage">
      </div>
      <span>Soin Visage</span>
    </a>

    <a href="categorie.php?id=2" class="category-card">
      <div class="category-image">
        <img src="images/soin corps.jpg" alt="Soin Corps">
      </div>
      <span>Soin Corps</span>
    </a>

    <a href="categorie.php?id=3" class="category-card">
      <div class="category-image">
        <img src="images/soin cheveux.jpg" alt="Cheveux">
      </div>
      <span>Cheveux</span>
    </a>

    <a href="categorie.php?id=4" class="category-card">
      <div class="category-image">
        <img src="images/makeup.jpg" alt="Maquillage">
      </div>
      <span>Maquillage</span>
    </a>

    <a href="categorie.php?id=5" class="category-card">
      <div class="category-image">
        <img src="images/parfums.jpg" alt="Parfums">
      </div>
      <span>Parfums</span>
    </a>

  </div>
    </section>
    <!-- 👆 Fonds en dégradé en attendant de vraies photos produits en situation -->

    <!-- Produits les mieux notés -->
    <section class="bestsellers">
      <div class="section-head">
        <h2>Nos produits les mieux notés</h2>
        <a href="#" class="link-more">Voir toute la collection →</a>
      </div>
      <div class="product-grid">
        <?php if (empty($produitsPopulaires)): ?>
          <p>Aucun produit disponible pour le moment.</p>
        <?php else: ?>
          <?php foreach ($produitsPopulaires as $produit): ?>
            <article class="product-card">
              <a href="produit.php?id=<?= (int)$produit['id'] ?>" class="product-media">
                <?php if (!empty($produit['badge'])): ?>
                  <span class="product-badge"><?= htmlspecialchars($produit['badge']) ?></span>
                <?php endif; ?>
                <?php $imagePop = cheminImageProduit($produit); ?>
                <?php if ($imagePop): ?>
                  <img src="<?= htmlspecialchars($imagePop) ?>" alt="<?= htmlspecialchars($produit['nom']) ?>" class="product-photo">
                <?php else: ?>
                  <svg width="90" height="130" viewBox="0 0 90 130">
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
    </section>

    <!-- Préparé avec soin -->
    <section class="prepared-row">
      <div class="prepared-visual"> <img src="assets/prepared.jpg" alt="Préparation et emballage des commandes Matine" class="prepared-image" > </div>
      <div class="prepared-text">
        <h2>Préparé avec soin.<br>Expédié depuis l'Algérie 🇩🇿</h2>
        <p>Chaque commande est assemblée à la main pour garantir la meilleure expérience possible, du flacon à l'emballage.</p>
      </div>
    </section>

    <!-- Chiffres clés -->
    <section class="family-stats">
      <h2>Matine. Une (petite) famille qui grandit.</h2>
      <p class="subtitle">En toute humilité.</p>
      <div class="family-stats-grid">
        <div class="family-stat-card">
          <span class="icon" aria-hidden="true">🌱</span>
          <span class="value">98%</span>
          <span class="label">d'ingrédients d'origine naturelle</span>
        </div>
        <div class="family-stat-card ">
          <span class="icon" aria-hidden="true">🇩🇿</span>
          <span class="value">100%</span>
          <span class="label">formulé &amp; fabriqué en Algérie</span>
        </div>
        <div class="family-stat-card">
          <span class="icon" aria-hidden="true">🐰</span>
          <span class="value">0</span>
          <span class="label">test sur les animaux</span>
        </div>
      </div>
    </section>
    <!-- 👆 Chiffres à ajuster : remplace par tes vraies statistiques -->
    <!-- Réassurance -->
    <section class="reassurance-bar">
      <div class="reassurance-item">
        <span class="reassurance-icon" aria-hidden="true">🎁</span>
        <div>
          <strong>Livraison offerte</strong>
          <p>Dès 6 000 DA d'achat, partout en Algérie</p>
        </div>
      </div>
      <div class="reassurance-item">
        <span class="reassurance-icon" aria-hidden="true">🔒</span>
        <div>
          <strong>Paiement sécurisé</strong>
          <p>Paiement à la livraison ou en ligne</p>
        </div>
      </div>
      <div class="reassurance-item">
        <span class="reassurance-icon" aria-hidden="true">🌿</span>
        <div>
          <strong>Une beauté honnête</strong>
          <p>Formulée et fabriquée avec soin en Algérie</p>
        </div>
      </div>
      <div class="reassurance-item">
        <span class="reassurance-icon" aria-hidden="true">💬</span>
        <div>
          <strong>Une question ?</strong>
          <p>Notre équipe te répond rapidement</p>
        </div>
      </div>
    </section>

    <!-- Newsletter -->
    <section class="newsletter">
      <div class="newsletter-inner">
        <h2>-10% sur votre première commande</h2>
        <p>Inscrivez-vous à notre newsletter pour recevoir nos nouveautés, conseils beauté et offres exclusives.</p>
        <form class="newsletter-form" method="post" action="newsletter.php">
          <?= champCSRF() ?>
          <input type="email" name="email" placeholder="Votre adresse e-mail" required aria-label="Adresse e-mail">
          <button type="submit" class="btn btn-primary">S'inscrire</button>
        </form>
        <p class="form-note">
          <?php if (($_GET['newsletter'] ?? '') === 'succes'): ?>
            ✅ Merci ! Vérifie ta boîte mail (et tes spams) pour ton code de bienvenue.
          <?php elseif (($_GET['newsletter'] ?? '') === 'deja_inscrit'): ?>
            Cette adresse est déjà inscrite à la newsletter.
          <?php elseif (($_GET['newsletter'] ?? '') === 'erreur'): ?>
            Adresse e-mail invalide, merci de réessayer.
          <?php endif; ?>
        </p>
      </div>
    </section>

<?php include 'includes/footer.php'; ?>
