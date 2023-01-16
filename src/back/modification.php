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
    <link rel="stylesheet" href="../visu/creerSimuCSS.css">
    <script src="../fonctions/functions.js"></script>
    <title>Modifier Simulation</title>
</head>
<body>
    <?php include ('../visu/Banniere.html');
    require("../fonctions/connexion_DB.php");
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
            <input type="text" placeholder="Nom du scenario" name="name" <?php echo $scenario['nom'] == null ? "" : "value = ".$scenario['nom']; ?> class="input_message">
            <input type="text" placeholder="Clé" name="acces" <?php echo $scenario['cle'] == null ? "" : "value = ".$scenario['cle']; ?> class="input_mdp">
            <textarea rows="4" cols="50" name="description" placeholder="Entrez votre description ..." <?php echo $scenario['description'] == null ? "" : "value = ".$scenario['description']; ?> class="input_description"></textarea>
            <div id="newQ">
               	<?php foreach($questions as $question): ?>
               		<input type="hidden" name="idQuestion" value=<?php echo $question['idQuestion']; ?> />
               		<input type="text" placeholder="Entrez votre question..." name=<?php echo "aquestion" . $question['idQuestion']; ?> <?php echo $scenario['Qscenario'] == null ? "" : "value = ".$scenario['Qscenario']; ?> />
               		<input type="submit" name="supprimerQuestion" value="Supprimer la question" /><br>
                <?php endforeach; ?>
            </div>
        <div class="center">
            <label class="switch">
            	<?php if($scenario['etat'] == 0): ?>
                	<input type="checkbox" name="etat" value="on">
                <?php else: ?>
                	<input type="checkbox" name="etat" value="off" checked>
                <?php endif; ?>
            <span></span>
            </label>
            <p>Publier ?</p>
        </div>
        <div class="container_button">
            <!--<input type="submit" value="ajouter un dossier patient" class="button" name="addPatient">
            <input type="button" value="supprimer un dossier patient" class="button">-->
            <input type="submit" value="Accéder aux dossiers patient" class="button" name="submit">
            <input type="submit" value="Quitter et Sauvegarder" name="back" class="button">
        </div>
        <div class="center">
            <input type="button" value="Ajouter une Question" name="addQ" class="button" onclick="addQuestion()">
            <input type="submit" value="Annuler" name="cancel" class="button">
        </div>
    </form>
    </div>
    <?php
    
    require("../fonctions/functions.php");
    session_start();

    if(isset($_POST['supprimerQuestion'])) {
    	$query = $db->prepare("DELETE FROM questions WHERE idQuestion = ? AND idScenario = ?");
    	$query->execute(array($_POST['idQuestion'], $_SESSION['idScenario']));

        $mdp = $_POST['acces'];
        if($_POST['access'] == null) {
            $mdp = $scenario['cle'];
        }
        $desc=$_POST['description'];
        if($_POST['description'] == null) {
            $desc=$scenario['description'];
        }
        if($_POST['etat']=='on'){
            $etat=1;
        }
        else{
            $etat=0;
        }
        $name=$_POST['name'];
        if ($name==null){
            $name=$scenario['nom'];
        }
        updateScenario($name, $mdp, $etat, $desc, $db);
        $idscenario=$_SESSION['idScenario'];
        $ok = true;
        foreach($questions as $question) {
            $j=$question['idQuestion'];
            $q = $_POST['aquestion'.$j];
            if($q != null) {
                updateQuestions($j, $q, $idscenario, $db);
            }
        }
        $j = 0;
        while ($ok) {
            $question=$_POST["question".$j];
            if($question != NULL){
                addQuestions($question, $idscenario, $db);
                $j=$j+1;
            } else {
                $ok = false;
            }
        }
        header("Location: modification.php");
    }
    
    if(isset($_POST['back'])){
    	$mdp = $_POST['acces'];
    	if($_POST['access'] == null) {
    		$mdp = $scenario['cle'];
    	}
		$desc=$_POST['description'];
        if($_POST['description'] == null) {
        	$desc=$scenario['description'];
        }
        if($_POST['etat']=='on'){
            $etat=1;
        }
        else{
            $etat=0;
        }
        $name=$_POST['name'];
        if ($name==null){
            $name=$scenario['nom'];
        }
        updateScenario($name, $mdp, $etat, $desc, $db);
        $idscenario=$_SESSION['idScenario'];
        $ok = true;
        foreach($questions as $question) {
            $j=$question['idQuestion'];
            $q = $_POST['aquestion'.$j];
            if($q != null) {
                updateQuestions($j, $q, $idscenario, $db);
            }
        }
        $j = 0;
        while ($ok) {
            $question=$_POST["question".$j];
            if($question != NULL){
                addQuestions($question, $idscenario, $db);
                $j=$j+1;
            } else {
                $ok = false;
            }
        }	
        $str = "Modification du scénario : " . $_SESSION['idScenario'];
        insertLOG(array($_SESSION['idUtil'], $str), $db);
        header("Location: Simulation.php");
    }

    if(isset($_POST['submit'])){
        header("Location: selectionDPI.php");
        
    }

    if(isset($_POST['cancel'])){
        header("Location: Simulation.php"); 
    }

	?>
</body> 
</html>
