<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="creerSimuCSS.css">
    <title>Document</title>
</head>
<body>
    <form method="POST">
        <input type="text" placeholder="Nom du Scenario" name="name">
        <input type="text" placeholder="Mot de Passe" name="acces">
        <input type="text" placeholder="Description" name="description">
        <input type="button" value="créer un dossier patient">
        <input type="button" value="ajouter un dossier patient existant">
        <input type="button" value="supprimer un dossier patient">
        <input type="submit" value="Quitter et Sauvegarder" name="back">
        Privé
        <label class="switch">
            <input type="checkbox" name="etat">
            <span></span>
        </label>Public
    </form>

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