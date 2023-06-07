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
	<link rel="stylesheet" href="../View/CSS/diagrammeSoins.css">
</head>
<body>

<?php 
	// Inclusion du fichier de bannière
	include('../View/Banniere.html');

	// Inclusion du fichier de fonctions
	require_once('../Model/fonction.php');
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
		insertDPI("historiquesoins(soin, ipp, idScenario)", "(?,?,?)", array($_POST['histo'], $_SESSION['ipp'], $_SESSION['idScenario']), $db);
	}
	// Sinon, si l'utilisateur est un étudiant, ajout de l'historique dans la table historiquesimu
	else {
		insertDPI("historiquesimu(soin, ipp, idScenario, idUtilisateur)", "(?,?,?,?)", array($_POST['histo'], $_SESSION['ipp'], $_SESSION['idScenario'], $_SESSION['idUtil']), $db);
	}
	// Redirection vers la page diagrammeSoins.php
	page('diagrammeSoins.php');
} ?>

</body>
</html>