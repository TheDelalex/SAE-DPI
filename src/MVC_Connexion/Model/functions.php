<?php

session_start();

error_reporting(E_ALL);
ini_set("display_errors", 1);


/**
* Vérifie que les données saisies lors de la connexion existent dans la base de données
* 
* @insertUserAdminValidesion 3.0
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
    $insertUser = $db->prepare("INSERT INTO checkutilisateur(prenom, nom, `role`, mail, mdp) VALUES (?,?,?,?,?)");
    $insertUser->execute(array($surname, $name, $role, $mail, $password));
    echo "1";
  }




//Ajoute dans les log 
function insertLOG($values, $db){
    $sql=$db->prepare("INSERT INTO log(idUtil, actions) VALUES (?,?)");
    $sql->execute($values);
}





 // Enregistre l'adresse mail dans la table mailtemp de la base de données
 function insertMailTemp($mail, $db) {
    $setMail = $db->prepare("INSERT INTO mailtemp(mail) VALUES (?)");
    $setMail->execute(array($mail));
 }





  // Récupère l'adresse email de la table mailtemp
function selectMaileTemp($db) { 
  $selectMaile = $db->prepare("SELECT mail FROM mailtemp");
  $selectMaile->execute();
  $mailes = $selectMaile->fetchAll();

  return $mailes;
}




  // Met à jour le mot de passe de l'utilisateur avec l'adresse email récupérée
function updatePasswordUser($ema, $db) {
  $updatePassword = $db->prepare("UPDATE utilisateur SET mdp = ? WHERE mail = ?");
  $motdepasse = sha1($_POST['mdp']);
  $updatePassword->execute(array($motdepasse,$ema));
}




 // Supprime l'adresse email de la table mailtemp
function deletaEmailTemp($ema, $db) {
 $deleteMail = $db->prepare("DELETE FROM mailtemp WHERE mail = ?");
 $deleteMail->execute(array($ema));
}