<!DOCTYPE html>
<html>
<head>
	<!-- 
*@author Nathan Lermigeaux
*@version 1.0
* Création du css
	-->
	<meta charset="utf-8">
	<link rel="stylesheet" href="PageMessagerieCSS.css">
	<title>Messagerie</title>
</head>
<body>
<div class="haut">
	<div class="tete">
	<img src="UPHF_logo.png" alt="logo UPHF" width="240" height="96">
	<h1>Messagerie</h1>
	<a href="connexion.php">Déconnexion</a>
	</div>
	<ul>
		<li><a href="Accueil.php">Accueil</a></li>
  		<li><a href="fichier.php">DPI</a></li>
  		<li><a href="fichier.php">Simulation</a></li>
  		<li><a href="Page_messagerie.php">Messagerie</a></li>
	</ul>
</div>
</div>
	<a href="message.php">Nouveau message</a><br>

<?php 
session_start();
require('connexion_DB.php');


/**
* Requêtes sql pour la messagerie
* @version 1.2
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

<!-- affichage d'un tableau qui contient les données du mail -->
<table>
	<tr>
		<th><b>Objet</b></th>
		<th><b>Date</b></th>
		<?php if(isset($_POST['mail_envoye'])): ?>
			<th><b>Destinataire</b></th>
			<form>
			<input type=submit value="Mails reçus" name="retour">
		</form>
		<?php else: ?>

			<th><b>Expéditeur</b></th>
			</tr>
			<form method="POST">
<input type=submit value="Mails envoyés" name="mail_envoye">
</form>
		<?php endif; ?>
	<?php foreach($mails as $maile): ?>
		<?php $n = 0; ?>
		<tr>
			<td><?php echo $maile['objet'];?></a></td>
			<td><?php echo $maile['date']; ?></td>
			<?php if(isset($_POST['mail_envoye'])): ?>
				<td><?php echo $maile['destinataire'];?></td>
			<?php else: ?>
				<td><?php echo $maile['expediteur']; ?></td>
			<?php endif; ?>
			<td><form method="POST">
				<input type="hidden" name="id" value=<?php echo $maile['idMail'] ?> />
				<input type="submit" name="submit" value="Afficher le mail" />
			</form></td>
		</tr>
		<?php $n += 1 ?>
	<?php endforeach; ?>

<?php 

if(isset($_POST['retour'])){
	header("Location: Page_messagerie.php");
}
if(isset($_POST['submit'])) {
	$_SESSION['idMail'] = $_POST['id'];
	header("Location: mail.php");
}


 ?>
 <a href="support_technique.php" class="support"><img src="support_technique.png" class="img_support"></a>
</table>
</body>
</html>