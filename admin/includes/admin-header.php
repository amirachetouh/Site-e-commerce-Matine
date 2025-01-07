<?php
if (!isset($pageTitle)) {
    $pageTitle = 'Administration — Matine';
}
$pageActuelle = basename($_SERVER['PHP_SELF']);
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($pageTitle) ?></title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body class="admin-body">
  <div class="admin-layout">
    <aside class="admin-sidebar">
      <div class="admin-logo">Matine <span>admin</span></div>

      <nav class="admin-nav">
        <a href="index.php" class="<?= $pageActuelle === 'index.php' ? 'active' : '' ?>">Tableau de bord</a>
        <a href="produits.php" class="<?= in_array($pageActuelle, ['produits.php', 'produit-form.php']) ? 'active' : '' ?>">Produits</a>
        <a href="commandes.php" class="<?= $pageActuelle === 'commandes.php' ? 'active' : '' ?>">Commandes</a>
      </nav>

      <div class="admin-sidebar-footer">
        <span>Connecté : <?= htmlspecialchars($_SESSION['admin_nom']) ?></span>
        <form method="post" action="deconnexion.php">
          <?= champCSRF() ?>
          <button type="submit" class="admin-logout">Déconnexion</button>
        </form>
        <a href="../index.php" class="admin-back-site">← Retour au site</a>
      </div>
    </aside>

    <main class="admin-main">
