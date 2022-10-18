<!DOCTYPE html>
<html>
<head>
	<!-- 
*@author Nathan Lermigeaux
*@author WILLIAME Anthony
*@version 1.1
*modification de la construction des pages
*Ajout de modification pour le css
	-->
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="website icon" href="UPHF_logo.png">
	<link rel="stylesheet" href="Simulation.css">
	<title>Simulation</title>
</head>
<body>
	<?php
	include 'Banniere.html';
	?>
	<h1>Simulation</h1>
	<?php 
	require("functions.php");
	require("connexion_DB.php"); // importation de la base de données
	session_start(); // commencement de la session
	error_reporting(E_ALL);
	ini_set("display_errors", 1);
	
	//affichage si l'utilisateur est un étudiant
	if($_SESSION['role'] == '1') {
		$selectSimulation = $db->prepare("SELECT * FROM simulation");
		$selectSimulation->execute();
		$simulation = $selectSimulation->fetchAll();
		?>

		<?php
		foreach($simulation as $s) {
			echo "nom : " . $s['nom']; ?>
			<!--Les 3 boutons doivent être affiché pour chaque scénarios -->

		<form>
			<input type="hidden" name="id" value=<?php echo $s['idScenario'] ?> />
			<input type="submit" value="Lancer scénario">
		</form>
	<?php } 
		
	} 

	if(isset($_POST['corriger'])) {
		$_SESSION['idScenario'] = $_POST['id'];
		header("Location: correction.php");
	}

	if(isset($_POST['modifier'])) {
		$_SESSION['idScenario'] = $_POST['id'];
		header("Location: modification.php");
	}



	//affichage si l'utilisateur est un enseignant
	if($_SESSION['role'] == '2') {
		$selectSimulation = $db->prepare("SELECT * FROM simulation");
		$selectSimulation->execute();
		$simulation = $selectSimulation->fetchAll();

		?>
		<div class="create_scenario">
		<form method='POST'>			
		<input type="submit" name='creer' value="Créer scénario" class="button">
	</form>	
	</div>
	<br><br> <!--Mets de l'espace entre le bouton "crée scénario" et les scénarios-->

	<div class="flexbox-container">
        <!--Le nom des scénarios-->
        <?php
        foreach($simulation as $s) {
        echo "<div class='item'> <p>" . $s['nom'] . "</p>"; 
        ?>

        <!--Les 3 boutons doivent être affiché pour chaque scénarios -->
        <div class="container_button">
            <form>
                <input type="hidden" name="id" value=<?php echo $s['idScenario'] ?> />
                <input type="submit" name="corriger" value="Corriger" class="button">
                <input type="submit" name="modifier" value="Modifier" class="button">
                <input type="submit" name="supprimer" value="Supprimer" class="button">
            </form>
        </div>
		<br><br> <!--Mets de l'espace entre les items flexbox-->
		</div>
		<?php }?> <!--Ne laisse pas le temps à la flexbox de se fermer-->
    </div>
    
	<div class="flexbox-container">
		<?php
		foreach($simulation as $s) {
			echo "<div class='item'>" . $s['nom']; 
		?>
		<!--Les 3 boutons doivent être affiché pour chaque scénarios -->
		<div class="container_button">
			<form method='POST'>
				<input type="hidden" name="id" value=<?php echo $s['idScenario'] ?> />
				<input type="submit" name="corriger" value="Corriger" class="button">
				<input type="submit" name="modifier" value="Modifier" class="button">
				<input type="submit" name="supprimer" value="Supprimer" class="button">
			</form>
		</div>
	</div>
	<?php } ?>
</div>

	<?php 
	} 

	if(isset($_POST['creer'])) {
		header("Location: creerSimu.php");
	}

	if(isset($_POST['corriger'])) {
		$_SESSION['idScenario'] = $_POST['id'];
		header("Location: correction.php");
	}

	if(isset($_POST['modifier'])) {
		$_SESSION['idScenario'] = $_POST['id'];
		header("Location: modification.php");
	}
	
	if(isset($_POST['supprimer'])) {
		$id=$_POST['id'];
		deleteSimu($id,$db);
		header("Location: Simulation.php");
	}
	?>	

</body>
</html>