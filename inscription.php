<?php
/**
 * inscription.php — création de compte client
 * -----------------------------------------------------------
 */

require 'config/database.php';

$erreurs = [];
$nom = $email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifierTokenCSRF()) {
        die('Requête invalide, merci de recharger la page et réessayer.');
    }

    $nom   = trim($_POST['nom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $motDePasse        = $_POST['mot_de_passe'] ?? '';
    $motDePasseConfirm = $_POST['mot_de_passe_confirm'] ?? '';

    if ($nom === '') {
        $erreurs[] = 'Le nom est obligatoire.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'adresse e-mail n'est pas valide.";
    }
    if (strlen($motDePasse) < 6) {
        $erreurs[] = 'Le mot de passe doit contenir au moins 6 caractères.';
    }
    if ($motDePasse !== $motDePasseConfirm) {
        $erreurs[] = 'Les deux mots de passe ne correspondent pas.';
    }

    // On ne vérifie l'unicité de l'e-mail que si le reste est déjà valide
    if (empty($erreurs)) {
        $stmt = $pdo->prepare('SELECT id FROM clients WHERE email = ?');
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $erreurs[] = 'Un compte existe déjà avec cet e-mail.';
        }
    }

    if (empty($erreurs)) {
        // password_hash() transforme le mot de passe en une empreinte
        // illisible et irréversible. On ne stocke JAMAIS un mot de
        // passe en clair dans la base de données.
        $hash = password_hash($motDePasse, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare('INSERT INTO clients (nom, email, mot_de_passe) VALUES (?, ?, ?)');
        $stmt->execute([$nom, $email, $hash]);

        // On connecte automatiquement le client après son inscription
        $_SESSION['client_id']  = $pdo->lastInsertId();
        $_SESSION['client_nom'] = $nom;

        header('Location: mon-compte.php');
        exit;
    }
}

$pageTitle = 'Créer un compte — Matine';
include 'includes/header.php';
?>

    <section class="auth-page">
      <div class="auth-box">
        <span class="eyebrow">Rejoindre Matine</span>
        <h1>Créer un compte</h1>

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
          <label for="nom">Nom complet</label>
          <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($nom) ?>" required>

          <label for="email">Adresse e-mail</label>
          <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" required>

          <label for="mot_de_passe">Mot de passe</label>
          <input type="password" id="mot_de_passe" name="mot_de_passe" required minlength="6">

          <label for="mot_de_passe_confirm">Confirmer le mot de passe</label>
          <input type="password" id="mot_de_passe_confirm" name="mot_de_passe_confirm" required minlength="6">

          <button type="submit" class="btn btn-primary">Créer mon compte</button>
        </form>

        <p class="auth-switch">Déjà un compte ? <a href="connexion.php">Se connecter</a></p>
      </div>
    </section>

<?php include 'includes/footer.php'; ?>
