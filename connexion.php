<?php
/**
 * connexion.php — connexion client
 * -----------------------------------------------------------
 */

require 'config/database.php';

$erreur = '';
$email = '';

// Si on vient de "Passer la commande" sans être connecté, on garde
// en mémoire où renvoyer l'utilisateur une fois connecté.
$redirect = $_GET['redirect'] ?? ($_POST['redirect'] ?? 'mon-compte.php');
if (strpos($redirect, '://') !== false || substr($redirect, 0, 2) === '//') {
    $redirect = 'mon-compte.php';
}

// ----- Anti brute-force : on limite le nombre de tentatives -----
$maxTentatives = 5;
$dureeBlocage  = 5 * 60; // 5 minutes

if (!isset($_SESSION['tentatives_connexion'])) {
    $_SESSION['tentatives_connexion'] = 0;
}

$bloque = false;
if ($_SESSION['tentatives_connexion'] >= $maxTentatives) {
    $tempsEcoule = time() - ($_SESSION['derniere_tentative'] ?? 0);
    if ($tempsEcoule < $dureeBlocage) {
        $bloque = true;
        $minutesRestantes = (int)ceil(($dureeBlocage - $tempsEcoule) / 60);
        $erreur = "Trop de tentatives. Réessaie dans $minutesRestantes minute(s).";
    } else {
        // Le temps de blocage est écoulé, on repart à zéro
        $_SESSION['tentatives_connexion'] = 0;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$bloque) {
    if (!verifierTokenCSRF()) {
        die('Requête invalide, merci de recharger la page et réessayer.');
    }

    $email      = trim($_POST['email'] ?? '');
    $motDePasse = $_POST['mot_de_passe'] ?? '';

    $stmt = $pdo->prepare('SELECT * FROM clients WHERE email = ?');
    $stmt->execute([$email]);
    $client = $stmt->fetch();

    // password_verify() compare le mot de passe saisi avec l'empreinte
    // stockée en base — sans jamais avoir besoin de "déchiffrer" quoi que ce soit.
    if ($client && password_verify($motDePasse, $client['mot_de_passe'])) {
        $_SESSION['tentatives_connexion'] = 0; // succès : on réinitialise le compteur
        $_SESSION['client_id']  = $client['id'];
        $_SESSION['client_nom'] = $client['nom'];
        header('Location: ' . $redirect);
        exit;
    }

    $_SESSION['tentatives_connexion']++;
    $_SESSION['derniere_tentative'] = time();
    $erreur = 'E-mail ou mot de passe incorrect.';
}

$pageTitle = 'Connexion — Matine';
include 'includes/header.php';
?>

    <section class="auth-page">
      <div class="auth-box">
        <span class="eyebrow">Bon retour</span>
        <h1>Se connecter</h1>

        <?php if ($erreur): ?>
          <div class="form-errors"><ul><li><?= htmlspecialchars($erreur) ?></li></ul></div>
        <?php endif; ?>

        <form method="post" class="auth-form">
          <?= champCSRF() ?>
          <input type="hidden" name="redirect" value="<?= htmlspecialchars($redirect) ?>">
          <label for="email">Adresse e-mail</label>
          <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" required <?= $bloque ? 'disabled' : '' ?>>

          <label for="mot_de_passe">Mot de passe</label>
          <input type="password" id="mot_de_passe" name="mot_de_passe" required <?= $bloque ? 'disabled' : '' ?>>

          <button type="submit" class="btn btn-primary" <?= $bloque ? 'disabled' : '' ?>>Se connecter</button>
        </form>

        <p class="auth-switch">Pas encore de compte ? <a href="inscription.php">Créer un compte</a></p>
      </div>
    </section>

<?php include 'includes/footer.php'; ?>
