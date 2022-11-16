<!DOCTYPE html>
<html>
<head>
	<meta charset="UTF-8">
	<title>Diagramme de soins</title>
</head>
<body>

<?php include('banniere.html');
require('functions.php');
?>

<form method="POST">
	<input type="text" placeholder="Entrez l'historique..." name="histo" />
	<input type="submit" name="addHisto" value="Ajouter l'historique" />
</form>

<?php 
if(isset($_POST['addHisto'])) {
	$insertHisto = $db->prepare("INSERT INTO historiquesoins(soin, ipp, idScenario) VALUES (?,?,?)");
	$insertHisto->execute(array($_POST['histo'], $_SESSION['ipp'], $_SESSION['idScenario']));
	header("Location: diagrammeSoins.php");
} ?>

</body>
</html>