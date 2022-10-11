<!DOCTYPE html>
<html>
<head>
	<!-- 
*@author Nathan Lermigeaux
*@version 1.1
*modification de la construction des pages
	-->
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="website icon" href="UPHF_logo.png">
	<title>Simulation</title>
</head>
<body>
	<?php
	include 'Banniere.html';
	?>
	<h1>Simulation</h1>
	<?php 
	require("connexion_DB.php"); // importation de la base de données
	session_start(); // commencement de la session
	
	//affichage si l'utilisateur est un étudiant
	if($_SESSION['role'] == '1') {
		$selectSimulation = $db->prepare("SELECT * FROM simulation");
		$selectSimulation->execute();
		$simulation = $selectSimulation->fetchAll();
		?>

		<form>			
			<input type="submit" value="Lancer scénario">
		</form>	

		<?php
		foreach($simulation as $s) {
			echo "nom : " . $s['nom']; ?>
			<!--Les 3 boutons doivent être affiché pour chaque scénarios -->
		?>

		<form>
			<input type="hidden" name="id" value=<?php echo $s['idScenario'] ?> />
				<input type="submit" name="corriger" value="Corriger scénario">
				<input type="submit" name="modifier" value="Modifier scénario">
				<input type="submit" name="supprimer" value="Supprimer Scénario">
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
		<form>			
		<input type="submit" value="Créer scénario">
	</form>	<?php

		foreach($simulation as $s) {
			echo "nom : " . $s['nom']; ?>
			<!--Les 3 boutons doivent être affiché pour chaque scénarios -->
		?>


		<form>
			<input type="hidden" name="id" value=<?php echo $s['idScenario'] ?> />
				<input type="submit" name="corriger" value="Corriger scénario">
				<input type="submit" name="modifier" value="Modifier scénario">
				<input type="submit" name="supprimer" value="Supprimer Scénario">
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
	?>	

</body>
</html>