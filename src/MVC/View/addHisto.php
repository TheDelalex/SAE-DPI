<?php
/**
 * Permet d'ajouter un historique de soins au patient
 * 
 * PHP version 8
 * 
 * @author Thomas Sandra <thomas.sandra@uphf.fr>
 * @version 1.0
 */

// Déclaration de la page HTML
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="UTF-8">
	<title>Diagramme de soins</title>
	<link rel="stylesheet" href="../View/diagrammeSoins.css">
</head>
<body>

<?php 
	// Inclusion du fichier de bannière
	include('../View/BanniereDPI.html');
?>
<h1>Ajout d'un historique</h1>

<!-- Formulaire pour ajouter un historique de soins -->
<div class="ajout_colonne">
	<form method="POST">
		<input class="ajout_histo_input" type="text" placeholder="Entrez l'historique..." name="histo" />
		<br>
		<input class="bouton" type="submit" name="addHisto" value="Ajouter l'historique" />
	</form>
</div>

<?php 
// Ajout de l'historique de soin au patient
if(isset($_POST['addHisto'])) {
	addHisto($_POST['histo'], 'diagrammeSoins.php', $db);
} ?>

</body>
</html>