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
		?>
		<form>
			<input type="submit" value="Lancer scénario">
		</form>
	<?php } 


	//affichage si l'utilisateur est un enseignant
	if($_SESSION['role'] == '2') {
		?>
		<form method="POST">
			<input type="submit" value="Créer scénario" name="creer">
			<!--Les 3 boutons doivent être affiché pour chaque scénarios -->
			<input type="submit" value="Corriger scénario">
			<input type="submit" value="Modifier scénario">
			<input type="submit" value="Supprimer Scénario">
		</form>
	<?php } 
	
	if(isset($_POST['creer'])){
		header("Location: creerSimu.php");
	}
	?>

</body>
</html>