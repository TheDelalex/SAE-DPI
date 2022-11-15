<?php 
/**
 * Page permettant au professeur de crée une simulation pour les étudiants
 * 
 * PHP version 8
 * 
 * @version 1.0
 * @author Thomas Sandra <thomas.sandra@uphf.fr>
 * @author Théo Vesque <theo.vesque@uphf.fr>
 * @author Anthony Williame <anthony.williame@uphf.fr>
 */
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="creerSimuCSS.css">
    <script src="functions.js"></script>
    <title>Créer Simulation</title>
</head>
<body>
    <?php include ('Banniere.html'); ?>
    <div class="container">
    <form method="POST">
            <input type="text" placeholder="Nom du Scenario" name="name" class="input_message">
            <input type="text" placeholder="Mot de Passe" name="acces" class="input_mdp">
            <textarea rows="4" cols="50" name="description" placeholder="Entrez votre description ..." class="input_description"></textarea>
            <div id="newQ">
                <!-- Ajout des nouvelles quesitons dans cette div-->
            </div>
        <div class="center">
            Non publié
            <label class="switch">
                <input type="checkbox" name="etat" value="on">
            <span></span>
            </label>Publié
        </div>
        <div class="container_button">
            <input type="submit" value="ajouter un dossier patient" class="button" name="addPatient">
            <input type="button" value="supprimer un dossier patient" class="button">
            <input type="submit" value="Quitter et Sauvegarder" name="back" class="button">
        </div>
        <div class="center">
            <input type="button" value="Ajouter une Question" name="addQ" class="button" onclick="addQuestion()">
            <input type="submit" value="Annuler" name="cancel" class="button">
        </div>
    </form>
    </div>
    <?php
    
    require("functions.php");
    session_start();
    
    if(isset($_POST['back'])){
        $mdp = $_POST['acces'];
        $name=$_POST['name'];
        $idC=$_SESSION['idUtil'];
        $desc=$_POST['description'];
        if($_POST['etat']=='on'){
            $etat=1;
        }
        else{
            $etat=0;
        }
        if ($name==null){
            $name="ScenarioSansNom";
        }
        addScenario($name, $mdp, $etat, $desc, $idC, $db);
        $sql_requete=$db->prepare("SELECT max(idScenario) FROM simulation");
        $sql_requete->execute();
        $idscenario=$sql_requete->fetch()[0];
        $ok = true;
        $j=0;
        while ($ok) {
            $question=$_POST["question".$j];
            if($question != NULL){
                addQuestions($j, $question, $idscenario, $db);
                $j=$j+1;
            }
            else {
                $ok = false;
            }
        
        header("Location: Simulation.php");
    }
    }

    if(isset($_POST['addPatient'])){
        addScenario($name, $mdp, $etat, $desc, $idC, $db);
        $sql_requete=$db->prepare("SELECT max(idScenario) FROM simulation");
        $sql_requete->execute();
        $idscenario=$sql_requete->fetch()[0];
        $ok = true;
        $j=0;
        while ($ok) {
            $question=$_POST["question".$j];
            if($question != NULL){
                addQuestions($j, $question, $idscenario, $db);
                $j=$j+1;
            }
            else {
                $ok = false;
            }
        header("Location: selectionDPI.php");
        
    }
    }

    if(isset($_POST['cancel'])){
        header("Location: Simulation.php"); 
    }


	?>
</body> 
</html>