<?php
/**
 * Permet à l'administrateur de vérifier les inscriptions et de les valider
 * 
 * PHP version 8
 * 
 * @version 1.0
 * @author Thomas Sandra <thomas.sandra@uphf.fr>
 */

// inclure les fichiers nécessaires
require("../Model/connexion_DB.php");
require("../Model/functions.php");
require("functions.php");

// récupérer tous les utilisateurs de la table checkutilisateur
$utilisateurs = select("*", "checkutilisateur", true, $db);

// fonction pour valider un utilisateur
function validerUtilisateur($id, $db) {
    // sélectionner l'utilisateur à partir de son ID
    $mail = selectWhere("*", "checkutilisateur", "id = ?", array($id), false, $db);
    // sélectionner l'utilisateur ç partir de son adresse email
    $user = selectWhere("*", "checkutilisateur", "mail = ?", array($mail['mail']), false, $db);
    // inscrire l'utilisateur dans la base de données
    sinscrire($user['prenom'], $user['nom'], $user['role'], $mail['mail'], $user['mdp'], $db);
    // envoyer un email pour informer l'utilisateur que son inscription a été acceptée
    $message = "Votre inscription a été accepté. Veuillez vous connecter grâce à l'adresse suivante : http://localhost/SAE-DPI/src/MVC_Connexion/Controler/connexion.php";
    sendMailAtPerson($mail['mail'], $message, "Inscription accepté");
    // supprimer l'utilisateur de la table checkutilisateur
    deleteWhere("checkutilisateur", "mail = ?", array($mail['mail']), $db);
    // rediriger l'utilisateur vers la page de validation
    page("Valider.php");
}

// fonction pour effacer un utilisateur
function effacerUtilisateur($id, $db) {
    // sélectionner l'utilisateur à partir de son ID
    $mail = selectWhere("*", "checkutilisateur", "id = ?", array($id), false, $db);
    // supprimer l'utilisateur de la table checkutilisateur
    deleteWhere("checkutilisateur", "mail = ?", array($mail['mail']), $db);
    // envoyer un email pour informer l'utilisateur que son inscription a été refusée
    $message = "Votre inscription n'est pas légitime et a donc été refusé.";
    sendMailAtPerson($mail['mail'], $message, "Refus d'inscription");
    // rediriger l'utilisateur vers la page de validation
    page("Valider.php");
}

// fonction pour réinitialiser les inscriptions
function resetIns($db) {
    // supprimer tous les utilisateurs ayant le rôlle 1 de la table utilisateur
    deleteWhere("utilisateur", "`role` = ?", array(1), $db);
}

// inclure le fichier de vue Valider.php
require("../View/Valider.php");
?>