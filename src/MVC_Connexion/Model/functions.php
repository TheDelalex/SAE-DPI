<?php

session_start();

error_reporting(E_ALL);
ini_set("display_errors", 1);


/**
* Vérifie que les données saisies lors de la connexion existent dans la base de données
* 
* @version 3.0
* @author Thomas Sandra <Thomas.Sandra@uphf.fr>
* @author Alexandre Delloue <alexandre.delloue@uphf.fr>
* 
* @param string $mail Adresse mail à vérifier
* @param pdo $db Connexion à la base de données
* @return boolean Un booléen confirmant la non-existence d'un mail dans la base de données et sa validité
*/
function checkConnection_RequeteUserExist($mail, $password, $db) {
     // Sélection des utilisateurs correspondant au mail et au mot de passe
     $selectUser = $db->prepare("SELECT * FROM utilisateur where mail = ? and mdp = ?");
     $selectUser->execute(array($mail, $password));
     // Vérification de l'existence de l'utilisateur dans la base de données
     $userExist = $selectUser->rowCount();

     return $userExist;
}



/**
* Récupère les données de l'utilisateur en question lors de la connexion
* 
* @version 3.0
* @author Thomas Sandra <Thomas.Sandra@uphf.fr>
* @author Alexandre Delloue <alexandre.delloue@uphf.fr>
* 
* @param string $mail Adresse mail à vérifier
* @param pdo $db Connexion à la base de données
* @return boolean Un booléen confirmant la non-existence d'un mail dans la base de données et sa validité
*/
function checkConnection_RequeteSelectUser($mail, $password, $db) {
    // Sélection des utilisateurs correspondant au mail et au mot de passe
    $selectUser = $db->prepare("SELECT * FROM utilisateur where mail = ? and mdp = ?");
    $selectUser->execute(array($mail, $password));
    // Select l'user
    $userInfo = $selectUser->fetch();
    echo $userInfo[0];

    return $userInfo;
}







function CheckEmail_mailExist($mail, $db) {
     // Préparation de la requête SQL pour sélectionner tous les utilisateurs ayant l'email spécifié
     $selectMail = $db->prepare("SELECT * FROM utilisateur where mail = ?");
     // Exécution de la requête avec l'email en paramètre
     $selectMail->execute(array($mail));
     // Récupération du nombre de lignes retournées par la requête
     $mailExist = $selectMail->rowCount();

    return $mailExist;
}






/**
* Fonction d'inscription utilisateur
* @version 4.0
* @author Thomas Sandra <Thomas.Sandra@uphf.fr>
* @author Alexandre Delloue <alexandre.delloue@uphf.fr>
* 
* @param string $surname Prénom de l'utilisateur qui s'inscrit
* @param string $name Nom de l'utilisateur qui s'inscrit
* @param int $role Rôle de l'utilisateur (étudiant = 1, professeur = 2)
* @param string $mail Mail de l'utilisateur
* @param string $password Mot de passe de l'utilisateur
* @param string $confirmPassword Confirmation du mot de passe de l'utilisateur
* @param pdo $db Base de données
* 
* @return void
*/
function sinscrire($surname, $name, $role, $mail, $password, $db): void
{
    // Préparation de la requête d'insertion d'un nouvel utilisateur dans la base de données
    $insertUser = $db->prepare("INSERT INTO utilisateur(prenom, nom, `role`, mail, mdp) VALUES (?,?,?,?,?)");

    // Exécution de la requête avec les valeurs passées en paramètre
    $insertUser->execute(array($surname, $name, $role, $mail, $password));
}






//Ajoute l'user dans la BDD quand l'admin valide son inscription 
function insertUserAdminValide($surname, $name, $role, $mail, $password, $db) {
    $insertUser = $db->prepare("INSERT INTO checkUtilisateur(prenom, nom, `role`, mail, mdp) VALUES (?,?,?,?,?)");
    $insertUser->execute(array($surname, $name, $role, $mail, $password));
}




//Ajoute dans les log 
function insertLOG($values, $db){
    $sql=$db->prepare("INSERT INTO log(idUtil, actions) VALUES (?,?)");
    $sql->execute($values);
}