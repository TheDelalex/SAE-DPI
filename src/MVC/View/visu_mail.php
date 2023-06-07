<?php
/**
 * Page affichant le message selectionné par l'utilisateur
 * 
 * PHP version 8
 * 
 * @version 1.0
 * @author Anthony Williame <anthony.williame@uphf.fr>
 * @author Thomas Sandra <thomas.sandra@uphf.fr>
 */ 

		
$mail = selectWhere("*", "mail", "idMail = ?", array($_SESSION['idMail']), false, $db);

?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Messagerie : <?php echo $mail['objet']; ?></title>
	<link rel="stylesheet" href="../View/visu_mail.css">
</head>

<body>
	<?php
    include("../View/Banniere.html");
    ?>

	<h1>Messagerie</h1>

	<div class="container">
		<strong>Titre :</strong>
		<p class="p_objet">
			<?php echo $mail['objet']; ?>
		</p>

		<strong>De:</strong>
		<p>
			<?php 
				$destinataire = selectWhere("*", "utilisateur", "idUtil = ?", array($mail['expediteur']), false, $db);
				echo $destinataire['mail']; ?>
		</p>
		<strong>À :</strong>
		<p>
			<?php 
				$destinataire = selectWhere("*", "utilisateur", "idUtil = ?", array($mail['expediteur']), false, $db);
				echo $destinataire['mail']; ?>
		</p>
		
		<strong>Message: </strong>
		<?php if ($mail['pj'] != null) { ?>
			<p><a href="download.php?path=Fichiers/<?php echo $mail['pj']; ?>">
				<?php echo $mail['pj']; ?>
			</a></p>
		<?php } ?>
		
		<p class="message">
		<?php echo $mail['message']; ?>
		</p>
	</div>

	<!-- Div comprenant les 2 boutons -->
	<div class="container_button">
		<!-- Bouton autres messages -->
		<form method="post" action="Page_messagerie.php">
			<input type="submit" value="Autres mails" name="mails" class="bouton">
		</form>

		<!-- Bouton nouveau message -->
		<form method="post" action="message.php">
			<input type="submit" value="Nouveau mail" name="mails" class="bouton">
		</form>
	</div>

	<?php
    if (isset($_POST['retour'])) {
	    page('Location: Page_messagerie.php');
    }
    ?>

</body>
</html>