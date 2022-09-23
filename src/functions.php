<?php
/**
* Page contenant toutes les fonctions du site
* @version 1.5
* @author Thomas Sandra <Thomas.Sandra@uphf.fr>
*/
require("connexion_DB.php"); // importation de la base de données
session_start(); // commencement de la session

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
    $checkMajuscule = preg_match('@[A-Z]@', $password); //On vérifie si un caractère en maj entre a et z est present
    $checkMinuscule = preg_match('@[a-z]@', $password);
    $chiffre = preg_match('@[0-9]@', $password);

    if (!$checkMajuscule || !$checkMinuscule || !$chiffre || strlen($password) < 8 || $password != $confirmPassword) {
        return false;
    }
    else {
        return true;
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
    echo strpos($mail, "@");
    if ((strpos($mail, "@") !== false) && ($mailExist == 0)) {
        return true;     
    }
    return false;
}

/**
* fonction d'inscription utilisateur
* @version 2.0
* @author Thomas Sandra <Thomas.Sandra@uphf.fr>
*/
function inscription($surname, $name, $role, $mail, $password, $confirmPassword, $db): void
{
    $errorMessage = "";
    if ($surname != null && $name != null && $role != null && $mail != null && $password != null
        && $confirmPassword != null) {
        if (checkPassword($password, $confirmPassword) && checkEmail($mail, $db)) {
            $insertUser = $db->prepare("INSERT INTO utilisateur(prenom, nom, `role`, mail, mdp) VALUES (?,?,?,?,?)");
            $insertUser->execute(array($surname, $name, $role, $mail, $password));

            header("Location: connexion.php");
        } else {
            $errorMessage = "Une erreur est survenue. Faites attention à bien entrer les bonnes informations. N'oubliez
            pas de mettre au moins une majuscule, une minuscule et un chiffre";
        }
    } else {
        $errorMessage = "Une erreur est survenue. Faites attention à bien entrer les bonnes informations. N'oubliez pas
        de mettre au moins une majuscule, une minuscule et un chiffre";
    }
    echo $errorMessage;
}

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
?>
