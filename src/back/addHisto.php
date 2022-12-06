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
</head>
<body>

<?php 
	include('../visu/Banniere.html');
	require('../fonctions/functions.php');
?>

<form method="POST">
	<input type="text" placeholder="Entrez l'historique..." name="histo" />
	<input type="submit" name="addHisto" value="Ajouter l'historique" />
</form>

<?php 
//Ajouter un historique de soin pour le professeur (historiqueSoins) ou pour l'étudiant (historiquesimu)
if(isset($_POST['addHisto'])) {
	if($_SESSION['role'] == 2) {
		insertDPI("historiquesoins(soin, ipp, idScenario)", "(?,?,?)", array($_POST['histo'], $_SESSION['ipp'], $_SESSION['idScenario'], $_SESSION['idUtil']));
	} else {
		insertDPI("historiquesimu(soin, ipp, idScenario, idUtilisateur)", "(?,?,?)", array($_POST['histo'], $_SESSION['ipp'], $_SESSION['idScenario']));
	}
	header("Location: diagrammeSoins.php");
} ?>

</body>
</html>