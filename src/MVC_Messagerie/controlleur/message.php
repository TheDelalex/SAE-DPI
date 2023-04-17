<?php
/**
 * Page permettant au utilisateur d'envoyer un mail. Il peut choisir plusieurs destinaires et joindre 
 * des pièces jointes, écrire sur + de 6000 caractère
 * 
 * PHP version 8
 * 
 * @version 1.4
 * @author Thomas Sandra <thomas.sandra@uphf.fr>
 * @author Anthony Williame <anthony.williame@uphf.fr>
 */
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Message</title>
	<link rel="stylesheet" href="../visu/message.css">
</head>
<body>

<?php
include('../visu/Banniere.html');
require('../fonctions/connexion_DB.php');
require('../fonctions/functions.php');
error_reporting(E_ALL);
ini_set("display_errors", 1);
$selectMail = $db->prepare("SELECT * FROM utilisateur");
$selectMail->execute();
$mails = $selectMail->fetchAll();
?>

<h1>Nouveau Message</h1>

<div class="drapeau">
	<ul>
		<li><a href="../back/message_anglais.php" title="Mail"><img src="../visu/uk.png" alt="Flag United Kingdom"></a></li>
		<li><a href="../back/message.php" title="Messagerie"><img src="../visu/fr.png" alt="Drapeau Francais"></a></li>
	</ul>
</div>

<div class="container2">
	<a href="Page_messagerie.php"><img src="../visu/fleche_retour.png" class="fleche" alt="icon pour le bouton retour"></a>
</div>

<div class="container main2">

<form method="post" enctype="multipart/form-data">
	<div>
		
		<?php $mail_etu = $_SESSION['mail_etu']; ?>
		<input type="text" name="destinataire" placeholder="Destinataire" class="input_destinataire" list="items" /> 

		<datalist id="items">
			<?php foreach($mails as $mail): ?>
				<option value=<?php echo $mail['mail'] ?>>
			<?php endforeach; ?>
		</datalist>
		<p class="p_destinataire"><?php afficheDestinataires(); ?></p>
		<input type="submit" value="Ajouter destinataire" name="enregistrer" class="button1">
		<input type="submit" value="Effacer destinataire" name="effacer" class="button2">
	</div>
	<?php if($_SESSION['role'] == 3) { 
	echo '<input type="text" name="objet" value="Réponse à votre question " placeholder="Objet" class="input_destinataire_objet">';} else { ?>
	<input type="text" name="objet" placeholder="Objet" class="input_destinataire_objet"> <?php } ?>
	<textarea rows="4" cols="50" name="message" placeholder="Entrez votre message ..." class="input_message"></textarea>
	<input type="hidden" name="MAX_FILE_SIZE" value="10000000000000" />
	<input type="file" id="piece_jointe" name="piece_jointe" />

	<input type=submit value="Envoyer" name="envoyer" class="button">
</form>

<a href="../visu/support_technique.php" class="support"><img src="../visu/support_technique.png" class="img_support" alt="icon pour le support technique"></a>


</div>

<?php

if($_SESSION['role'] == 3)
{
	addDestinataire($_SESSION['mail_etu'], $db);
}

if(isset($_POST['enregistrer'])) {
	if($_POST['destinataire'] != null) {
		addDestinataire($_POST['destinataire'], $db);
	} else {
		echo "N'oubliez pas d'entrer un destinataire avant de l'ajouter";
	}
}

if(isset($_POST['effacer'])) {
	deleteDestinataire();
}

if(isset($_POST['envoyer'])){
	/*
	Transformation du mail mit en destinataire en idUtilisateur.
	*/
	if(strlen($_POST['message']) <= 5000) {
		foreach($_SESSION['destinataires'] as $destinataire) {
			echo strlen($destinataire);
			if (strlen($destinataire) == 1) { //Condition permettant 
				echo "";
			}
			else {
				$findIdDestinataire= $db->prepare("SELECT * FROM utilisateur WHERE mail=?");
				$findIdDestinataire->execute(array($destinataire));
				$idDestinataire=$findIdDestinataire->fetch();
				
				if(is_uploaded_file($_FILES['piece_jointe']['tmp_name'])) {
					$fichier = $_FILES['piece_jointe']['tmp_name'];
					$nom = basename($_FILES['piece_jointe']['name']);
					$nomDestination = "Fichiers/".$nom;
					move_uploaded_file($fichier, $nomDestination);
					$insertMail = $db->prepare("INSERT INTO mail(objet,message,expediteur,destinataire,pj) VALUES (?,?,?,?,?)");
					$insertMail->execute(array($_POST["objet"],$_POST["message"],$_SESSION["idUtil"],$idDestinataire["idUtil"], $nom));
				} else {
					//Ajout des valeurs dans la base de donnée
					$insertMail = $db->prepare("INSERT INTO mail(objet,message,expediteur,destinataire) VALUES (?,?,?,?)");
     				$insertMail->execute(array($_POST["objet"],$_POST["message"],$_SESSION["idUtil"],$idDestinataire["idUtil"]));
				}
                sendMailAtPerson($destinataire, "Vous avez un nouveau message : http://localhost/SAE-DPI/src/back/Page_messagerie.php", "Nouveau message.");
				header("Location: Page_messagerie.php");
			}
		}
	} else {
		echo "Votre message dépasse les 5000 caractères. Veuillez entrez un message moins long.";
	}
}
?>
</body>
</html>
