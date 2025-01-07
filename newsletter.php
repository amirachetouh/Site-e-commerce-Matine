<?php
/**
 * newsletter.php
 * -----------------------------------------------------------
 * Enregistre une adresse e-mail dans newsletter_abonnes et
 * envoie un e-mail de bienvenue avec le code promo.
 * -----------------------------------------------------------
 */

require 'config/database.php';
require 'includes/envoyer-email.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifierTokenCSRF()) {
        die('Requête invalide, merci de recharger la page et réessayer.');
    }

    $email = trim($_POST['email'] ?? '');

    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        try {
            $stmt = $pdo->prepare('INSERT INTO newsletter_abonnes (email) VALUES (?)');
            $stmt->execute([$email]);

            $contenuEmail = '<h2>Bienvenue chez Matine !</h2>'
                . '<p>Merci de ton inscription à notre newsletter.</p>'
                . '<p>Utilise le code <strong>BIENVENUE10</strong> pour profiter de -10% sur ta première commande.</p>';

            envoyerEmail($email, '', 'Bienvenue chez Matine — ton code de -10%', $contenuEmail);

            header('Location: index.php?newsletter=succes');
            exit;
        } catch (PDOException $e) {
            // La contrainte UNIQUE a bloqué l'insertion : cet e-mail est déjà inscrit
            header('Location: index.php?newsletter=deja_inscrit');
            exit;
        }
    }
}

header('Location: index.php?newsletter=erreur');
exit;
