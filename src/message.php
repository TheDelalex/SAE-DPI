<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<title>Message</title>
	<link rel="stylesheet" href="message.css">
</head>
<body>
<!-- 
	@version : 1.1
	@author : Anthony WILLIAME
-->

<div class="container2">
	<h1>Nouveau message</h1>
	<a href="Page_messagerie.php"><img src="fleche_retour.png" class="fleche"></a>
</div>

<div class="container main">

<form method="post">
    
	<input type="text" name="destinataire" placeholder="Destinataire" class="input_destinataire_objet">

	<input type="text" name="objet" placeholder="Objet" class="input_destinataire_objet">
    
	<input type="text" name="message" placeholder="Entrez votre message ..." class="input_message">

<input type=submit value="Envoyer" name="envoyer" class="button">
</form>

</div>

<?php
require('connexion_DB.php');
session_start();
if(isset($_POST['envoyer'])){
	/*
	Transformation du mail mit en destinataire en idUtilisateur.
	*/
	
	$findIdDestinataire= $db->prepare("SELECT * FROM utilisateur WHERE mail=?");
	echo "1";
	$findIdDestinataire->execute(array($_POST['destinataire']));
	echo "2";
	$idDestinataire=$findIdDestinataire->fetch();
	//Ajout des valeurs dans la base de donnée
	echo "3";
	$insertMail = $db->prepare("INSERT INTO mail(objet,message,expediteur,destinataire) VALUES (?,?,?,?)");
	echo "4";
     $insertMail->execute(array($_POST["objet"],$_POST["message"],$_SESSION["idUtil"],$idDestinataire["idUtil"]));
     echo "5";
	header("Location: Page_messagerie.php");
}
?>
</body>
</html>