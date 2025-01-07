<?php
/**
 * admin/installer-admin.php
 * -----------------------------------------------------------
 * À exécuter UNE SEULE FOIS pour créer le premier compte admin.
 * Se bloque tout seul si un admin existe déjà.
 * ⚠️ Supprime ce fichier une fois ton compte créé !
 * -----------------------------------------------------------
 */

require '../config/database.php';

$stmt = $pdo->query('SELECT COUNT(*) AS total FROM admins');
$dejaUnAdmin = $stmt->fetch()['total'] > 0;

$erreurs = [];
$succes = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$dejaUnAdmin) {
    if (!verifierTokenCSRF()) {
        die('Requête invalide, merci de recharger la page et réessayer.');
    }

    $nom        = trim($_POST['nom'] ?? '');
    $email      = trim($_POST['email'] ?? '');
    $motDePasse = $_POST['mot_de_passe'] ?? '';

    if ($nom === '') {
        $erreurs[] = 'Le nom est obligatoire.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'adresse e-mail n'est pas valide.";
    }
    if (strlen($motDePasse) < 6) {
        $erreurs[] = 'Le mot de passe doit contenir au moins 6 caractères.';
    }

    if (empty($erreurs)) {
        $hash = password_hash($motDePasse, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare('INSERT INTO admins (nom, email, mot_de_passe) VALUES (?, ?, ?)');
        $stmt->execute([$nom, $email, $hash]);
        $succes = true;
    }
}
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Installation admin — Matine</title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body style="background:var(--ivory); padding:70px 20px;">
  <section class="auth-page">
    <div class="auth-box">
      <span class="eyebrow">Installation</span>
      <h1>Créer le compte administrateur</h1>

      <?php if ($dejaUnAdmin): ?>
        <div class="form-errors">
          <p>Un compte administrateur existe déjà. Cette page est désactivée par sécurité.
          Supprime le fichier <code>admin/installer-admin.php</code> de ton serveur.</p>
        </div>
        <p class="auth-switch"><a href="connexion.php">Aller à la connexion admin →</a></p>

      <?php elseif ($succes): ?>
        <div class="form-errors" style="background:#DCEFE1;border-color:#8FC9A2;color:#2E6B44;">
          <p>✅ Compte administrateur créé avec succès !</p>
        </div>
        <p class="auth-switch"><a href="connexion.php">Se connecter →</a></p>
        <p style="margin-top:20px;font-size:0.82rem;color:var(--ink-soft);">
          ⚠️ Supprime maintenant <code>admin/installer-admin.php</code> de ton serveur — il ne doit
          plus être accessible une fois ton compte créé.
        </p>

      <?php else: ?>
        <?php if (!empty($erreurs)): ?>
          <div class="form-errors">
            <ul>
              <?php foreach ($erreurs as $erreur): ?>
                <li><?= htmlspecialchars($erreur) ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endif; ?>

        <form method="post" class="auth-form">
          <?= champCSRF() ?>
          <label for="nom">Nom</label>
          <input type="text" id="nom" name="nom" required>

          <label for="email">Adresse e-mail</label>
          <input type="email" id="email" name="email" required>

          <label for="mot_de_passe">Mot de passe</label>
          <input type="password" id="mot_de_passe" name="mot_de_passe" required minlength="6">

          <button type="submit" class="btn btn-primary">Créer le compte</button>
        </form>
      <?php endif; ?>
    </div>
  </section>
</body>
</html>
