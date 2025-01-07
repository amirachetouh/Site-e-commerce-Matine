<?php
/**
 * config/email.php
 * -----------------------------------------------------------
 * Paramètres du serveur SMTP utilisé pour envoyer les e-mails
 * (confirmation de commande, newsletter...).
 *
 * POUR COMMENCER (recommandé le temps des tests) :
 * Crée un compte gratuit sur https://mailtrap.io — il capture
 * tous les e-mails envoyés par le site dans une boîte de
 * réception factice, SANS jamais les envoyer à de vraies
 * personnes. Idéal pour tester sans risque.
 *
 * Dans Mailtrap : Email Testing > Inboxes > ton inbox > SMTP
 * Settings, tu trouveras host/port/utilisateur/mot de passe.
 *
 * Plus tard, pour de vrais envois : remplace ces valeurs par
 * celles d'un vrai service (Gmail + "mot de passe d'application",
 * Brevo, SendGrid...).
 * -----------------------------------------------------------
 */

return [
    'host'          => 'sandbox.smtp.mailtrap.io',
    'port'          => 2525,
    'utilisateur'   => '3790fa8263b133',
    'mot_de_passe'  => '6c10848faac9c2',
    'expediteur_email' => 'contact@seve-cosmetique.dz',
    'expediteur_nom'   => 'SÈVE',
];
