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
		
		// Démarrage de la session PHP
		session_start();

		// Connexion à la base de données
		require('../fonctions/connexion_DB.php');

		// Préparation et exécution de la requête SQL pour récupérer le message en utilisant l'id du message stocké dans la variable de session
		$query = $db->prepare("SELECT * FROM mail WHERE idMail = ?");
		$query->execute(array($_SESSION['idMail']));
		$mail = $query->fetch();
?>
<!DOCTYPE html>
<html>
<head>

	<meta charset="utf-8">
	<title><?php echo $mail['objet']; ?></title>
	<link rel="stylesheet" href="../visu/visu_mail.css">


</head>

<body>
<?php
// Inclusion de la bannière
include("../visu/Banniere_anglais.html");
?>

	
	<div class="container">
		<!-- Affichage de l'objet du message -->
		<p class="p_objet">
			<?php echo $mail['objet']; ?>
		</p>
		<!-- Affichage de l'expéditeur du message -->
		<p>Sender :
			<?php
			// Récupération des données de l'expéditeur à partir de la table "utilisateur"
			$idUtilD = $db->prepare("SELECT * FROM utilisateur where idUtil = ?");
        $idUtilD->execute(array($mail['expediteur']));
        $destinataire = $idUtilD->fetch();
        echo $destinataire['mail']; ?>
		</p>
		<!-- Affichage du destinataire du message -->
		<p>To :
			<?php
			// Récupération des données du destinataire à partir de la table "utilisateur"
			$idUtilD = $db->prepare("SELECT * FROM utilisateur where idUtil = ?");
        $idUtilD->execute(array($mail['destinataire']));
        $destinataire = $idUtilD->fetch();
        echo $destinataire['mail']; ?>
		</p>
		<!-- Affichage de la pièce jointe du message, s'il y en a une -->
		<p><a href="download.php?path=Fichiers/<?php echo $mail['pj']; ?>">
				<?php echo $mail['pj']; ?>
			</a></p>
		<!-- Affichage du message -->
		<p>
			<?php echo $mail['message']; ?>
		</p>
	</div>

<!-- Div comprenant les 2 boutons -->
<div class="container_button">
	<!-- Bouton autres messages -->
	<form method="post" action="Page_messagerie_anglais.php">
		<input type="submit" value="Other mails" name="mails" class="button">
	</form>

	<!-- Bouton nouveau message -->
	<form method="post" action="message_anglais.php">
		<input type="submit" value="New mail" name="mails" class="button">
	</form>
</div>

<?php
// Si le bouton "retour" est cliqué 
if(isset($_POST['retour'])){
	// Redirection vers la page de la messagerie
	page('Page_messagerie_anglais.php');
}
?>

</body>
</html>