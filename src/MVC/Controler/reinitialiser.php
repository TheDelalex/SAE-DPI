<?php

// Inclure les fonctions
require_once("../Model/connexion_DB.php");
require_once("../Model/functions.php");
require("functions.php");

error_reporting(E_ALL);
ini_set("display_errors", 1);

function sendReinitialisationMail($mail,$db) {
    // Vérifie si l'adresse mail est enregistrée dans la base de données
    if(checkEmail($mail, $db) == false) {
        // Si l'adresse mail est enregistrée, envoie un email avec un lien de réinitialisation de mot de passe à l'utilisateur
        $message = "Si vous voulez réinitialiser votre mot de passe, merci de suivre ce lien : http://localhost/SAE-DPI/src/MVC/Controler/reinitialisation.php.\nSi vous n'êtes pas à l'origine de la demande, prévenez le support technique.";
        $subject = "Réinitialisation du mot de passe";
        sendMailAtPerson($mail, $message, $subject);

        insertInto("mailtemp(mail)", "(?)", array($mail), $db);

        // Redirige l'utilisateur vers la page de connexion
        page("connexion.php");
    } else {
        // Si l'adresse mail n'est pas enregistrée, affiche un message d'erreur
        echo "Compte inexistant.";
    }
}

if(isset($_POST['submit'])) {
    if($_POST['email'] != null) {
        sendReinitialisationMail($_POST['email'],$db);
    } else {
        echo "Réessayez en entrant votre email !";
    }
}

require_once("../View/reinitialiser.php");

?>