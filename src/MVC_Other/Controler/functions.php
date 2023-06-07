<?php

/**
 * Fichier contenant les fonctions utiles à toutes les pages du controler
 * 
 * PHP version 8
 * 
 * @author Thomas Sandra <Thomas.Sandra@uphf.fr>
 * @version 1.0
 */

// Importation des classes nécessaires pour utilisater PHPMailer et désactivation des messages d'erreur
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;
error_reporting(0);

// Importation des fichiers requis pour PHPMailer
require '../../phpmailer/includes/PHPMailer.php';
require '../../phpmailer/includes/SMTP.php';
require '../../phpmailer/includes/Exception.php';

// Fonction qui renvoie le nom du fichier de la bannière en fonction du rôle de l'utilisateur connecté
function userConnected() {
    if($_SESSION['role'] == 3) {
        return 'BanniereAdmin.html';
    } else {
        return 'Banniere.html';
    }
}

// Fonction qui insère un nouvel utilisateur dans la base de données
function sinscrire($surname, $name, $role, $mail, $password, $db): void
{
    insertInto("utilisateur(prenom, nom, `role`, mail, mdp)", "(?,?,?,?,?)", array($surname, $name, $role, $mail, $password), $db);
}

// Fonction qui envoie un e-mail à une adresse spécifiée
function sendMailAtPerson($mail, $message, $subject) {
    $email = new PHPMailer();
    try {
        // Configuration de l'objet PHPMailer pour envoyer l'e-mail
        $email->SMTPDebug = 1;
        $email->isSMTP();
        $email->CharSet = "UTF-8";
        $email->Host = "smtp.gmail.com";
        $email->SMTPAuth = true;
        $email->SMTPSecure = "tls";
        $email->Port = "25";
        $email->Username = "sae.dpi12345678àgmail.com";
        $email->Password = "xxbvaabkkrccueqr";
        $email->Subject = $subject;
        $email->setFrom("sae.dpi12345678@gmail.com", "Admin DPI");
        $email->isHTML(true);
        $email->Body = $message;
        $email->AltBody = $message;
        $email->addAddress($mail);
        $email->Send();
    } catch (Exception $e) {
        // Affichage d'un message d'erreur si l'e-mail n'a pas pu être envoyé
        echo "Un problème technique est survenu !" . $e;
    }
}

// Fonction qui redirige l'utilisateur vers une autre page
function page($name) {
    echo "<script type='text/javascript'>document.location.replace('" . $name. "');</script>";
}
?>