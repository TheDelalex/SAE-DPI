<?php
require("../Model/connexion_DB.php");
require("../Model/functions.php");
require("functions.php");

$utilisateurs = select("*", "checkutilisateur", true, $db);

function validerUtilisateur($id, $db) {
    $mail = selectWhere("*", "checkutilisateur", "id = ?", array($id), false, $db);
    $user = selectWhere("*", "checkutilisateur", "mail = ?", array($mail['mail']), false, $db);
    sinscrire($user['prenom'], $user['nom'], $user['role'], $mail['mail'], $user['mdp'], $db);
    $message = "Votre inscription a été accepté. Veuillez vous connecter grâce à l'adresse suivante : http://localhost/SAE-DPI/src/MVC_Connexion/Controler/connexion.php";
    sendMailAtPerson($mail['mail'], $message, "Inscription accepté");
    deleteWhere("checkutilisateur", "mail = ?", array($mail['mail']), $db);
    page("Valider.php");
}

function effacerUtilisateur($id, $db) {
    $mail = selectWhere("*", "checkutilisateur", "id = ?", array($id), false, $db);
    deleteWhere("checkutilisateur", "mail = ?", array($mail['mail']), $db);
    $message = "Votre inscription n'est pas légitime et a donc été refusé.";
    sendMailAtPerson($mail['mail'], $message, "Refus d'inscription");
    page("Valider.php");
}

function resetIns($db) {
    deleteWhere("utilisateur", "`role` = ?", array(1), $db);
}

require("../View/Valider.php");