<?php
/**
 * config/mail.php
 * -----------------------------------------------------------
 * Envoi d'e-mails via PHPMailer, en SMTP.
 *
 * ⚠️ AVANT DE TESTER : remplace les 4 constantes SMTP_* ci-dessous
 * par tes propres identifiants. Pour apprendre sans risque, on
 * recommande Mailtrap.io (gratuit) : il capture les e-mails dans
 * une fausse boîte de réception, sans jamais les envoyer pour de
 * vrai. Parfait pour tester sans polluer une vraie adresse.
 *
 * Voir les instructions détaillées fournies avec ce fichier.
 * -----------------------------------------------------------
 */

require_once __DIR__ . '/../libs/PHPMailer/Exception.php';
require_once __DIR__ . '/../libs/PHPMailer/PHPMailer.php';
require_once __DIR__ . '/../libs/PHPMailer/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// ⚙️ Identifiants SMTP — à remplacer par les tiens
define('SMTP_HOTE', 'sandbox.smtp.mailtrap.io');
define('SMTP_UTILISATEUR', 'TON_UTILISATEUR_MAILTRAP');
define('SMTP_MOT_DE_PASSE', 'TON_MOT_DE_PASSE_MAILTRAP');
define('SMTP_PORT', 2525);

define('EMAIL_EXPEDITEUR', 'contact@seve-cosmetique.fr');
define('NOM_EXPEDITEUR', 'SÈVE');

/**
 * Envoie un e-mail HTML.
 * Retourne true si l'envoi a réussi, false sinon (le site ne
 * plante jamais à cause d'un e-mail qui échoue).
 */
function envoyerEmail(string $destinataire, string $nomDestinataire, string $sujet, string $contenuHtml): bool
{
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host       = SMTP_HOTE;
        $mail->SMTPAuth   = true;
        $mail->Username   = SMTP_UTILISATEUR;
        $mail->Password   = SMTP_MOT_DE_PASSE;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = SMTP_PORT;
        $mail->CharSet    = 'UTF-8';

        $mail->setFrom(EMAIL_EXPEDITEUR, NOM_EXPEDITEUR);
        $mail->addAddress($destinataire, $nomDestinataire);

        $mail->isHTML(true);
        $mail->Subject = $sujet;
        $mail->Body    = $contenuHtml;

        $mail->send();
        return true;
    } catch (Exception $e) {
        // On note l'erreur dans les logs PHP plutôt que de faire planter la page
        error_log('Erreur envoi e-mail : ' . $mail->ErrorInfo);
        return false;
    }
}
