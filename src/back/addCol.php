<?php
/**
 * Enfant de diagrammeSoins.php, permet d'ajouter une colonne au tableau et de déterminer les heures de celles-ci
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
	error_reporting(E_ALL);
	ini_set("display_errors", 1);
?>

<h1>Ajout de colonne</h1>

<div class="ajout_colonne">
	<form method="POST">
		<p>Entrez l'heure n°
			<?php echo $_SESSION['i']; ?> ou n'entrez rien pour garder l'heure par défaut : <input type="text"
				placeholder=<?php echo $_SESSION['heure']; ?> name="heure"><br>
			<input class="bouton" type="submit" name="submit" value="Enregistrer heure" />
	</form>
</div>

<?php 
//Ajouter dans la table diagrammesoins, pour le professeur, et la table diagramesimu, pour les étudiants, la date et l'heure de la colonne qu'il va ajouter
if(isset($_POST['submit'])){
	echo $_SESSION['dde'];
	if($_POST['heure'] == null) {
		if($_SESSION['role'] == 2) {
			insertDPI("diagrammesoins(ipp, idScenario, date, heure)", "(?,?,?,?)", array($_SESSION['ipp'], $_SESSION['idScenario'], $_SESSION['dde'], $_SESSION['heure']), $db);
		} else {
			insertDPI("diagrammesimu(ipp, idScenario, idUtilisateur, date, heure)", "(?,?,?,?,?)", array($_SESSION['ipp'], $_SESSION['idScenario'], $_SESSION['idUtil'], $_SESSION['dde'], $_SESSION['heure']), $db);
		}
		if($_SESSION['heure'] == "20:00") {
			header('Location: diagrammeSoins.php');
		} else if($_SESSION['heure'] == "08:00") {
			$_SESSION['i'] += 1;
			$_SESSION['heure'] = "12:00";
			header('Location: addCol.php');
		} else {
			$_SESSION['i'] += 1;
			$_SESSION['heure'] = "20:00";
			header('Location: addCol.php');
		}
	} else {
		$_SESSION['heure'] = $_POST['heure'];
		if($_SESSION['role'] == 2) {
			insertDPI("diagrammesoins(ipp, idScenario, date, heure)", "(?,?,?,?)", array($_SESSION['ipp'], $_SESSION['idScenario'], $_SESSION['dde'], $_SESSION['heure']), $db);
		} else {
			insertDPI("diagrammesimu(ipp, idScenario, idUtilisateur, date, heure)", "(?,?,?,?,?)", array($_SESSION['ipp'], $_SESSION['idScenario'], $_SESSION['idUtil'], $_SESSION['dde'], $_SESSION['heure']), $db);
		}
		$heures = array("08:00", "12:00", "20:00", $_SESSION['heure']);
		sort($heures);
		if($heures[0] == $_SESSION['heure'] || $heures[1] == $_SESSION['heure']) {
			$_SESSION['i'] += 1;
			$_SESSION['heure'] = '12:00';
			header('Location: addCol.php');
		} else if($heures[2] == $_SESSION['heure']) {
			$_SESSION['i'] += 1;
			$_SESSION['heure'] = '20:00';
			header('Location: addCol.php');
		} else {
			header('Location: diagrammeSoins.php');
		}
	}
}
?>
</body>
</html>