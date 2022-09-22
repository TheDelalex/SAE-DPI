<?php
require("connexion_DB.php");
session_start();

function checkConnection($mail, $password, $db): void
{
    $errorMessage = "";
    if($mail != null && $password != null) {
        $selectUser = $db->prepare("SELECT * FROM utilisateur where mail = ? and mdp = ?");
        $selectUser->execute(array($mail, $password));
        $userExist = $selectUser->rowCount();

        if($userExist == 1) {
            $userInfo = $selectUser->fetch();
            $_SESSION['idUtil'] = $userInfo['idUtil'];
            $_SESSION['prenom'] = $userInfo['prenom'];
            $_SESSION['nom'] = $userInfo['nom'];
            $_SESSION['role'] = $userInfo['role'];
            $_SESSION['mail'] = $userInfo['mail'];
            $_SESSION['mdp'] = $userInfo['mdp'];

            header('Location: accueil.php');
        } else {
            $errorMessage = "Veuillez vérifier votre email ou votre mot de passe.";
        }
    } else {
        $errorMessage = "Veuillez vérifier votre email ou votre mot de passe.";
    }
    echo $errorMessage;
}

function checkPassword($password, $confirmPassword) {
    return $password == $confirmPassword; //&& preg_match('/(?=.*[a-z])(?=.*[A-Z])(?=.*\d)', $password);
}

function checkEmail($mail,$db) {
    $selectMail = $db->prepare("SELECT * FROM utilisateur where mail = ?");
    $selectMail->execute(array($mail));
    $mailExist = $selectMail->rowCount();
    return $mailExist == 0;
}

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