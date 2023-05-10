<?php
/**
 * Page d'accueil qui recense les boutons pour naviguer ainsi que quelques informations utiles.
 * 
 * PHP version 8
 * 
 * @author Nathan Lermigeaux
 * @author Thomas Sandra <Thomas.Sandra@uphf.fr>
 * @version 1.1.1
 */
?>
<!DOCTYPE html>
<html>

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="website icon" href="../View/UPHF_logo.png">
	<link rel="stylesheet" href="../View/accueil.css">
	<title>Accueil</title>
</head>

<body>
	<?php
		include(userConnected());
	?>

	<h1>Accueil</h1>
	<?php if($_SESSION['role'] != 3): ?>
	<!-- Si l'utilisateur connecté n'est pas un administrateur, on affiche le nombre de messages non lus -->
	<div class="inclusion">
		Vous avez <?php echo $nbMailsNonLus;
									if ($nbMailsNonLus == 1) {
										echo " nouveau message.";
									} else {
										echo " nouveaux messages.";
									} ?>
		<!-- Bouton pour accéder à la page de messagerie -->
		<form action="../../MVC/Controler/Page_messagerie.php" method="POST">
			<input class="bouton" type="submit" value="Voir les messages">
		</form>
	</div>
	<?php endif; ?>

</body>
</html>