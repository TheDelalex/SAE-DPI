<?php
/**
* Page contenant toutes les fonctions du site
* @version 1.5
* @author Thomas Sandra <Thomas.Sandra@uphf.fr>
*/
require("connexion_DB.php"); // importation de la base de données
session_start(); // commencement de la session
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;
error_reporting(0);

require 'phpmailer/includes/PHPMailer.php';
require 'phpmailer/includes/SMTP.php';
require 'phpmailer/includes/Exception.php';

/**
* Fonction de connexion utilisateur
* @version 1.0
* @author Thomas Sandra <Thomas.Sandra@uphf.fr>
*/
function checkConnection($mail, $password, $db): void
{
    $errorMessage = "";
    if($mail != null && $password != null) {
        // selection des utilisateurs correspondant au mail et au mot de passe
        $selectUser = $db->prepare("SELECT * FROM utilisateur where mail = ? and mdp = ?");
        $selectUser->execute(array($mail, $password));
        $userExist = $selectUser->rowCount();

        if($userExist == 1) {
            // entrée des données utilisateur dans la session en cours
            $userInfo = $selectUser->fetch();
            $_SESSION['idUtil'] = $userInfo['idUtil'];
            $_SESSION['prenom'] = $userInfo['prenom'];
            $_SESSION['nom'] = $userInfo['nom'];
            $_SESSION['role'] = $userInfo['role'];
            $_SESSION['mail'] = $userInfo['mail'];
            $_SESSION['mdp'] = $userInfo['mdp'];

            header('Location: accueil.php'); // redirection vers la page d'accueil du site
        } else {
            $errorMessage = "Veuillez vérifier votre email ou votre mot de passe.";
        }
    } else {
        $errorMessage = "Veuillez vérifier votre email ou votre mot de passe.";
    }
    echo $errorMessage;
}

/**
* fonction de validation de mot de passe
* @version 2.0
* @author Thomas Sandra <Thomas.Sandra@uphf.fr>
* @author Alexandre Delloue <alexandre.delloue@uphf.fr>
*/
function checkPassword($password, $confirmPassword) {
    $checkMajuscule = preg_match("/[ABCDEFGHIJKLMNOPQRSTUVWXYZ]/", $password);
    $checkMinuscule = preg_match("/[abcdefghijklmnopqrstuvwxyz]/", $password);
    $checkChiffre = preg_match("/[0123456789]/", $password);

    if ($checkMajuscule && $checkMinuscule && $checkChiffre && strlen($password) >= 8 && $password == $confirmPassword) {
        echo "password vrai";
        return true;
    }
    else {
        echo "password faux";
        return false;
    }
}

/**
* fonction de vérification de l'email
* @version 2.0
* @author Thomas Sandra <Thomas.Sandra@uphf.fr>
* @author Alexandre Delloue <alexandre.delloue@uphf.fr>
*/
function checkEmail($mail,$db) {
    $selectMail = $db->prepare("SELECT * FROM utilisateur where mail = ?");
    $selectMail->execute(array($mail));
    $mailExist = $selectMail->rowCount();
    if ((strpos($mail, "@") !== false) && ($mailExist == 0)) {
        echo "email true";
        return true;     
    }
    echo "email false";
    return false;
}

/**
* fonction d'inscription utilisateur
* @version 3.0
* @author Thomas Sandra <Thomas.Sandra@uphf.fr>
* @author Alexandre Delloue <alexandre.delloue@uphf.fr>
*/
function inscription($surname, $name, $role, $mail, $password, $confirmPassword, $db): void
{
    $errorMessage = "";
    if ($surname != null && $name != null && $role != null && $mail != null && $password != null
        && $confirmPassword != null) {
        if (checkPassword($password, $confirmPassword) && checkEmail($mail, $db)) {
            $password = sha1($_POST['mdp']); //On crypte le mot de passe après l'avoir fait vérifier
            $confirmPassword = sha1($_POST['confirm_mdp']);
            $insertUser = $db->prepare("INSERT INTO utilisateur(prenom, nom, `role`, mail, mdp) VALUES (?,?,?,?,?)");
            $insertUser->execute(array($surname, $name, $role, $mail, $password));

            header("Location: connexion.php");
        } else {
            $errorMessage = "Une erreur est survenue. Faites attention à bien entrer les bonnes informations. N'oubliez
            pas de mettre au moins une majuscule, une minuscule et un chiffre et surtout 8 caractères.";
        }
    } else {
        $errorMessage = "Une erreur est survenue. Faites attention à bien entrer les bonnes informations. N'oubliez pas
        de mettre au moins une majuscule, une minuscule et un chiffre et surtout 8 caractères.";
    }
    echo $errorMessage;
}

/**
* fonction de réinitialisation du mot de passe utilisateur
* @version 1.0
* @author Thomas Sandra <Thomas.Sandra@uphf.fr>
*/
function reinitialiser($mail,$password, $confirmPassword, $db): void {
    $errorMessage = "";
    if ($password != null && $confirmPassword != null && checkPassword($password, $confirmPassword)) {
        $insertUser = $db->prepare("UPDATE utilisateur SET mdp = ? WHERE mail = ?");
        $insertUser->execute(array($mail, $password));

        header("Location: connexion.php");
    } else {
        $errorMessage = "Veuillez remplir les informations demandées et/ou confirmer votre mot de passe.";
    }
    echo $errorMessage;
}

/**
* Fonction d'envoie d'email pour réinitialiser le mot de passe utilisateur
* @version 1.1
* @author Thomas Sandra <Thomas.Sandra@uphf.fr>
*/
function sendReinitialisationMail($mail) {
    $email = new PHPMailer();
    try {
        $email->SMTPDebug = 1;
        $email->isSMTP();
        $email->CharSet = "UTF-8";
        $email->Host = "smtp.gmail.com";
        $email->SMTPAuth = true;
        $email->SMTPSecure = "tls";
        $email->Port = "25";
        $email->Username = "relookmeuphf@gmail.com";
        $email->Password = "Relookme123456789";
        $email->Subject = "Réinitialisation du mot de passe";
        $email->setFrom("sae.DPI@gmail.com", "Admin DPI");
        $email->isHTML(true);
        $message = "Si vous voulez réinitialiser votre mot de passe, merci de suivre ce lien : http://localhost/SAE-DPI/src/reinitialisation.php.\nSi vous n'êtes pas à l'origine de la demande, prévenez le support technique.";
        $email->Body = $message;
        $email->AltBody = $message;
        $email->addAddress($mail);
        $email->Send();
        echo "Message envoyé !";
        $_SESSION['email'] = $mail;
    } catch (Exception $e) {
        echo "Un problème technique est survenu !" . $e;
    }
}  
?>
