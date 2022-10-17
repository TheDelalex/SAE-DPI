<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Document</title>
</head>
<body>
    <form method="POST">
        <input type="text" placeholder="Nom du Scenario" name="name">
        <input type="text" placeholder="Mot de Passe" name="acces">
        <input type="button" value="créer un dossier patient">
        <input type="button" value="ajouter un dossier patient existant">
        <input type="button" value="supprimer un dossier patient">
        <input type="submit" value="retour" name="back">
        <input type="submit" value="sauvegarder" name="save">
        <input type="submit" value="publier scenario" name="publier">
    </form>

    <?php

	if(isset($_POST['back'])){
        //permet de revenir a la liste des scenarios
		header("Location: Simulation.php");
	}

    if(isset($_POST['publier'])){
        //permet l'acces au scénarios aux etudiants et renvoi le professeur vers la liste de scénarios
        $mdp = $_POST['acces'];
        $name=$_POST['name'];
        $etat=1;
        if ($name!=null){
            addScenario($name, $mdp, $etat, $db);
        }
        header("Location: Simulation.php");
    }

    if(isset($_POST['save'])){
        //permet l'acces au scénarios aux etudiants et renvoi le professeur vers la liste de scénarios
        $mdp = $_POST['acces'];
        $name=$_POST['name'];
        $etat=0;
        if ($name!=null){
            addScenario($name, $mdp, $etat, $db);
        }
        header("Location: Simulation.php");
    }
	?>
</body>
</html>