<?php

// Inclure les fonctions
require_once("../Model/connexion_DB.php");
require_once("../Model/functions.php");
require("functions.php");

/**
* Fonction de changement de mot de passe
* @version 2.1
* @author Nathan LERMIGEAUX <nathan.lermigeaux@uphf.fr>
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
        $mailes = select("mail", "mailtemp", true, $db);

        foreach($mailes as $truc) {
            $ema = $truc['mail'];
        }
      
        // Met à jour le mot de passe de l'utilisateur avec l'adresse email récupérée
        $motdepasse = sha1($mdp);
        updateWhere("utilisateur", "mdp = ?", "mail = ?", array($motdepasse, $ema), $db);

        // Supprime l'adresse email de la table mailtemp
        deleteWhere("mailtemp", "mail = ?", array($ema), $db);

        // Redirige l'utilisateur vers la page de connexion
        page("connexion.php");
    } else {
        // Affiche un message d'erreur si le mot de passe et la confirmation ne correspondent pas
        echo "Mot de passe invalide.";
    }
}

if(isset($_POST['submit'])) {
    if($_POST['mdp'] != null && $_POST['confirm_mdp'] != null) {
        updatePassword($db, $_POST['mdp'], $_POST['confirm_mdp']);
    } else {
        echo "Veuillez entrer votre mot de passe et la confirmation de celui-ci.";
    }
}

require_once("../View/reinitialisation.php");