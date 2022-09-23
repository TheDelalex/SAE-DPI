<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<title>Message</title>
</head>
<body>
<!-- 
	@version : 1.0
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
session_start();

if(isset($_POST['envoyer'])){
	header("Location: Page_messagerie.php");
}
?>
</body>
</html>