<?php
require("functions.php");
require("connexion_DB.php");
session_start();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <title>Réinitialiser</title>
    <meta charset="UTF-8">
</head>
<body>
    <form method="post">
        <p>Nouveau mot de passe : </p><input type="password" name="mdp" placeholder="Entrez votre nouveau mot de passe">
        <p>Confirmer le nouveau mot de passe : </p><input type="password" name="confirm_mdp" placeholder="Confirmez votre nouveau mot de passe"><br>
        <input type="submit" name="submit" value="Changer le mot de passe" />
    </form>

<?php 
if(isset($_POST['submit'])) {
    if($_POST['mdp'] != null && $_POST['confirm_mdp'] != null) {
        updatePassword($db, $_POST['mdp'], $_POST['confirm_mdp']);
    } else {
        echo "Veuillez entrez votre mot de passe et la confirmation de celui-ci.";
    }
}
?>