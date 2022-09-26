<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<title>Message</title>
</head>
<body>
<!-- 
	@version : 1.1
	@author : Anthony WILLIAME
-->
<a href="Page_messagerie.php">Retour</a>
<form method="post">
    
    <p>Destinataire : <input type="text" name="destinataire"></p>
    <p>Objet : <input type="text" name="objet"></p>
    <p>Message : <input type="text" name="message"></p>

<input type=submit value="Envoyer" name="envoyer">
</form>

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