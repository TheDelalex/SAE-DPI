<?php
/**
 * Enfant de diagrammeSoins.php, permet d'ajouter une colonne au tableau et de déterminer les heures de celles-ci
 * 
 * PHP version 8
 * 
 * @author Thomas Sandra <thomas.sandra@uphf.fr>
 * @version 1.0
 */

// Début du code HTML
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
	// Inclusion du fichier Banniere.html pour afficher la bannière du site
	include('../View/Banniere.html');

	// Inclusion du fichier functions.php qui contient les fonctions utilisées dans ce script
	require_once('../Model/fonction.php');

	// Affichage de toutes les erreurs
	error_reporting(E_ALL);
	ini_set("display_errors", 1);
?>

<h1>Ajout de colonne</h1>
<!-- Formulaire pour entrer l'heure à ajouter à la colonne -->
<div class="ajout_colonne">
	<form method="POST">
		<p>Entrez l'heure n°
			<?php echo $_SESSION['i']; ?> ou n'entrez rien pour garder l'heure par défaut : <input type="text"
				placeholder=<?php echo $_SESSION['heure']; ?> name="heure"><br>
			<!-- Bouton pour soumettre le formulaire -->
			<input class="bouton" type="submit" name="submit" value="Enregistrer heure" />
	</form>
</div>

<?php 
// Si le formulaire a été soumis
if(isset($_POST['submit'])){
	// Si l'utilisateur n'a pas entré d'heure, on utilise l'heure par défaut
	if($_POST['heure'] == null) {
		// Si l'utilisateur connecté est un professeur
		if($_SESSION['role'] == 2) {
			// Ajout de l'heure à la table diagrammesoins pour le professeur
			insertDPI("diagrammesoins(ipp, idScenario, date, heure)", "(?,?,?,?)", array($_SESSION['ipp'], $_SESSION['idScenario'], $_SESSION['dde'], $_SESSION['heure']), $db);
		}
		// Si l'utilisateur connecté est un étudiant
		else {
			// Ajout de l'heure à la table diagrammesimu pour l'étudiant
			insertDPI("diagrammesimu(ipp, idScenario, idUtilisateur, date, heure)", "(?,?,?,?,?)", array($_SESSION['ipp'], $_SESSION['idScenario'], $_SESSION['idUtil'], $_SESSION['dde'], $_SESSION['heure']), $db);
		}
		// Si l'heure par défaut est 20:00, on redirige vers la page diagrammeSoins.php
		if($_SESSION['heure'] == "20:00") {
			page('diagrammeSoins.php');
		}
		// Si l'heure par défaut est 08:00, on incrémente la variable $i et on définit l'heure par défaut à 12:00
		else if($_SESSION['heure'] == "08:00") {
			$_SESSION['i'] += 1;
			$_SESSION['heure'] = "12:00";
			// On redirige vers la page addCol.php pour ajouter une autre colonne
			page('addCol.php');
		}
		// Si l'heure par défaut est 12:00, on incrémente la variable $i et on définit l'heure par défaut à 20:00
		else {
			$_SESSION['i'] += 1;
			$_SESSION['heure'] = "20:00";
			// On redirige vers la page addCol.php pour ajouter une autre colonne
			page('addCol.php');
		}
	}
	// Si l'utilisateur a entré une heure dans le formulaire
	else {
		// On définit l'heure par défaut à l'heure entrée dans le formulaire
		$_SESSION['heure'] = $_POST['heure'];
		// Si l'utilisateur connecté est un professeur
		if($_SESSION['role'] == 2) {
			// Ajout de l'heure à la table diagrammesoins pour le professeur
			insertDPI("diagrammesoins(ipp, idScenario, date, heure)", "(?,?,?,?)", array($_SESSION['ipp'], $_SESSION['idScenario'], $_SESSION['dde'], $_SESSION['heure']), $db);
		}
		// Si l'utilisateur connecté est un étudiant
		else {
			// Ajout de l'heure à la table diagrammesimu pour l'étudiant
			insertDPI("diagrammesimu(ipp, idScenario, idUtilisateur, date, heure)", "(?,?,?,?,?)", array($_SESSION['ipp'], $_SESSION['idScenario'], $_SESSION['idUtil'], $_SESSION['dde'], $_SESSION['heure']), $db);
		}
		// Tableau des heures possibles pour ajouter une colonne et l'heure qui a été entré
		$heures = array("08:00", "12:00", "20:00", $_SESSION['heure']);
		// Met dans l'ordre les heures du tableau
		sort($heures);
		// Si l'heure d'arrivé est situé entre 08:00 et 12:00
		if($heures[0] == $_SESSION['heure'] || $heures[1] == $_SESSION['heure']) {
			// On incrémente la variable $i
			$_SESSION['i'] += 1;
			// On définit l'heure par défaut à 12:00
			$_SESSION['heure'] = '12:00';
			// On redirige vers la page addCol.php pour ajouter une autre colonne
			page('addCol.php');
		}
		// Si l'heure d'arrivé est situé entre 12:00 et 20:00
		else if($heures[2] == $_SESSION['heure']) {
			// On incrémente la variable $i
			$_SESSION['i'] += 1;
			// On définit l'heure par défaut à 20:00
			$_SESSION['heure'] = '20:00';
			// On redirige vers la page addCol.php pour ajouter une autre colonne
			page('addCol.php');
		}
		// Si l'heure est supérieure à 20:00
		else {
			// On redirige vers la page diagrammeSoins.php
			page('diagrammeSoins.php');
		}
	}
}
?>
</body>
</html>