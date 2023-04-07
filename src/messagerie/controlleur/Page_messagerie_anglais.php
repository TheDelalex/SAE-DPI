<?php 
/**
 * Affichage des mails de l'utilisateur.
 * 
 * PHP version 5
 * 
 * @version 1.2
 * 
 * @author Anthony WILLIAME <Williame.anthony@uphf.fr>
 * @author Thomas SANDRA <Thomas.Sandra@uphf.fr>
 * @author Nathan LERMIGEAUX <Nathan.LERMIGEAUX@uphf.fr>
 */ 
 ?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<link rel="stylesheet" href="../visu/PageMessagerieCSS.css">
	<link rel="website icon" href="../visu/UPHF_logo.png">
	<title>Mail</title>
</head>
<body>

	<?php
		include('../visu/Banniere_anglais.html');
	?>

	<div class="drapeau">
		<ul>
			<li><a href="../back/Page_messagerie_anglais.php" title="Mail"><img src="../visu/uk.png" alt="Flag United Kingdom"></a></li>
			<li><a href="../back/Page_messagerie.php" title="Messagerie"><img src="../visu/fr.png" alt="Drapeau Francais"></a></li>
		</ul>
	</div>

	<?php 
		if (isset($_POST["mail_envoye"])) {
			echo "<h1>Sent mails</h1>";
		}
		else {
			echo "<h1>Received mails</h1>";
		}
	?>
	
	<div class="ligne">
		<form action="message_anglais.php">
			<input type="submit" value="New mail" class="bouton">
		</form>
	</div>

	<?php 
		session_start();
		require('../fonctions/connexion_DB.php');

		//requête pour voir les mails reçu et envoyé.
		$mail= $db-> prepare("SELECT * FROM mail WHERE destinataire=? ORDER BY `date` DESC");
		$mail->execute(array($_SESSION['idUtil']));
		$mails=$mail->fetchAll();

		if(isset($_POST['mail_envoye'])){
			$mail= $db-> prepare("SELECT * FROM mail WHERE expediteur=? ORDER BY `date` DESC ");
			$mail->execute(array($_SESSION['idUtil']));
			$mails=$mail->fetchAll();
		}
	?>

<!-- affichage d'un tableau qui contient les données du mail -->
<table>
	<tr>
		<th><b>Subject</b></th>
		<th><b>Date</b></th>
		<?php if (isset($_POST['mail_envoye'])): ?>
			<th><b>Recipient</b></th>
			<th><b>Display</b></th>

			<div class="ligne">
				<form>
					<input type=submit value="Go to received mails" name="retour" class="bouton">
				</form>
			</div>

		<?php else: ?>

			<th><b>Sender</b></th>
			<th><b>Display</b></th>

			<div class="ligne">
				<form method="POST">
					<input type=submit value="Go to sent mails" name="mail_envoye" class="bouton">
				</form>
			</div>

		<?php endif; ?>


	<?php foreach ($mails as $maile): ?>
	<?php if ($maile['lu'] == 0 && $maile['destinataire'] == $_SESSION['idUtil']): ?>
	<tr>
		<td><b>
				<?php echo $maile['objet']; ?>
			</b></td>
		<td><b>
				<?php echo $maile['date']; ?>
			</b></td>
		<?php if (isset($_POST['mail_envoye'])): ?>
		<td><b>
				<?php
			    $idUtilD = $db->prepare("SELECT * FROM utilisateur where idUtil = ?");
			    $idUtilD->execute(array($maile['destinataire']));
			    $destinataire = $idUtilD->fetch();
			    echo $destinataire['mail'];
                    ?>
			</b></td>
		<?php else: ?>
		<td><b>
				<?php
			    $idUtilD = $db->prepare("SELECT * FROM utilisateur where idUtil = ?");
			    $idUtilD->execute(array($maile['expediteur']));
			    $destinataire = $idUtilD->fetch();
			    echo $destinataire['mail'];
                    ?>
			</b></td>
		<?php endif; ?>
		<td>
			<form method="POST">
				<input type="hidden" name="id" value=<?php echo $maile['idMail'] ?> />
				<input type="submit" name="submit" value="Show mail " class="bouton_tableau" />
			</form>
		</td>
	</tr>
	<?php else: ?>
	<tr>
		<td>
			<?php echo $maile['objet']; ?></a>
		</td>
		<td>
			<?php echo $maile['date']; ?>
		</td>
		<?php if (isset($_POST['mail_envoye'])): ?>
		<td>
			<?php
			    $idUtilD = $db->prepare("SELECT * FROM utilisateur where idUtil = ?");
			    $idUtilD->execute(array($maile['destinataire']));
			    $destinataire = $idUtilD->fetch();
			    echo $destinataire['mail'];
                    ?>
		</td>
		<?php else: ?>
		<td>
			<?php
			    $idUtilD = $db->prepare("SELECT * FROM utilisateur where idUtil = ?");
			    $idUtilD->execute(array($maile['expediteur']));
			    $destinataire = $idUtilD->fetch();
			    echo $destinataire['mail'];
                    ?>
		</td>
		<?php endif; ?>
		<td>
			<form method="POST">
				<input type="hidden" name="id" value=<?php echo $maile['idMail'] ?> />
				<input type="submit" name="submit" value="Show mail" class="bouton_tableau" />
			</form>
		</td>
	</tr>
	<?php endif; ?>
	<?php endforeach; ?>
</table>

<?php 

if(isset($_POST['retour'])){
	header("Location: Page_messagerie_anglais.php");
}
if(isset($_POST['submit'])) {
	$_SESSION['idMail'] = $_POST['id'];
	$_SESSION['destinataires'] = array();
	$selectMailNonLu = $db->prepare("SELECT * FROM mail where destinataire = ? and idMail = ?");
	$selectMailNonLu->execute(array($_SESSION['idUtil'], $_POST['id']));
	$maileNonLu = $selectMailNonLu->fetch();
	if($_SESSION['idUtil'] == $maileNonLu['destinataire']) {
		$update = $db->prepare("UPDATE mail SET lu = 1 WHERE idMail = ?");
		$update->execute(array($_POST['id']));
	}
	header("Location: visu_mail_anglais.php");
}
$test = array();
array_push($test, ' ');
$_SESSION['destinataires'] = $test;
//unset($_SESSION['destinataires']);


 ?>
 <a href="support_technique.php" class="support"><img src="../visu/support_technique.png" class="img_support"></a>
</table>
</body>
</html>
