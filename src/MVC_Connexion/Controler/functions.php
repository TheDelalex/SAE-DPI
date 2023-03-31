<?php

// Inclure les fonctions
require_once("../Model/connexion_DB.php");
require_once("../Model/functions.php");

error_reporting(E_ALL);
ini_set("display_errors", 1);

session_cache_expire(1);
session_start(); // commencement de la session
if(session_cache_expire() == 0) {
    session_destroy();
}

//importation de phpMailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

function userConnected() {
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
function page($name){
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
            page('../../MVC_Other/View/accueil.php');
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






/**
* fonctions de validation de mot de passe
* @version 3.0
* @author Thomas Sandra <Thomas.Sandra@uphf.fr>
* @author Alexandre Delloue <alexandre.delloue@uphf.fr>
* 
* @param string $password Mot de passe à valider
* @param string $confirmPassword Confirmation du mot de passe
* @return boolean Un booléen confirmant la sécurité du mot de passe
*/
function checkPassword($password, $confirmPassword) {
    // Vérifie si le mot de passe contient au moins une majuscule
    $checkMajuscule = preg_match("/[ABCDEFGHIJKLMNOPQRSTUVWXYZ]/", $password);
    // Vérifie si le mot de passe contient au moins une minuscule
    $checkMinuscule = preg_match("/[abcdefghijklmnopqrstuvwxyz]/", $password);
    // Vérifie si le mot de passe contient au moins un chiffre
    $checkChiffre = preg_match("/[0123456789]/", $password);

    // Si le mot de passe contient une majuscule, une minuscule et un chiffre,
    // et si la longueur du mot de passe est d'au moins 8 caractères,
    // et si le mot de passe et sa confirmation correspondent,
    // la fonction retourne vrai
    if ($checkMajuscule && $checkMinuscule && $checkChiffre && strlen($password) >= 8 && $password == $confirmPassword) {
        return true;
    }

    // Dans tous les autres cas, la fonction retourne faux
    return false;
}






/**
* Vérifie si un email est valide et n'existe pas déjà dans la base de données
* 
* @version 3.0
* @author Thomas Sandra <Thomas.Sandra@uphf.fr>
* @author Alexandre Delloue <alexandre.delloue@uphf.fr>
* 
* @param string $mail Adresse mail à vérifier
* @param pdo $db Connexion à la base de données
* @return boolean Un booléen confirmant la non-existence d'un mail dans la base de données et sa validité
*/
function checkEmail($mail,$db) {

    $mailExist = CheckEmail_mailExist($mail, $db);
   
    // Si l'email contient le symbole "@" et qu'il n'existe pas déjà dans la base de données
    if ((strpos($mail, "@") !== false) && ($mailExist == 0)) {
        // Alors on retourne vrai
        return true;     
    }
    // Dans tous les autres cas, on retourne faux
    return false;
}







// Vérifie si le formulaire a été soumis

function VerifFormulaireInscription($db) {
    if(isset($_POST['inscrire'])) {
        // Si le rôle sélectionné est "étudiant" ou le rôle sélectionné est "professeur" et que le champ "Prof'Code" est correct
        if($_POST['role'] == "1" || ($_POST['role'] == "2" && $_POST['profCode'] == '589203')){
            // Conversion du rôle en entier
            $role = intval($_POST['role']);
            // Sanitation des données du nom et du prénom
            $name = htmlspecialchars($_POST['nom']);
            $surname = htmlspecialchars($_POST['prenom']);
            // Sanitation de l'adresse email
            $mail = htmlspecialchars($_POST['email']);
            // Récupération du mot de passe et de la confirmation du mot de passe
            $password = $_POST['mdp'];
            $confirmPassword = $_POST['confirm_mdp'];
            // Appel de la fonction pour demander la validation de l'inscription
            demanderValidation($surname, $name, $role, $mail, $password, $confirmPassword, $db);
        }
    }
}





// Si le formulaire est soumis
function VerifFormulaireConnexion($db) {
    if (isset($_POST['connexion'])) {
        // Récupérer les données du formulaire
        $mail = htmlspecialchars($_POST['email']);
        $password = sha1($_POST['mdp']);
        // Vérifier les informations de connexion
        checkConnection($mail,$password, $db);
    }
}







/**
 * Fonction d'envoie de validation à l'admin
 * Cette fonction permet de s'inscrire en tant qu'utilisateur et de demander une validation par un administrateur
 * 
 * @version 1.0
 * @author Thomas Sandra <Thomas.Sandra@uphf.fr>
 * @param string $surname Prénom de l'utilisateur qui s'inscrit
 * @param string $name Nom de l'utilisateur qui s'inscrit
 * @param int $role Rôle de l'utilisateur (étudiant = 1, professeur = 2)
 * @param string $mail Mail de l'utilisateur
 * @param string $password Mot de passe de l'utilisateur
 * @param string $confirmPassword Confirmation du mot de passe de l'utilisateur
 * @param pdo $db Base de données
*/
function demanderValidation($surname, $name, $role, $mail, $password, $confirmPassword, $db) {
    $errorMessage = ""; // Variable pour stocker un message d'erreur, qui sera affiché en cas d'échec de l'inscription

    // On vérifie que tous les paramètres obligatoires ont été passés à la fonction
    if ($surname != null && $name != null && $role != null && $mail != null && $password != null
        && $confirmPassword != null) {
        // On vérifie que le mot de passe et l'adresse mail sont valides en utilisant les fonctions checkPassword et checkEmail
        if (checkPassword($password, $confirmPassword) && checkEmail($mail, $db)) {
            // On crypte le mot de passe et la confirmation du mot de passe
            $password = sha1($_POST['mdp']);
            $confirmPassword = sha1($_POST['confirm_mdp']);
            // On insère les informations de l'utilisateur dans la table checkUtilisateur de la base de données
            
            insertUserAdminValide($surname, $name, $role, $mail, $password, $db);

            // On redirige l'utilisateur vers la page de connexion
            page("connexion.php");
        } else {
            // Si le mot de passe ou l'adresse mail sont invalides, on affiche un message d'erreur
            $errorMessage = "Une erreur est survenue. Faites attention à bien entrer les bonnes informations. N'oubliez
            pas de mettre au moins une majuscule, une minuscule et un chiffre et surtout 8 caractères.";
        }
    } else {
        // Si un des paramètres obligatoires est manquant, on affiche un message d'erreur
        $errorMessage = "Une erreur est survenue. Faites attention à bien entrer les bonnes informations. N'oubliez pas
        de mettre au moins une majuscule, une minuscule et un chiffre et surtout 8 caractères.";
    }
    // On affiche le message d'erreur (qu'il s'agisse d'une erreur de mot de passe ou d'un paramètre manquant)
    echo $errorMessage;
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





require_once("../View/connexion.php");