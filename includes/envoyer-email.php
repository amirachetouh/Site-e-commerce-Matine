<?php
/**
 * includes/envoyer-email.php
 * -----------------------------------------------------------
 * Fonction unique pour envoyer un e-mail HTML, via PHPMailer + SMTP.
 * Utilisation depuis n'importe quelle page :
 *
 *      require 'includes/envoyer-email.php';
 *      envoyerEmail('client@example.com', 'Amina', 'Sujet', '<p>Contenu</p>');
 * -----------------------------------------------------------
 */

require_once __DIR__ . '/../lib/PHPMailer/src/Exception.php';
require_once __DIR__ . '/../lib/PHPMailer/src/PHPMailer.php';
require_once __DIR__ . '/../lib/PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

/**
 * Envoie un e-mail HTML.
 *
 * @return bool true si l'envoi a réussi, false sinon (voir error_log en cas d'échec)
 */
function envoyerEmail(string $destinataireEmail, string $destinataireNom, string $sujet, string $contenuHtml): bool
{
    $config = require __DIR__ . '/../config/email.php';

    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host       = $config['host'];
        $mail->SMTPAuth   = true;
        $mail->Username   = $config['utilisateur'];
        $mail->Password   = $config['mot_de_passe'];
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = $config['port'];
        $mail->CharSet    = 'UTF-8';

        $mail->setFrom($config['expediteur_email'], $config['expediteur_nom']);
        $mail->addAddress($destinataireEmail, $destinataireNom);

        $mail->isHTML(true);
        $mail->Subject = $sujet;
        $mail->Body    = $contenuHtml;

        $mail->send();
        return true;
    } catch (Exception $e) {
        // On ne bloque JAMAIS une commande si l'e-mail échoue : on note
        // juste l'erreur pour pouvoir la consulter plus tard si besoin.
        error_log('Erreur envoi e-mail : ' . $mail->ErrorInfo);
        return false;
    }
}
