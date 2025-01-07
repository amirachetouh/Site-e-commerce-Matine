// ===========================================================
// SÈVE — interactions front-end (démo statique, sans back-end)
// ===========================================================

document.addEventListener("DOMContentLoaded", () => {
  initMobileMenu();
  initHeroVideoToggle();
});

/* ---------- Vidéo du hero : bouton play/pause ---------- */
function initHeroVideoToggle() {
  const video = document.querySelector(".hero-video");
  const toggle = document.getElementById("heroVideoToggle");
  const icon = document.getElementById("heroVideoIcon");
  if (!video || !toggle) return;

  const iconPause = `<rect x="6" y="5" width="4" height="14" rx="1"/><rect x="14" y="5" width="4" height="14" rx="1"/>`;
  const iconPlay = `<path d="M8 5v14l11-7L8 5Z"/>`;

  toggle.addEventListener("click", () => {
    if (video.paused) {
      video.play();
      icon.innerHTML = iconPause;
      toggle.setAttribute("aria-label", "Mettre la vidéo en pause");
    } else {
      video.pause();
      icon.innerHTML = iconPlay;
      toggle.setAttribute("aria-label", "Lancer la vidéo");
    }
  });

  // Respecte les personnes qui préfèrent réduire les animations
  if (window.matchMedia("(prefers-reduced-motion: reduce)").matches) {
    video.pause();
    icon.innerHTML = iconPlay;
    toggle.setAttribute("aria-label", "Lancer la vidéo");
  }
}

/* ---------- Menu mobile ---------- */
function initMobileMenu() {
  const toggle = document.getElementById("menuToggle");
  const links = document.getElementById("navLinks");

  toggle.addEventListener("click", () => {
    const isOpen = links.classList.toggle("open");
    toggle.setAttribute("aria-expanded", isOpen);
    toggle.classList.toggle("active", isOpen);
  });

  // Ferme le menu quand on clique sur un lien (mobile)
  links.querySelectorAll("a").forEach((link) => {
    link.addEventListener("click", () => {
      links.classList.remove("open");
      toggle.setAttribute("aria-expanded", "false");
    });
  });
}

/* ---------- Panier -----------------------------------------
   Le panier est maintenant géré côté serveur (PHP + sessions) :
   voir ajouter-panier.php, modifier-panier.php, panier.php.
   Les boutons "+" sont de vrais formulaires qui rechargent la
   page — plus besoin de JavaScript ici. */

/* ---------- Newsletter ---------------------------------------
   Formulaire réel maintenant : il envoie directement en POST
   vers newsletter.php (voir index.php), qui enregistre l'e-mail
   en base et envoie le code de bienvenue. Plus besoin de JS ici. */
