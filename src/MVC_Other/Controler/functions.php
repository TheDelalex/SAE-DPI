<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;
error_reporting(0);

require '../../phpmailer/includes/PHPMailer.php';
require '../../phpmailer/includes/SMTP.php';
require '../../phpmailer/includes/Exception.php';

function userConnected() {
    if($_SESSION['role'] == 3) {
        return 'BanniereAdmin.html';
    } else {
        return 'Banniere.html';
    }
}

function sinscrire($surname, $name, $role, $mail, $password, $db): void
{
    insertInto("utilisateur(prenom, nom, `role`, mail, mdp)", "(?,?,?,?,?)", array($surname, $name, $role, $mail, $password), $db);
}

function sendMailAtPerson($mail, $message, $subject) {
    $email = new PHPMailer();
    try {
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
        echo "Un problème technique est survenu !" . $e;
    }
}

function page($name) {
    echo "<script type='text/javascript'>document.location.replace('" . $name. "');</script>";
}
?>