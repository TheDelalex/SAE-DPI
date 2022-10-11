<!DOCTYPE html>
<html lang="fr">
<?php require('connexion_DB'); ?>
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="POST">
        <input type="text" placeholder="Nom du Scenario" name="nom">
        <input type="text" placeholder="Mot de Passe" name="acces">
        <input type="button" value="créer un dossier patient">
        <input type="button" value="ajouter un dossier patient existant">
        <input type="button" value="supprimer un dossier patient">
        <input type="submit" value="retour" name="back">
        <input type="button" value="sauvegarder" name="save">
        <input type="submit" value="publier scenario" name="publier">
    </form>

    <?php
	if(isset($_POST['back'])){
        //permet de revenir a la liste des scenarios
		header("Location: Simulation.php");
	}

    if(isset($_POST['publier'])){
        //permet l'acces au scénarios aux etudiants et renvoi le professeur vers la liste de scénarios
        if(isset($_POST['acces'])){
            
        }
        header("Location: Simulation.php");
    }
	?>
</body>
</html>