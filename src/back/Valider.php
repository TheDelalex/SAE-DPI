<?php
/**
 * Permet à l'administrateur de vérifier les inscription et de les valider
 * 
 * PHP version 8
 * 
 * @version 1.0
 * @author Thomas Sandra <thomas.sandra@uphf.fr>
 * @author Anthony Williame <anthony.williame@uphf.fr>
 */
require('../fonctions/connexion_DB.php');
require('../fonctions/functions.php');
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Valider les inscriptions</title>
	<link rel="stylesheet" href="../visu/Valider.css">
</head>
<body>
	<?php
	include '../visu/BanniereAdmin.html';
	?>
	<?php

	$selectUtil = $db->prepare("SELECT * FROM checkutilisateur");
	$selectUtil->execute();
	$utilisateurs = $selectUtil->fetchAll();
	?>
<div class="container">
	<table>
		<tr>
			<th><b>Prénom</b></th>
			<th><b>Nom</b></th>
			<th><b>Rôle</b></th>
			<th><b>Mail</b></th>
		</tr>
		<?php foreach($utilisateurs as $utilisateur): ?>
			<tr>
				<td><?php echo $utilisateur['prenom']; ?></td>
				<td><?php echo $utilisateur['nom']; ?></td>
				<td><?php if($utilisateur['role'] == 1) {
					echo "Étudiant";
				} else {
					echo "Professeur";
				} ?></td>
				<td><?php echo $utilisateur['mail']; ?></td>
				<div class="container_button">
				<td><form method="POST">
					<input type="hidden" name="id" value=<?php echo $utilisateur['id'] ?> />
					<input type="submit" name="submit" value="Valider l'utilisateur" class="button" />
					<input type="submit" name="submitE" value="Refuser l'utilisateur" class="button" />
				</form></td>
				</div>
			</tr>
		<?php endforeach; ?>
		<form method="POST">
			<input type="submit" name="reset" value="Reinitialiser" class="button"/>
		</form>
	</table>
</div>
	<?php

	if(isset($_POST['submit'])) {
		$selectMail = $db->prepare("SELECT * FROM checkutilisateur WHERE id = ?");
		$selectMail->execute(array($_POST['id']));
		$mail = $selectMail->fetch();
		validerUtilisateur($mail['mail'], $db);
	}
	if(isset($_POST['submitE'])) {
		$selectMail = $db->prepare("SELECT * FROM checkUtilisateur WHERE id = ?");
		$selectMail->execute(array($_POST['id']));
		$mail = $selectMail->fetch();
		effacerUtilisateur($mail['mail'], $db);
	}
	
	if(isset($_POST['reset'])){
		resetIns($db);
		header('../visu/BanniereAdmin.html');
	}
?>
</body>
</html>