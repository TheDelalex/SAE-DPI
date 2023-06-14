<?php

// Inclure les fonctions


error_reporting(E_ALL);
ini_set("display_errors", 1);

if(session_cache_expire() == 0) {
    session_destroy();
}

require_once("../Controler/functions.php");
require_once("../Model/functions.php");


function userConnectedInscription() {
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
function pageInscription($name){
    // On affiche un script qui redirige vers la page spécifiée
    echo "<script type='text/javascript'>document.location.replace('" . $name . "');</script>";
}




// Vérifie si le formulaire a été soumis

function VerifFormulaireInscription($role2, $name2, $prenom2, $email2, $password2, $confirmPassword2, $profcode2, $db) {
        // Si le rôle sélectionné est "étudiant" ou le rôle sélectionné est "professeur" et que le champ "Prof'Code" est correct
        if($role2== "1" || ($role2 == "2" && $profcode2 == '589203')){
            // Conversion du rôle en entier
            $role = intval($role2);
            // Sanitation des données du nom et du prénom
            $name = htmlspecialchars($name2);
            $surname = htmlspecialchars($prenom2);
            // Sanitation de l'adresse email
            $mail = htmlspecialchars($email2);
            // Récupération du mot de passe et de la confirmation du mot de passe
            $password = $password2;
            $confirmPassword = $confirmPassword2;
            // Appel de la fonction pour demander la validation de l'inscription
            demanderValidation($surname, $name, $role, $mail, $password, $confirmPassword, $db);
        }
    }



//Ajoute l'user dans la BDD quand l'admin valide son inscription 
function insertUserAdminValide($surname, $name, $role, $mail, $password, $db) {
    $insertUser = $db->prepare("INSERT INTO checkutilisateur(prenom, nom, `role`, mail, mdp) VALUES (?,?,?,?,?)");
    $insertUser->execute(array($surname, $name, $role, $mail, $password));
    echo "1";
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
            $password = sha1($password);
            $confirmPassword = sha1($confirmPassword);
            // On insère les informations de l'utilisateur dans la table checkUtilisateur de la base de données
            
            
            insertUserAdminValide($surname, $name, $role, $mail, $password, $db);

            // On redirige l'utilisateur vers la page de connexion
            pageInscription("connexion.php");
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




require_once("../View/inscription.php");
