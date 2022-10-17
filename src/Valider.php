<?php
require('connexion_DB.php');
require('functions.php');
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="UTF-8">
	<title>Valider les inscriptions</title>
</head>
<body>
	<?php
	include 'BanniereAdmin.html';
	?>
	<?php

	$selectUtil = $db->prepare("SELECT * FROM checkutilisateur");
	$selectUtil->execute();
	$utilisateurs = $selectUtil->fetchAll();
	?>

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
				<td><form method="POST">
					<input type="hidden" name="id" value=<?php echo $utilisateur['id'] ?> />
					<input type="submit" name="submit" value="Valider l'utilisateur" />
					<input type="submit" name="submitE" value="Refuser l'utilisateur" />
				</form></td>
			</tr>
		<?php endforeach; ?>
	</table>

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
		effacerUtilisateur($mail['mail']);
	}
?>
</body>
</html>