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
    <link rel="stylesheet" href="reinitialisation.css">
</head>
<body>
    <div class="container main">
        <form method="post">
            <p>Nouveau mot de passe : </p>
            <input type="password" name="mdp" placeholder="Entrez votre nouveau mot de passe">
            <p>Confirmer le  mot de passe : </p>
            <input type="password" name="confirm_mdp" placeholder="Confirmez le mot de passe" class="confirmation"><br>
            <input type="submit" name="submit" value="reinitialiser" class="button"/>
        </form>
    </div>
<?php 
if(isset($_POST['submit'])) {
    if($_POST['mdp'] != null && $_POST['confirm_mdp'] != null) {
        updatePassword($db, $_POST['mdp'], $_POST['confirm_mdp']);
    } else {
        echo "Veuillez entrez votre mot de passe et la confirmation de celui-ci.";
    }
}
?>