<?php
/**
 * Page contenant toutes les fonctions pour les pages de Messagerie.
 * 
 * Cette page a pour but de contenir toutes les fonctions utilisées dans les pages de Messagerie.
 * Ainsi, si une fonction est modifiée, il suffit de modifier cette page pour que les modifications soient appliquées à toutes les pages concerné par la messagerie.
 * 
 * @version 2.0
 * @author Thomas Sandra <Thomas.Sandra@uphf.fr>
 * @author Delloue Alexandre <alexandre.delloue@uphf.fr>
 * @author Williame Anthony <Anthony.Williame@uphf.fr>
**/


/***** Importation et initialisation des pages ******/
require("../fonctions/connexion_DB.php"); 

session_cache_expire(1);
session_start(); // commencement de la session
if (session_cache_expire() == 0) {session_destroy();}

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;
require 'phpmailer/includes/PHPMailer.php';
require 'phpmailer/includes/SMTP.php';
require 'phpmailer/includes/Exception.php';

/***** Fonctions *****/

/**
 * Fonction de relocalisation de page
 * 
 * Cette fonction permet de rediriger l'utilisateur vers une autre page (remplace la fonction header() de PHP)
 * 
 * @version 1.0
 * @author Thomas Sandra <Thomas.Sandra@uphf.fr>
 * @param string $name nom de la page que l'on veut atteindre
 * @return void
**/
function page($name){
    // On affiche un script qui redirige vers la page spécifiée
    echo "<script type='text/javascript'>document.location.replace('" . $name . "');</script>";
}

/**
 * Fonction permettant d'envoyer un mail à quelqu'un
 * 
 * Cette fonction permet d'envoyer un mail à une personne en utilisant la librairie PHPMailer
 * 
 * @version 1.0
 * @author Thomas Sandra <Thomas.Sandra@uphf.fr>
 * 
 * @param string $mailUtilisateur Mail de l'utilisateur
 * @param string $message Message à envoyer
 * @param string $subject Sujet du mail
 * @return void
*/
function sendMailAtPerson($mailUtilisateur, $message, $subject) {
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
        $email->addAddress($mailUtilisateur);
        // Envoi de l'email
        $email->Send();
    } catch (Exception $e) {
        // Si un problème technique survient, affichage d'un message d'erreur
        echo "Un problème technique est survenu !" . $e;
    }
}

/**
 * Fonction d'ajout de destinataire
 * 
 * Cette fonction permet d'ajouter un destinataire à la liste des destinataires de l'email
 * 
 * @version 2.1
 * @author Thomas Sandra <Thomas.Sandra@uphf.fr>
 * @author Théo Vesque <Theo.Vesque@uphf.fr>
 * 
 * @param string $destinataire L'adresse email du destinataire à ajouter, ou la chaîne "etu" ou "prof" pour ajouter tous les utilisateurs étudiants ou professeurs à la liste des destinataires
 * @param pdo $db Connexion à la base de données
 * @return void
*/
function addDestinataire($destinataire, $db) {
    if($destinataire == "etu" || $destinataire == "prof") {
        // Sélection des utilisateurs dont le rôle est soit 1 (étudiant), soit 2 (professeur)
        $selectEtuRequete = $db->prepare("SELECT * FROM utilisateur WHERE `role` = ?");
        $selectEtuRequete->execute(array("3"));
        if($destinataire == "etu") {
            // Sélection des utilisateurs étudiants (rôle = 1)
            $selectEtuRequete->execute(array("1"));
        } else {
            // Sélection des utilisateurs professeurs (rôle = 2)
            $selectEtuRequete->execute(array("2"));
        }
        // Récupération des lignes résultantes
        $selectEtu = $selectEtuRequete->fetchAll();
        // Pour chaque ligne, ajout de l'adresse email à la liste des destinataires si elle n'y est pas déjà présente
        foreach($selectEtu as $Etu) {
            if(!in_array($Etu['mail'], $_SESSION['destinataires'])) {
                array_push($_SESSION['destinataires'], $Etu['mail']);
            }
        }
        // Redirection vers la page message.php
        page("message.php");
    } else {
        // Si le paramètre $destinataire n'est pas "etu" ni "prof", ajout de la valeur à la liste des destinataires
        // si elle n'y est pas déjà présente
        if(!in_array($destinataire, $_SESSION['destinataires'])) {
            array_push($_SESSION['destinataires'], $destinataire);
            // Redirection vers la page message.php
            page("message.php");
        }
    }
}

/**
 * Fonction de retrait de destinataire
 * 
 * Cette fonction permet de retirer le dernier destinataire ajouté à la liste des destinataires de l'email
 * 
 * @version 1.0
 * @author Thomas Sandra <Thomas.Sandra@uphf.fr>
 * @return void
*/
function deleteDestinataire() {
    // Retire le dernier élément de l'array $_SESSION['destinataires']
    array_pop($_SESSION['destinataires']);

    // Redirige l'utilisateur vers la page message.php
    page("message.php");
}

/**
 * Fonction d'affichage des destinataires d'un mail
 * 
 * Cette fonction permet d'afficher la liste des destinataires d'un mail
 * 
 * @version 1.0
 * @author Thomas Sandra <Thomas.Sandra@uphf.fr>
 * @return void
*/
function afficheDestinataires() {
    // Pour chaque élément dans le tableau des destinataires de la session en cours
    foreach($_SESSION['destinataires'] as $d) {
        // Si la longueur de l'élément n'est pas égale à 1
        if(strlen($d) != 1) {
            // Afficher l'élément suivi de " || "
            echo $d . " || ";
        }
    } 
}

