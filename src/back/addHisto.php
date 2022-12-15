<?php
/**
 * Permet d'ajouter un historique de soins au patient
 * 
 * PHP version 8
 * 
 * @author Thomas Sandra <thomas.sandra@uphf.fr>
 * @version 1.0
 */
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
	include('../visu/Banniere.html');
	require('../fonctions/functions.php');
?>
<h1>Ajout d'un historique</h1>
<div class="ajout_colonne">
	<form method="POST">
		<input class="ajout_histo_input" type="text" placeholder="Entrez l'historique..." name="histo" />
		<br>
		<input class="bouton" type="submit" name="addHisto" value="Ajouter l'historique" />
	</form>
</div>

<?php 
//Ajouter un historique de soin pour le professeur (historiqueSoins) ou pour l'étudiant (historiquesimu)
if(isset($_POST['addHisto'])) {
	if($_SESSION['role'] == 2) {
		insertDPI("historiquesoins(soin, ipp, idScenario)", "(?,?,?)", array($_POST['histo'], $_SESSION['ipp'], $_SESSION['idScenario'], $_SESSION['idUtil']), $db);
	} else {
		insertDPI("historiquesimu(soin, ipp, idScenario, idUtilisateur)", "(?,?,?)", array($_POST['histo'], $_SESSION['ipp'], $_SESSION['idScenario']), $db);
	}
	header("Location: diagrammeSoins.php");
} ?>

</body>
</html>