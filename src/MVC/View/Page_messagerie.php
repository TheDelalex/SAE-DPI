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
	<link rel="stylesheet" href="../View/PageMessagerieCSS.css">
	<link rel="website icon" href="../View/UPHF_logo.png">
	<title>Messagerie</title>
</head>
<body>

	<?php
		if($_SESSION['role'] == '3') {
			include("../View/BanniereAdmin.html");
		}
		else {
			include("../View/Banniere.html");
		}
	?>

	<div class="drapeau">
		<ul>
			<li><a href="../modele/Page_messagerie_anglais.php" title="Mail"><img src="../View/uk.png" alt="Flag United Kingdom"></a></li>
			<li><a href="../modele/Page_messagerie.php" title="Messagerie"><img src="../View/fr.png" alt="Drapeau Francais"></a></li>
		</ul>
	</div>

	<?php 
		if (isset($_POST["mail_envoye"])) {
			echo "<h1>Messagerie : Message envoyé</h1>";
		}
		else {
			echo "<h1>Messagerie : Message reçu</h1>";
		}
	?>
	
	<div class="ligne">
		<form action="message.php">
			<input type="submit" value="Nouveau Message" class="bouton">
		</form>
	<div class="ligne">


	<?php 
		require('../Model/connexion_DB.php');

		//requête pour voir les mails reçu et envoyé.
        $mails = selectWhereOrderBy("*", "mail", "destinataire=?", array($_SESSION['idUtil']), "date DESC", true, $db);

		if(isset($_POST['mail_envoye'])){
            $mails = selectWhereOrderBy("*", "mail", "expediteur=?", array($_SESSION['idUtil']), "date DESC", true, $db);
		}
	?>

<!-- affichage d'un tableau qui contient les données du mail -->
<table>
	<tr>
		<th><b>Objet</b></th>
		<th><b>Date</b></th>
		<?php if (isset($_POST['mail_envoye'])): ?>
			<th><b>Destinataire</b></th>
			<th><b>Affichage</b></th>

			<div class="ligne">
				<form>
					<input type=submit value="Vers les mails reçus" name="retour" class="bouton">
				</form>
			</div>

		<?php else: ?>

			<th><b>Expéditeur</b></th>
			<th><b>Affichage</b></th>

			<div class="ligne">
				<form method="POST">
					<input type=submit value="Vers les mails envoyés" name="mail_envoye" class="bouton">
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
                    $idUtilD = selectWhere("*", "utilisateur", "idUtil=?", array($maile['destinataire']), false, $db);
			        echo $destinataire['mail'];
                ?>
			</b></td>
		<?php else: ?>
		<td><b>
				<?php
                    $destinataire = selectWhere("*", "utilisateur", "idUtil=?", array($maile['expediteur']), false, $db);
                    echo $destinataire['mail'];
                ?>
			</b></td>
		<?php endif; ?>
		<td>
			<form method="POST">
				<input type="hidden" name="id" value=<?php echo $maile['idMail'] ?> />
				<input type="submit" name="submit" value="Afficher le mail" class="bouton_tableau" />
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
                $destinataire = selectWhere("*", "utilisateur", "idUtil=?", array($maile['destinataire']), false, $db);
			    echo $destinataire['mail'];
            ?>
		</td>
		<?php else: ?>
		<td>
			<?php
                $destinataire = selectWhere("*", "utilisateur", "idUtil=?", array($maile['expediteur']), false, $db);
			    echo $destinataire['mail'];
                    ?>
		</td>
		<?php endif; ?>
		<td>
			<form method="POST">
				<input type="hidden" name="id" value=<?php echo $maile['idMail'] ?> />
				<input type="submit" name="submit" value="Afficher le mail" class="bouton_tableau" />
			</form>
		</td>
	</tr>
	<?php endif; ?>
	<?php endforeach; ?>
</table>

<?php 

if(isset($_POST['retour'])){
	header("Location: Page_messagerie.php");
}
if(isset($_POST['submit'])) {
	$_SESSION['idMail'] = $_POST['id'];
	$_SESSION['destinataires'] = array();
    $maileNonLu = selectWhere("*", "mail", "destinataire = ? and idMail = ?", array($_SESSION['idUtil'], $_POST['id']), false, $db);
	if($_SESSION['idUtil'] == $maileNonLu['destinataire']) {
        updateWhere("mail", "lu = 1", "idMail = ?", array($_POST['id']), $db);
	}
	header("Location: visu_mail.php");
}
$test = array();
array_push($test, ' ');
$_SESSION['destinataires'] = $test;
//unset($_SESSION['destinataires']);


 ?>
 <a href="support_technique.php" class="support"><img src="../View/support_technique.png" class="img_support"></a>
</table>
</body>
</html>
