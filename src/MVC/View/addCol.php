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
	<link rel="stylesheet" href="../View/diagrammeSoins.css">
</head>
<body>

<?php 
	// Inclusion du fichier Banniere.html pour afficher la bannière du site
	include("../View/BanniereDPI.html");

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
	submit($_POST['heure'], $db);
}
?>
</body>
</html>