<?php
/**
 * mon-compte.php — tableau de bord du client connecté
 * -----------------------------------------------------------
 */

require 'config/database.php';

// Page protégée : si personne n'est connecté, direction connexion.php
if (!isset($_SESSION['client_id'])) {
    header('Location: connexion.php');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM clients WHERE id = ?');
$stmt->execute([$_SESSION['client_id']]);
$client = $stmt->fetch();

// Cas rare : la session pointe vers un client qui n'existe plus en base
if (!$client) {
    header('Location: deconnexion.php');
    exit;
}

// Historique des commandes de ce client, les plus récentes en premier
$stmtCommandes = $pdo->prepare('SELECT * FROM commandes WHERE client_id = ? ORDER BY created_at DESC');
$stmtCommandes->execute([$_SESSION['client_id']]);
$commandes = $stmtCommandes->fetchAll();

$pageTitle = 'Mon compte — Matine';
include 'includes/header.php';
?>

    <section class="account-page">
      <span class="eyebrow">Bienvenue</span>
      <h1><?= htmlspecialchars($client['nom']) ?></h1>
      <p class="account-email"><?= htmlspecialchars($client['email']) ?></p>

      <div class="account-grid">
        <div class="account-card account-card-wide">
          <h3>Mes commandes</h3>
          <?php if (empty($commandes)): ?>
            <p>Tu n'as pas encore passé de commande.</p>
          <?php else: ?>
            <ul class="order-list">
              <?php foreach ($commandes as $commande): ?>
                <li>
                  <div class="order-list-info">
                    <a href="confirmation.php?id=<?= (int)$commande['id'] ?>">
                      Commande #<?= (int)$commande['id'] ?> — <?= date('d/m/Y', strtotime($commande['created_at'])) ?>
                    </a>
                    <span class="admin-badge admin-badge-<?= statutClasse($commande['statut']) ?>"><?= htmlspecialchars($commande['statut']) ?></span>
                  </div>
                  <span class="order-list-price"><?= number_format((float)$commande['total'], 0, ',', ' ') ?> DA</span>
                </li>
              <?php endforeach; ?>
            </ul>
          <?php endif; ?>
        </div>
        <div class="account-card">
          <h3>Mes informations</h3>
          <p>Adresse : <?= htmlspecialchars($client['adresse'] ?: 'Non renseignée') ?></p>
          <p>Ville : <?= htmlspecialchars($client['ville'] ?: 'Non renseignée') ?></p>
          <p>Téléphone : <?= htmlspecialchars($client['telephone'] ?: 'Non renseigné') ?></p>
        </div>
      </div>

      <form method="post" action="deconnexion.php">
        <?= champCSRF() ?>
        <button type="submit" class="btn btn-ghost">Se déconnecter</button>
      </form>
    </section>

<?php include 'includes/footer.php'; ?>
