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
error_reporting(E_ALL);
ini_set("display_errors", 1); 
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="UTF-8">
	<title>Diagramme de soins</title>
	<link rel="stylesheet" href="../visu/diagrammeSoins.css">
</head>
<body>

<?php 
	// Inclusion du fichier de bannière
	include('../visu/Banniere.html');

	// Inclusion du fichier de fonctions
	require('../fonctions/functions.php');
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
	// Si l'utilisateur est un professeur, ajout de l'historique dans la table historiquesoins
	if($_SESSION['role'] == 2) {
		echo "1";
		insertDPI("historiquesoins(soin, ipp, idScenario)", "(?,?,?)", array($_POST['histo'], $_SESSION['ipp'], $_SESSION['idScenario']), $db);
		echo "2";
	}
	// Sinon, si l'utilisateur est un étudiant, ajout de l'historique dans la table historiquesimu
	else {
		insertDPI("historiquesimu(soin, ipp, idScenario, idUtilisateur)", "(?,?,?)", array($_POST['histo'], $_SESSION['ipp'], $_SESSION['idScenario'], $_SESSION['idUtil']), $db);
	}
	// Redirection vers la page diagrammeSoins.php
	echo "3";
	page('diagrammeSoins.php');
} ?>

</body>
</html>