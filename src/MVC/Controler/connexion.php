<?php

// Inclure les fonctions
require_once("../Model/connexion_DB.php");
require_once("../Model/functions.php");
require("functions.php");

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
    // Si le mail et le mot de passe sont renseignés
    if($mail != null && $password != null) {
        
        $userExist = selectRowCount("*", "utilisateur", "mail = ? AND mdp = ?", array($mail, $password), $db);

        // Si l'utilisateur existe
        if($userExist == 1) {
            // Récupération des informations de l'utilisateur
            $userInfo = selectWhere("*", "utilisateur", "mail = ? AND mdp = ?", array($mail, $password), false, $db);
            // Enregistrement des informations de l'utilisateur dans la session en cours
            $_SESSION['idUtil'] = $userInfo['idUtil'];
            $_SESSION['prenom'] = $userInfo['prenom'];
            $_SESSION['nom'] = $userInfo['nom'];
            $_SESSION['role'] = $userInfo['role'];
            

            //ajout dans les logs la connexion
            insertInto("log(idUtil, actions)", "(?, ?)", array($_SESSION['idUtil'], "Connexion"), $db);

            // Redirection vers la page d'accueil du site
            page('../Controler/accueil.php');
        }
    }
    // Affichage du message d'erreur
    echo "Veuillez vérifier votre email ou votre mot de passe.";
}

if(isset($_POST['connexion'])) {
    // Récupérer les données du formulaire
    $mail = htmlspecialchars($_POST['email']);
    $password = sha1($_POST['mdp']);
    // Vérifier les informations de connexion
    checkConnection($mail, $password, $db);
}

if(isset($_POST['reinitialiser'])) {
    page("reinitialiser.php");
}


if(isset($_POST['inscription'])) {
    page("inscription.php");
}

require_once("../View/connexion.php");

?>