<?php
/**
 * admin/connexion.php
 * -----------------------------------------------------------
 */

require '../config/database.php';

$erreur = '';
$email = '';

// ----- Anti brute-force : compteur séparé de celui des clients -----
$maxTentatives = 5;
$dureeBlocage  = 5 * 60;

if (!isset($_SESSION['tentatives_connexion_admin'])) {
    $_SESSION['tentatives_connexion_admin'] = 0;
}

$bloque = false;
if ($_SESSION['tentatives_connexion_admin'] >= $maxTentatives) {
    $tempsEcoule = time() - ($_SESSION['derniere_tentative_admin'] ?? 0);
    if ($tempsEcoule < $dureeBlocage) {
        $bloque = true;
        $minutesRestantes = (int)ceil(($dureeBlocage - $tempsEcoule) / 60);
        $erreur = "Trop de tentatives. Réessaie dans $minutesRestantes minute(s).";
    } else {
        $_SESSION['tentatives_connexion_admin'] = 0;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$bloque) {
    if (!verifierTokenCSRF()) {
        die('Requête invalide, merci de recharger la page et réessayer.');
    }

    $email      = trim($_POST['email'] ?? '');
    $motDePasse = $_POST['mot_de_passe'] ?? '';

    $stmt = $pdo->prepare('SELECT * FROM admins WHERE email = ?');
    $stmt->execute([$email]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($motDePasse, $admin['mot_de_passe'])) {
        $_SESSION['tentatives_connexion_admin'] = 0;
        $_SESSION['admin_id']  = $admin['id'];
        $_SESSION['admin_nom'] = $admin['nom'];
        header('Location: index.php');
        exit;
    }

    $_SESSION['tentatives_connexion_admin']++;
    $_SESSION['derniere_tentative_admin'] = time();
    $erreur = 'E-mail ou mot de passe incorrect.';
}
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Connexion admin — Matine</title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body style="background:var(--ivory); padding:70px 20px;">
  <section class="auth-page">
    <div class="auth-box">
      <span class="eyebrow">Back-office</span>
      <h1>Connexion administrateur</h1>

      <?php if ($erreur): ?>
        <div class="form-errors"><ul><li><?= htmlspecialchars($erreur) ?></li></ul></div>
      <?php endif; ?>

      <form method="post" class="auth-form">
        <?= champCSRF() ?>
        <label for="email">Adresse e-mail</label>
        <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" required <?= $bloque ? 'disabled' : '' ?>>

        <label for="mot_de_passe">Mot de passe</label>
        <input type="password" id="mot_de_passe" name="mot_de_passe" required <?= $bloque ? 'disabled' : '' ?>>

        <button type="submit" class="btn btn-primary" <?= $bloque ? 'disabled' : '' ?>>Se connecter</button>
      </form>
    </div>
  </section>
</body>
</html>
