<?php
require("../Model/connexion_DB.php");
require("../Model/functions.php");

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
        
        checkConnection_RequeteSelectUser($mail, $password, $db);
        $userExist = checkConnection_RequeteSelectUser($mail, $password, $db);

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
            page('accueil.php');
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