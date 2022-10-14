<!DOCTYPE html>
<html>
<head>
	<!-- 
*@author Nathan Lermigeaux
*@version 1.1
*modification de la construction des pages
	-->
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="website icon" href="UPHF_logo.png">
	<title>Accueil</title>
</head>
<body>
	<?php
	session_start();
	if($_SESSION['role'] == 3) {
		include 'BanniereAdmin.html';
	} else {
		include 'Banniere.html';
	}
	?>
	<h1>Accueil</h1>

<div id="inclusion"></div>
</body>
</html>