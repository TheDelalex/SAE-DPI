<?php
/**
 * Page d'accueil qui recense les boutons pour naviguer ainsi que quelques informations utiles.
 * 
 * PHP version 8
 * 
 * @author Nathan Lermigeaux
 * @author Thomas Sandra <Thomas.Sandra@uphf.fr>
 * @version 1.1
 */

// Importe les fonctions
require('../fonctions/functions.php');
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
		// Si l'utilisateur connecté est un administrateur, on inclut la bannière d'administrateur
		if ($_SESSION['role'] == 3) {
			include('../visu/BanniereAdmin.html');
		}
		
		//Sinon on inclut la bannière pour les étudiants/professeurs
		else {
			include('../visu/Banniere.html');
		}
	?>

	<h1>Bienvenue dans le DPI</h1>
	<?php if($_SESSION['role'] != 3): ?>
	<!-- Si l'utilisateur connecté n'est pas un administrateur, on affiche le nombre de messages non lus -->
	<div class="inclusion">
		Vous avez <?php echo number($db);
									if (number($db) == 1) {
										echo " nouveau message.";
									} else {
										echo " nouveaux messages.";
									} ?>
		<!-- Bouton pour accéder à la page de messagerie -->
		<form action="../back/Page_messagerie.php" method="POST">
			<input class="bouton" type="submit" value="Voir les messages">
		</form>
	</div>
<?php endif; ?>

</body>
</html>