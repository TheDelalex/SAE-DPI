<?php

// Inclure les fonctions
require_once("../Model/connexion_DB.php");
require_once("../Model/functions.php");

error_reporting(E_ALL);
ini_set("display_errors", 1);

if(session_cache_expire() == 0) {
    session_destroy();
}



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
