/**
 * animations.js — révélations au scroll pour SÈVE
 * -----------------------------------------------------------
 * N'ajoute AUCUN élément, ne dépend d'aucune classe posée dans le HTML :
 * il cible directement les blocs déjà présents (grilles de produits,
 * catégories, avis, engagement, newsletter, diviseurs "sève").
 *
 * Sécurité : la classe "reveal-ready" n'est posée sur <body> qu'une fois
 * ce script exécuté. Le CSS n'applique donc l'effet "invisible avant
 * révélation" que si ce script tourne réellement — si jamais il ne se
 * charge pas, tout reste visible normalement.
 */
(function () {
  document.body.classList.add('reveal-ready');

  var targets = document.querySelectorAll(
    '.category-grid, .product-grid, .testimonial-grid, .commitment, .newsletter, .sap-divider'
  );

  if (!('IntersectionObserver' in window) || targets.length === 0) {
    targets.forEach(function (el) { el.classList.add('in-view'); });
    return;
  }

  var observer = new IntersectionObserver(
    function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('in-view');
          observer.unobserve(entry.target);
        }
      });
    },
    { threshold: 0.15, rootMargin: '0px 0px -60px 0px' }
  );

  targets.forEach(function (el) { observer.observe(el); });
})();
