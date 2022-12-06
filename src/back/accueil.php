<?php
/**
 * Page d'acceuil qui recense les boutons pour naviguer ainsi que quelque information utile.
 * 
 * PHP version 8
 * 
 * @author Nathan Lermigeaux
 * @author Thomas Sandra <Thomas.Sandra@uphf.fr>
 * @version 1.1
 */
?>

<!DOCTYPE html>
<html>

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="website icon" href="../visu/UPHF_logo.png">
	<link rel="stylesheet" href="../visu/accueil.css">
	<title>Accueil</title>
</head>

<body>
	<?php
		require('../fonctions/functions.php');
		require("../fonctions/connexion_DB.php");
		//Si on possède le role = 3, on est admin
		if ($_SESSION['role'] == 3) {
			include('../visu/BanniereAdmin.html');
		}
		
		//Sinon, nous sommes Etudiant/Prof
		else {
			include('../visu/Banniere.html');
		}
	?>

	<h1>Accueil</h1>
	<?php if($_SESSION['role'] != 3): ?>
	<div class="inclusion">
		Vous avez <?php echo number($db);
									if (number($db) == 1) {
										echo " nouveau message.";
									} else {
										echo " nouveaux messages.";
									} ?>
		<form action="../back/Page_messagerie.php" method="POST">
			<input class="bouton" type="submit" value="Voir les messages">
		</form>
	</div>
<?php endif; ?>

</body>
</html>