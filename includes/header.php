<?php
/**
 * includes/header.php
 * -----------------------------------------------------------
 * En-tête commun à toutes les pages (doctype, head, nav, ouverture <main>).
 * Chaque page peut définir $pageTitle avant d'inclure ce fichier :
 *
 *      $pageTitle = "Ma page — SÈVE";
 *      include 'includes/header.php';
 *
 * Si $pageTitle n'est pas défini, un titre par défaut est utilisé.
 * -----------------------------------------------------------
 */

if (!isset($pageTitle)) {
    $pageTitle = 'Matine — Cosmétique végétale';
}

/**
 * Header flottant par-dessus le hero (vidéo visible derrière) :
 * dans index.php, AVANT d'inclure ce fichier, ajouter :
 *      $heroHeader = true;
 * Sur les autres pages, ne rien définir -> header normal (fond plein).
 */
$heroHeaderClass = !empty($heroHeader) ? ' header-over-hero' : '';

/**
 * Mini-catalogue "meilleures ventes" affiché dans le mega-menu quand on
 * survole une catégorie (comme sur mercihandy.com). C'est statique pour
 * l'instant — tu pourras remplacer chaque tableau 'produits' par une vraie
 * requête SQL du style :
 *   SELECT nom, prix FROM produits WHERE categorie_id = X ORDER BY ventes DESC LIMIT 3
 */
$megaMenus = [
    1 => [
        'label' => 'Soin Visage',
        'cat'   => 'cat-visage',
        'produits' => [
            ['nom' => 'Sérum Éclat Vitamine C', 'prix' => '2 400 DA'],
            ['nom' => 'Crème Hydratante Aloe', 'prix' => '1 900 DA'],
            ['nom' => 'Huile Démaquillante', 'prix' => '1 600 DA'],
        ],
    ],
    2 => [
        'label' => 'Soin Corps',
        'cat'   => 'cat-corps',
        'produits' => [
            ['nom' => 'Beurre Corporel Karité', 'prix' => '2 100 DA'],
            ['nom' => 'Gommage Sucre & Coco', 'prix' => '1 800 DA'],
            ['nom' => 'Huile Sèche Argan', 'prix' => '2 300 DA'],
        ],
    ],
    3 => [
        'label' => 'Cheveux',
        'cat'   => 'cat-cheveux',
        'produits' => [
            ['nom' => 'Shampoing Doux Avoine', 'prix' => '1 500 DA'],
            ['nom' => 'Masque Nourrissant', 'prix' => '1 950 DA'],
            ['nom' => 'Sérum Pointes', 'prix' => '1 700 DA'],
        ],
    ],
    4 => [
        'label' => 'Maquillage',
        'cat'   => 'cat-maquillage',
        'produits' => [
            ['nom' => 'Fond de Teint Léger', 'prix' => '2 800 DA'],
            ['nom' => 'Rouge à Lèvres Mat', 'prix' => '1 400 DA'],
            ['nom' => 'Mascara Volume', 'prix' => '1 600 DA'],
        ],
    ],
    5 => [
        'label' => 'Parfums',
        'cat'   => 'cat-parfum',
        'produits' => [
            ['nom' => 'Eau de Parfum Fleur de Matine', 'prix' => '3 500 DA'],
            ['nom' => 'Brume Corps Agrumes', 'prix' => '1 900 DA'],
            ['nom' => 'Coffret Découverte', 'prix' => '2 600 DA'],
        ],
    ],
];
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($pageTitle) ?></title>
  <meta name="description" content="Matine, cosmétique végétale : soins visage, corps, cheveux, maquillage et parfums formulés à partir d'extraits de plantes.">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,300;0,9..144,500;0,9..144,600;1,9..144,500&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

  <!-- Bandeau d'annonce -->
  <div class="announce-bar">
    <p>Livraison offerte dès 5 000 DA d'achat — Formules 100% véganes &amp; cruelty-free</p>
  </div>

  <!-- En-tête -->
  <header class="site-header<?= $heroHeaderClass ?>" id="site-header">

    <!-- Ligne du haut : recherche + langue | logo centré | compte + panier -->
    <div class="navbar-top">
      <div class="navbar-side navbar-side-left">
        <button class="menu-toggle" id="menuToggle" aria-label="Ouvrir le menu" aria-expanded="false">
          <span></span><span></span><span></span>
        </button>
        <a href="recherche.php" class="icon-btn" aria-label="Rechercher">
          <svg viewBox="0 0 24 24" width="20" height="20"><circle cx="10.5" cy="10.5" r="6.5" fill="none" stroke="currentColor" stroke-width="1.6"/><line x1="15.5" y1="15.5" x2="21" y2="21" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
        </a>
        <button type="button" class="icon-btn lang-btn" aria-label="Choisir la langue">
          <svg viewBox="0 0 24 24" width="20" height="20"><circle cx="12" cy="12" r="8.5" fill="none" stroke="currentColor" stroke-width="1.6"/><ellipse cx="12" cy="12" rx="3.6" ry="8.5" fill="none" stroke="currentColor" stroke-width="1.6"/><line x1="3.5" y1="12" x2="20.5" y2="12" stroke="currentColor" stroke-width="1.6"/></svg>
        </button>
      </div>

      <a href="index.php" class="logo">Matine</a>

      <div class="navbar-side navbar-side-right">
        <a href="mailto:contact@seve-cosmetique.com" class="icon-btn" aria-label="Nous contacter">
          <svg viewBox="0 0 24 24" width="20" height="20"><rect x="3.5" y="5.5" width="17" height="13" rx="1.6" fill="none" stroke="currentColor" stroke-width="1.6"/><path d="M4.5 6.5 12 12.5l7.5-6" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </a>
        <?php if (isset($_SESSION['client_id'])): ?>
          <a href="mon-compte.php" class="icon-btn" aria-label="Mon compte">
            <svg viewBox="0 0 24 24" width="20" height="20"><circle cx="12" cy="8.5" r="3.6" fill="none" stroke="currentColor" stroke-width="1.6"/><path d="M4.5 20c1.4-4 4.2-6 7.5-6s6.1 2 7.5 6" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
          </a>
        <?php else: ?>
          <a href="connexion.php" class="icon-btn" aria-label="Se connecter">
            <svg viewBox="0 0 24 24" width="20" height="20"><circle cx="12" cy="8.5" r="3.6" fill="none" stroke="currentColor" stroke-width="1.6"/><path d="M4.5 20c1.4-4 4.2-6 7.5-6s6.1 2 7.5 6" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
          </a>
        <?php endif; ?>
        <a href="panier.php" class="icon-btn cart-btn" id="cartBtn" aria-label="Panier">
          <svg viewBox="0 0 24 24" width="20" height="20"><path d="M6 8h12l-1 12H7L6 8Z" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/><path d="M9 8V6.5a3 3 0 0 1 6 0V8" fill="none" stroke="currentColor" stroke-width="1.6"/></svg>
          <span class="cart-count" id="cartCount"><?= isset($_SESSION['panier']) ? array_sum($_SESSION['panier']) : 0 ?></span>
        </a>
      </div>
    </div>

    <!-- Ligne du bas : catégories, chacune avec un mega-menu "meilleures ventes" au survol -->
    <nav class="navbar-bottom">
      <ul class="nav-links" id="navLinks">
        <?php foreach ($megaMenus as $catId => $menu): ?>
        <li class="nav-item">
          <a href="categorie.php?id=<?= $catId ?>"><?= htmlspecialchars($menu['label']) ?></a>

          <div class="mega-dropdown">
            <div class="mega-dropdown-inner">
              <span class="mega-dropdown-title">Meilleures ventes — <?= htmlspecialchars($menu['label']) ?></span>
              <div class="mega-dropdown-grid">
                <?php foreach ($menu['produits'] as $produitMegaMenu): ?>
                <a href="categorie.php?id=<?= $catId ?>" class="mega-product">
                  <span class="mega-product-icon <?= htmlspecialchars($menu['cat']) ?>"></span>
                  <span class="mega-product-text">
                    <span class="mega-product-name"><?= htmlspecialchars($produitMegaMenu['nom']) ?></span>
                    <span class="mega-product-price"><?= htmlspecialchars($produitMegaMenu['prix']) ?></span>
                  </span>
                </a>
                <?php endforeach; ?>
              </div>
              <a href="categorie.php?id=<?= $catId ?>" class="mega-dropdown-link">Voir tout « <?= htmlspecialchars($menu['label']) ?> » →</a>
            </div>
          </div>
        </li>
        <?php endforeach; ?>
      </ul>
    </nav>
  </header>

  <main>
