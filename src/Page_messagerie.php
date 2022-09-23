<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<title>Messagerie</title>
</head>
<body>
<a href="accueil.php">Accueil</a>
<a href="message.php">Nouveau message</a>
<?php 
session_start();


/**
* Requêtes sql pour la messagerie
* @version 1.1
* @author Anthony WILLIAME
*/

//requête pour la liste déroulante

$listederoulante =$db-> prepare("SELECT mail FROM Utilisateur");
$listederoulante->execute();
$liste = $listederoulante->fetch();

//requête pour voir les mails reçu et envoyé.
$mail= $db-> prepare("SELECT DISTINCT idMail,Destinataire,Expediteur,date FROM Mail WHERE idUtil=Destinaire AND idUtil=Expediteur");
$mail->execute();
$mails=$mail->fetch();


 ?>

</body>
</html>