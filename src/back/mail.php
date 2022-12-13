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
		
		session_start();
		
		require('../fonctions/connexion_DB.php');
		$query = $db->prepare("SELECT * FROM mail WHERE idMail = ?");
		$query->execute(array($_SESSION['idMail']));
		$mail = $query->fetch();
?>
<!DOCTYPE html>
<html>
<head>

	<meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title><?php echo $mail['objet']; ?></title>
	<link rel="stylesheet" href="../visu/mail.css">


</head>

<body>
<?php
include("../visu/Banniere.html");
?>

	
	<div class="container">
		<p class="p_objet">
			<?php echo $mail['objet']; ?>
		</p>
		<p>Expéditeur :
			<?php $idUtilD = $db->prepare("SELECT * FROM utilisateur where idUtil = ?");
        $idUtilD->execute(array($mail['expediteur']));
        $destinataire = $idUtilD->fetch();
        echo $destinataire['mail']; ?>
		</p>
		<p>À :
			<?php $idUtilD = $db->prepare("SELECT * FROM utilisateur where idUtil = ?");
        $idUtilD->execute(array($mail['destinataire']));
        $destinataire = $idUtilD->fetch();
        echo $destinataire['mail']; ?>
		</p>
		<p><a href="download.php?path=Fichiers/<?php echo $mail['pj']; ?>">
				<?php echo $mail['pj']; ?>
			</a></p>
		<p>
			<?php echo $mail['message']; ?>
		</p>
	</div>

<!-- Div comprenant les 2 boutons -->
<div class="container_button">
	<!-- Bouton autres messages -->
	<form method="post" action="Page_messagerie.php">
		<input type="submit" value="Autres mails" name="mails" class="button">
	</form>

	<!-- Bouton nouveau message -->
	<form method="post" action="message.php">
		<input type="submit" value="Nouveau mail" name="mails" class="button">
	</form>
</div>

<?php 
if(isset($_POST['retour'])){
	header('Location: Page_messagerie.php');
}
?>

</body>
</html>