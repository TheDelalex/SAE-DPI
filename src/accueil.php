<?php

/**
 * Page d'acceuil qui recense les boutons pour naviguer ainsi que quelque information utile.
 * 
 * PHP version 8
 * 
 * @author Nathan Lermigeaux
 * @version 1.1
 */
?>

<!DOCTYPE html>
<html>

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="website icon" href="UPHF_logo.png">
	<title>Accueil</title>
</head>

<body>
	<?php
	session_start();
	if ($_SESSION['role'] == 3) {
		include 'BanniereAdmin.html';
	} else {
		include 'Banniere.html';
	}
	require('functions.php');
	require("connexion_DB.php");
	?>
	<h1>Accueil</h1>

	<div id="inclusion">Vous avez <?php echo number($db);
									if (number($db) == 1) {
										echo " nouveau message.";
									} else {
										echo " nouveaux messages.";
									} ?><br><a href="Page_messagerie.php">Accéder à la messagerie</a></div>
</body>

</html>