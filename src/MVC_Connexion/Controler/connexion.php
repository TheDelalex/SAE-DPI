<?php

// Inclure les fonctions
require_once("../Model/connexion_DB.php");
require_once("../Model/functions.php");

error_reporting(E_ALL);
ini_set("display_errors", 1);

if(session_cache_expire() == 0) {
    session_destroy();
}

//importation de phpMailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

function userConnectedConnexion() {
    if($_SESSION['role'] == 3) {
        return 'BanniereAdmin.html';
    } else {
        return 'Banniere.html';
    }
}





/**
* Fonction de relocalisation de page
* Cette fonction permet de rediriger l'utilisateur vers une autre page
* 
* @version 1.0
* @author Thomas Sandra <Thomas.Sandra@uphf.fr>
* @param string $name nom de la page que l'on veut atteindre
*/
function pageConnexion($name){
    // On affiche un script qui redirige vers la page spécifiée
    echo "<script type='text/javascript'>document.location.replace('" . $name . "');</script>";
}




/**
* Fonction de connexion utilisateur
* @version 2.0
* @author Thomas Sandra <Thomas.Sandra@uphf.fr>
* @param string $mail Le mail de l'utilisateur qui se connecte
* @param string $password Le mot de passe de l'utilisateur qui se connecte
* @param pdo $db Base de données
*/
function checkConnection($mail, $password, $db): void
{
    // Initialisation du message d'erreur
    $errorMessage = "";

    // Si le mail et le mot de passe sont renseignés
    if($mail != null && $password != null) {
        
        $userExist = checkConnection_RequeteUserExist($mail, $password, $db);

        // Si l'utilisateur existe
        if($userExist == 1) {
            // Récupération des informations de l'utilisateur
            $userInfo = checkConnection_RequeteSelectUser($mail, $password, $db);
            // Enregistrement des informations de l'utilisateur dans la session en cours
            $_SESSION['idUtil'] = $userInfo['idUtil'];
            $_SESSION['prenom'] = $userInfo['prenom'];
            $_SESSION['nom'] = $userInfo['nom'];
            $_SESSION['role'] = $userInfo['role'];
            $_SESSION['mail'] = $userInfo['mail'];
            $_SESSION['mdp'] = $userInfo['mdp'];

            //ajout dans les logs la connexion
            insertLOG(array($_SESSION['idUtil'], "Connexion"), $db);

            // Redirection vers la page d'accueil du site
            pageConnexion('../../MVC_Other/View/accueil.php');
        } else {
            // Si l'utilisateur n'existe pas, affichage d'un message d'erreur
            $errorMessage = "Veuillez vérifier votre email ou votre mot de passe.";
        }
    } else {
        // Si le mail ou le mot de passe sont vide, affichage d'un message d'erreur
        $errorMessage = "Veuillez vérifier votre email ou votre mot de passe.";
    }
    // Affichage du message d'erreur
    echo $errorMessage;
}








// Si le formulaire est soumis
function VerifFormulaireConnexion($db, $mdp) {
    if (isset($_POST['connexion'])) {
        // Récupérer les données du formulaire
        $mail = htmlspecialchars($_POST['email']);
        $password = sha1($mdp);
        // Vérifier les informations de connexion
        checkConnection($mail,$password, $db);
    }
}






function sendReinitialisationMail($mail,$db) {
    // Vérifie si l'adresse mail est enregistrée dans la base de données
    if(checkEmail($mail, $db) == false) {
        // Si l'adresse mail est enregistrée, envoie un email avec un lien de réinitialisation de mot de passe à l'utilisateur
        $message = "Si vous voulez réinitialiser votre mot de passe, merci de suivre ce lien : http://localhost/SAE-DPI/src/back/reinitialisation.php.\nSi vous n'êtes pas à l'origine de la demande, prévenez le support technique.";
        $subject = "Réinitialisation du mot de passe";
        sendMailAtPerson($mail, $message, $subject);

       insertMailTemp($mail, $db);

        // Redirige l'utilisateur vers la page de connexion
        //page("connexion.php");
    } else {
        // Si l'adresse mail n'est pas enregistrée, affiche un message d'erreur
        echo "Compte inexistant.";
    }
}







/**
* Fonction de changement de mot de passe
* @version 2.1
* @author Thomas Sandra <Thomas.Sandra@uphf.fr>
* @author Anthony Williame <Anthony.Williame@uphf.fr>
* @param pdo $db Base de données
* @param string $mdp Mot de passe
* @param string $confirm Confirmation du mot de passe
*/
function updatePassword($db, $mdp, $confirm) {
    // Vérifie si le mot de passe et la confirmation correspondent
    if(checkPassword($mdp, $confirm)) {
       
        // Récupère l'adresse email de la table mailtemp
        $mailes = selectMaileTemp($db);

        foreach($mailes as $truc) {
            $ema = $truc['mail'];
        }
      
        // Met à jour le mot de passe de l'utilisateur avec l'adresse email récupérée
        updatePasswordUser($ema, $db);

        // Supprime l'adresse email de la table mailtemp
        deletaEmailTemp($ema, $db);

        // Redirige l'utilisateur vers la page de connexion
        //page("connexion.php");
    } else {
        // Affiche un message d'erreur si le mot de passe et la confirmation ne correspondent pas
        echo "Mot de passe invalide.";
    }
}





/**
 * Fonction permettant d'envoyer un mail à quelqu'un
 * @version 1.0
 * @author Thomas Sandra <Thomas.Sandra@uphf.fr>
 * @param string $mail Mail de l'utilisateur
*/
function sendMailAtPerson($mail, $message, $subject) {
    // Création d'une instance de PHPMailer
    $email = new PHPMailer();
    try {
        // Activation du débogage SMTP
        $email->SMTPDebug = 1;
        // Utilisation de SMTP
        $email->isSMTP();
        // Jeu de caractères UTF-8
        $email->CharSet = "UTF-8";
        // Serveur SMTP
        $email->Host = "smtp.gmail.com";
        // Authentification SMTP requise
        $email->SMTPAuth = true;
        // Connexion sécurisée au serveur SMTP
        $email->SMTPSecure = "tls";
        // Port SMTP
        $email->Port = "25";
        // Nom d'utilisateur pour l'authentification SMTP
        $email->Username = "sae.dpi12345678@gmail.com";
        // Mot de passe pour l'authentification SMTP
        $email->Password = "xxbvaabkkrccueqr";
        // Sujet de l'email
        $email->Subject = $subject;
        // Expéditeur de l'email
        $email->setFrom("sae.dpi12345678@gmail.com", "Admin DPI");
        // Format HTML pour le contenu de l'email
        $email->isHTML(true);
        // Contenu de l'email
        $email->Body = $message;
        // Contenu alternatif de l'email (texte brut)
        $email->AltBody = $message;
        // Ajout du destinataire
        $email->addAddress($mail);
        // Envoi de l'email
        $email->Send();
    } catch (Exception $e) {
        // Si un problème technique survient, affichage d'un message d'erreur
        echo "Un problème technique est survenu !" . $e;
    }
}






//$_POST pour reinitialisation
function inputPourReinitialisation() {
    if(isset($_POST['reinitialiser'])) {
        ob_get_clean();
        require_once("reinitialiser.php");
    }
}





//$_POST pour reinitialisation
function inputPourInscription() {
    if(isset($_POST['inscription'])) {
        ob_get_clean();
        require_once("inscription.php");
    }
}




require_once("../View/connexion.php");
