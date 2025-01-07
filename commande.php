<?php
/**
 * commande.php — tunnel de commande
 * -----------------------------------------------------------
 * 1) Vérifie que le client est connecté et que le panier n'est pas vide
 * 2) Affiche un formulaire d'adresse + récapitulatif
 * 3) À la validation : enregistre la commande, ses lignes, met à jour
 *    le stock, vide le panier, puis redirige vers confirmation.php
 * -----------------------------------------------------------
 */

require 'config/database.php';
require 'includes/envoyer-email.php';

if (!isset($_SESSION['client_id'])) {
    header('Location: connexion.php?redirect=commande.php');
    exit;
}

$panier = $_SESSION['panier'] ?? [];
if (empty($panier)) {
    header('Location: panier.php');
    exit;
}

// Infos du client (pour pré-remplir le formulaire)
$stmt = $pdo->prepare('SELECT * FROM clients WHERE id = ?');
$stmt->execute([$_SESSION['client_id']]);
$client = $stmt->fetch();

// Produits du panier + calcul du total
$ids = array_keys($panier);
$placeholders = implode(',', array_fill(0, count($ids), '?'));
$stmt = $pdo->prepare("SELECT * FROM produits WHERE id IN ($placeholders)");
$stmt->execute($ids);
$produitsPanier = $stmt->fetchAll();

$lignes = [];
$sousTotal = 0;
foreach ($produitsPanier as $produit) {
    $quantite     = $panier[$produit['id']];
    $sousTotalLigne = $produit['prix'] * $quantite;
    $sousTotal   += $sousTotalLigne;
    $lignes[]     = ['produit' => $produit, 'quantite' => $quantite, 'sous_total' => $sousTotalLigne];
}

$erreurs = [];
$erreurPromo = '';
$adresse       = $client['adresse'] ?? '';
$ville         = $client['ville'] ?? '';
$telephone     = $client['telephone'] ?? '';
$modeLivraison = 'Standard';
$action        = $_POST['action'] ?? '';

// ----- Retirer le code promo appliqué -----
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'retirer_code' && verifierTokenCSRF()) {
    unset($_SESSION['code_promo']);
}

// ----- Appliquer un nouveau code promo -----
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'appliquer_code') {
    if (!verifierTokenCSRF()) {
        die('Requête invalide, merci de recharger la page et réessayer.');
    }

    $codeSaisi = strtoupper(trim($_POST['code_promo'] ?? ''));

    if ($codeSaisi === '') {
        $erreurPromo = 'Merci de saisir un code.';
    } else {
        $stmtPromo = $pdo->prepare(
            'SELECT * FROM codes_promo
             WHERE code = ? AND actif = 1 AND (date_expiration IS NULL OR date_expiration >= CURDATE())'
        );
        $stmtPromo->execute([$codeSaisi]);

        if ($stmtPromo->fetch()) {
            $_SESSION['code_promo'] = $codeSaisi;
        } else {
            $erreurPromo = 'Ce code promo est invalide ou expiré.';
        }
    }
}

// On revérifie systématiquement le code en session (au cas où il aurait
// expiré ou été désactivé entre-temps), et on calcule la réduction.
$reduction = 0;
$promoAppliquee = null;

if (!empty($_SESSION['code_promo'])) {
    $stmtPromo = $pdo->prepare(
        'SELECT * FROM codes_promo
         WHERE code = ? AND actif = 1 AND (date_expiration IS NULL OR date_expiration >= CURDATE())'
    );
    $stmtPromo->execute([$_SESSION['code_promo']]);
    $promoAppliquee = $stmtPromo->fetch();

    if ($promoAppliquee) {
        $reduction = round($sousTotal * $promoAppliquee['reduction_pourcentage'] / 100);
    } else {
        unset($_SESSION['code_promo']);
    }
}

$total = $sousTotal - $reduction;

// ----- Validation et enregistrement de la commande -----
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'confirmer') {
    if (!verifierTokenCSRF()) {
        die('Requête invalide, merci de recharger la page et réessayer.');
    }

    $adresse       = trim($_POST['adresse'] ?? '');
    $ville         = trim($_POST['ville'] ?? '');
    $telephone     = trim($_POST['telephone'] ?? '');
    $modeLivraison = $_POST['mode_livraison'] ?? 'Standard';

    if ($adresse === '')   $erreurs[] = "L'adresse est obligatoire.";
    if ($ville === '')     $erreurs[] = 'La ville est obligatoire.';
    if ($telephone === '') $erreurs[] = 'Le téléphone est obligatoire.';

    if (empty($erreurs)) {
        try {
            // Une transaction garantit que TOUT s'enregistre, ou RIEN.
            // Si une erreur survient au milieu, on annule tout (rollback)
            // plutôt que de laisser une commande à moitié enregistrée.
            $pdo->beginTransaction();

            $stmt = $pdo->prepare(
                'INSERT INTO commandes (client_id, adresse, ville, telephone, mode_livraison, total, code_promo, reduction)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
            );
            $stmt->execute([
                $_SESSION['client_id'], $adresse, $ville, $telephone, $modeLivraison, $total,
                $promoAppliquee['code'] ?? null, $reduction,
            ]);
            $commandeId = $pdo->lastInsertId();

            $stmtLigne = $pdo->prepare(
                'INSERT INTO commande_lignes (commande_id, produit_id, nom_produit, prix_unitaire, quantite)
                 VALUES (?, ?, ?, ?, ?)'
            );
            // GREATEST(stock - ?, 0) empêche le stock de devenir négatif
            $stmtStock = $pdo->prepare('UPDATE produits SET stock = GREATEST(stock - ?, 0) WHERE id = ?');

            foreach ($lignes as $ligne) {
                $p = $ligne['produit'];
                $stmtLigne->execute([$commandeId, $p['id'], $p['nom'], $p['prix'], $ligne['quantite']]);
                $stmtStock->execute([$ligne['quantite'], $p['id']]);
            }

            // On mémorise l'adresse sur le profil pour la prochaine commande
            $stmtClient = $pdo->prepare('UPDATE clients SET adresse = ?, ville = ?, telephone = ? WHERE id = ?');
            $stmtClient->execute([$adresse, $ville, $telephone, $_SESSION['client_id']]);

            $pdo->commit();

            $_SESSION['panier'] = [];
            unset($_SESSION['code_promo']);

            // On envoie l'e-mail de confirmation. Si ça échoue (mauvais
            // identifiants SMTP, pas de connexion...), la commande reste
            // quand même enregistrée — on ne bloque jamais le client pour ça.
            $contenuEmail  = '<h2>Merci pour ta commande, ' . htmlspecialchars($client['nom']) . ' !</h2>';
            $contenuEmail .= '<p>Ta commande <strong>#' . $commandeId . '</strong> a bien été enregistrée.</p><ul>';
            foreach ($lignes as $ligne) {
                $p = $ligne['produit'];
                $contenuEmail .= '<li>' . htmlspecialchars($p['nom']) . ' × ' . (int)$ligne['quantite']
                    . ' — ' . number_format((float)$ligne['sous_total'], 0, ',', ' ') . ' DA</li>';
            }
            $contenuEmail .= '</ul>';
            if ($reduction > 0) {
                $contenuEmail .= '<p>Sous-total : ' . number_format((float)$sousTotal, 0, ',', ' ') . ' DA</p>';
                $contenuEmail .= '<p>Code promo ' . htmlspecialchars($promoAppliquee['code']) . ' : -'
                    . number_format((float)$reduction, 0, ',', ' ') . ' DA</p>';
            }
            $contenuEmail .= '<p><strong>Total : ' . number_format((float)$total, 0, ',', ' ') . ' DA</strong></p>';
            $contenuEmail .= '<p>Livraison (' . htmlspecialchars($modeLivraison) . ') à : '
                . htmlspecialchars($adresse) . ', ' . htmlspecialchars($ville) . '</p>';

            envoyerEmail($client['email'], $client['nom'], 'Confirmation de ta commande #' . $commandeId, $contenuEmail);

            header('Location: confirmation.php?id=' . $commandeId);
            exit;
        } catch (Exception $e) {
            $pdo->rollBack();
            $erreurs[] = 'Une erreur est survenue, merci de réessayer.';
        }
    }
}

$pageTitle = 'Finaliser ma commande — Matine';
include 'includes/header.php';
?>

    <section class="checkout-page">
      <h1>Finaliser ma commande</h1>

      <div class="checkout-grid">
        <form method="post" class="checkout-form">
          <?= champCSRF() ?>
          <?php if (!empty($erreurs)): ?>
            <div class="form-errors">
              <ul>
                <?php foreach ($erreurs as $erreur): ?>
                  <li><?= htmlspecialchars($erreur) ?></li>
                <?php endforeach; ?>
              </ul>
            </div>
          <?php endif; ?>

          <h2>Adresse de livraison</h2>

          <label for="adresse">Adresse</label>
          <input type="text" id="adresse" name="adresse" value="<?= htmlspecialchars($adresse) ?>" required>

          <label for="ville">Ville</label>
          <input type="text" id="ville" name="ville" value="<?= htmlspecialchars($ville) ?>" required>

          <label for="telephone">Téléphone</label>
          <input type="tel" id="telephone" name="telephone" value="<?= htmlspecialchars($telephone) ?>" required>

          <h2>Mode de livraison</h2>
          <div class="delivery-options">
            <label class="delivery-option">
              <input type="radio" name="mode_livraison" value="Standard" <?= $modeLivraison === 'Standard' ? 'checked' : '' ?>>
              <span>Standard (3-5 jours) — Gratuit</span>
            </label>
            <label class="delivery-option">
              <input type="radio" name="mode_livraison" value="Express" <?= $modeLivraison === 'Express' ? 'checked' : '' ?>>
              <span>Express (24-48h) — 500 DA</span>
            </label>
          </div>

          <button type="submit" name="action" value="confirmer" class="btn btn-primary">Confirmer la commande</button>
        </form>

        <aside class="checkout-summary">
          <h2>Récapitulatif</h2>
          <?php foreach ($lignes as $ligne): $p = $ligne['produit']; ?>
            <div class="checkout-line">
              <span><?= htmlspecialchars($p['nom']) ?> × <?= (int)$ligne['quantite'] ?></span>
              <span><?= number_format((float)$ligne['sous_total'], 0, ',', ' ') ?> DA</span>
            </div>
          <?php endforeach; ?>

          <form method="post" class="promo-form">
            <?= champCSRF() ?>
            <?php if ($promoAppliquee): ?>
              <input type="hidden" name="action" value="retirer_code">
              <div class="promo-applied">
                <span>Code <strong><?= htmlspecialchars($promoAppliquee['code']) ?></strong> (-<?= (int)$promoAppliquee['reduction_pourcentage'] ?>%)</span>
                <button type="submit" class="promo-remove">Retirer</button>
              </div>
            <?php else: ?>
              <input type="hidden" name="action" value="appliquer_code">
              <div class="promo-input-row">
                <input type="text" name="code_promo" placeholder="Code promo" value="<?= htmlspecialchars($_POST['code_promo'] ?? '') ?>">
                <button type="submit" class="btn btn-ghost btn-sm">Appliquer</button>
              </div>
              <?php if ($erreurPromo): ?>
                <p class="promo-error"><?= htmlspecialchars($erreurPromo) ?></p>
              <?php endif; ?>
            <?php endif; ?>
          </form>

          <?php if ($reduction > 0): ?>
            <div class="checkout-line">
              <span>Sous-total</span>
              <span><?= number_format((float)$sousTotal, 0, ',', ' ') ?> DA</span>
            </div>
            <div class="checkout-line checkout-line-discount">
              <span>Réduction</span>
              <span>-<?= number_format((float)$reduction, 0, ',', ' ') ?> DA</span>
            </div>
          <?php endif; ?>

          <div class="checkout-total">
            <span>Total</span>
            <strong><?= number_format((float)$total, 0, ',', ' ') ?> DA</strong>
          </div>
        </aside>
      </div>
    </section>

<?php include 'includes/footer.php'; ?>
