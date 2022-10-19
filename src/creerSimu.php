<?php
include 'Banniere.html';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="creerSimuCSS.css">
    <title>Document</title>
</head>
<body>
    <div class="container">
    <form method="POST">
            <input type="text" placeholder="Nom du Scenario" name="name" class="input_message">
            <input type="text" placeholder="Mot de Passe" name="acces" class="input_mdp">
            <textarea rows="4" cols="50" name="description" placeholder="Entrez votre description ..." class="input_description"></textarea>
        <div class="center">
            Privé
            <label class="switch">
                <input type="checkbox" name="etat" value="on">
            <span></span>
            </label>Public
        </div>
        <div class="container_button">
            <input type="button" value="créer un dossier patient" class="button">
            <input type="button" value="ajouter un dossier patient existant" class="button">
            <input type="button" value="supprimer un dossier patient" class="button">
            <input type="submit" value="Quitter et Sauvegarder" name="back" class="button">
        </div>
    </form>
    </div>
    <?php
    require("functions.php");
    
    if(isset($_POST['back'])){
        $mdp = $_POST['acces'];
        $name=$_POST['name'];
        if($_POST['etat']=='on'){
            $etat=1;
        }
        else{
            $etat=0;
        }
        if ($name==null){
            $name="ScenarioSansNom";
        }
        addScenario($name, $mdp, $etat, $db);
        header("Location: Simulation.php");
    }

	?>
</body> 
</html>