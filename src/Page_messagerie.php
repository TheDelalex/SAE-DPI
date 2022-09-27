<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<title>Messagerie</title>
</head>
<body>
<a href="accueil.php">Accueil</a>
<a href="message.php">Nouveau message</a><br>
<form method="POST">
<input type=submit value="Mails envoyés" name="mail_envoye">
<input type=submit value="Retour" name="retour">
</form>
<?php 
session_start();
require('connexion_DB.php');


/**
* Requêtes sql pour la messagerie
* @version 1.1
* @author Anthony WILLIAME
* @author Thomas SANDRA <Thomas.Sandra@uphf.fr>
*/

//requête pour voir les mails reçu et envoyé.
$mail= $db-> prepare("SELECT * FROM mail WHERE destinataire=?");
$mail->execute(array($_SESSION['idUtil']));
$mails=$mail->fetchAll();
?>

<?php 
if(isset($_POST['mail_envoye'])){
	$mail= $db-> prepare("SELECT * FROM mail WHERE expediteur=?");
$mail->execute(array($_SESSION['idUtil']));
$mails=$mail->fetchAll();
}
?>
<table>
	<tr>
		<td><b>Objet</b></td>
		<td><b>Date</b></td>
	</tr>
	<?php foreach($mails as $maile): ?>
		<tr><target = "BLANK_">
			<td><?php echo $maile['objet'];?></a></td>
			<td><?php echo $maile['date']; ?></td>
		</target>
		</tr>
	<?php endforeach; ?>

<?php 

if(isset($_POST['retour'])){
	header("Location: Page_messagerie.php");
}

 ?>
</table>
</body>
</html>