<?php 
/**
 * Page permettant au professeur de crée une simulation pour les étudiants
 * 
 * PHP version 8
 * 
 * @version 1.0
 * @author Thomas Sandra <thomas.sandra@uphf.fr>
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
    <?php include ('Banniere.html');
    require("functions.php");
    require("connexion_DB.php");
    session_start();

    $scenarios = $db->prepare("SELECT * FROM simulation WHERE idScenario = ?");
    $scenarios->execute(array($_SESSION['idScenario']));
    $scenario = $scenarios->fetch();

    $afficheQuestion = $db->prepare("SELECT * FROM questions WHERE idScenario = ?");
    $afficheQuestion->execute(array($_SESSION['idScenario']));
    $questions = $afficheQuestion->fetchAll();
     ?>
    <div class="container">
    <form method="POST">
            <input type="text" placeholder="<?php echo $scenario['nom']; ?>"name="name" class="input_message">
            <input type="text" placeholder="<?php echo $scenario['cle']; ?>" name="acces" class="input_mdp">
            <textarea rows="4" cols="50" name="description" placeholder="<?php echo $scenario['description']; ?>" class="input_description"></textarea>
            <div id="newQ">
                <?php foreach($questions as $question): ?>
                	<input type="text" placeholder="<?php echo $question['Qscenario']; ?>" name="<?php echo $question['idQuestion']; ?>" />
                <?php endforeach; ?>
            </div>
        <div class="center">
            Non publié
            <label class="switch">
            	<?php if($scenario['etat'] == 0): ?>
                	<input type="checkbox" name="etat" value="on">
                <?php else: ?>
                	<input type="checkbox" name="etat" value="off">
                <?php endif; ?>
            <span></span>
            </label>Publié
        </div>
        <div class="container_button">
            <input type="button" value="créer un dossier patient" class="button">
            <input type="button" value="ajouter un dossier patient existant" class="button">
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
    	if($_POST['access'] == null) {
    		$mdp = $scenario['cle'];
    	}
        $mdp = $_POST['acces'];
        if($_POST['description'] == null) {
        	$desc=$scenario['description'];
        }
        $desc=$_POST['description'];
        if($_POST['etat']=='on'){
            $etat=1;
        }
        else{
            $etat=0;
        }
        if ($name==null){
            $name=$scenario['nom'];
        }
        $name=$_POST['name'];
        updateScenario($name, $mdp, $etat, $desc, $idC, $db);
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

    if(isset($_POST['cancel'])){
        header("Location: Simulation.php"); 
    }

	?>
</body> 
</html>