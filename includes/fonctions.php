<?php
/**
 * includes/fonctions.php
 * -----------------------------------------------------------
 * Petites fonctions réutilisées sur plusieurs pages du site.
 * -----------------------------------------------------------
 */

/**
 * Retourne le chemin web vers la photo d'un produit, seulement
 * si un fichier a été uploadé ET qu'il existe encore sur le disque.
 * Sinon, retourne null (la page affichera alors le flacon SVG de secours).
 *
 * @param array  $produit Le produit (doit contenir la colonne 'image')
 * @param string $prefix  '' pour les pages à la racine, '../' pour admin/
 */
function cheminImageProduit(array $produit, string $prefix = ''): ?string
{
    if (empty($produit['image'])) {
        return null;
    }

    $cheminSurLeDisque = __DIR__ . '/../uploads/produits/' . $produit['image'];

    if (!file_exists($cheminSurLeDisque)) {
        return null;
    }

    return $prefix . 'uploads/produits/' . $produit['image'];
}

/**
 * Retourne un suffixe de classe CSS selon le statut d'une commande,
 * pour lui donner une couleur différente (attente, expédiée, livrée...).
 */
function statutClasse(string $statut): string
{
    $correspondance = [
        'En attente'      => 'attente',
        'En préparation'  => 'preparation',
        'Expédiée'        => 'expediee',
        'Livrée'          => 'livree',
        'Annulée'         => 'annulee',
    ];

    return $correspondance[$statut] ?? 'attente';
}

/**
 * ===== Protection CSRF =====
 * CSRF = Cross-Site Request Forgery : un site malveillant pourrait
 * pousser le navigateur d'un visiteur connecté à soumettre un
 * formulaire sur NOTRE site à son insu (ex: vider son panier,
 * changer son mot de passe...). Le jeton CSRF empêche ça : chaque
 * formulaire embarque un code secret que seul NOTRE site connaît,
 * généré côté serveur et vérifié à chaque soumission.
 */

/**
 * Génère (ou réutilise) le jeton CSRF de la session en cours.
 */
function genererTokenCSRF(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Retourne le champ <input> caché à insérer dans CHAQUE formulaire POST.
 * Utilisation : <?= champCSRF() ?> juste après la balise <form>.
 */
function champCSRF(): string
{
    return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars(genererTokenCSRF()) . '">';
}

/**
 * Vérifie que le jeton envoyé par le formulaire correspond à celui
 * de la session. hash_equals() compare les deux chaînes de façon
 * sécurisée (résistante aux attaques par mesure de temps).
 */
function verifierTokenCSRF(): bool
{
    $tokenEnvoye = $_POST['csrf_token'] ?? '';
    return !empty($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $tokenEnvoye);
}
