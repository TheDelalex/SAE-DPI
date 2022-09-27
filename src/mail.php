<?php 
/**
* @author SANDRA Thomas
* @author WILLIAME Anthony
* @version 1.0
*/
session_start();
require('connexion_DB.php');
$query = $db->prepare("SELECT * FROM mail WHERE idMail = ?");
$query->execute(array($_SESSION['idMail']));
$mail = $query->fetch();
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<title><?php echo $mail['objet']; ?></title>
</head>
<body>
	<p>Objet : <?php echo $mail['objet']; ?></p>
	<p>-----------------------------------------------------------------------------------------------------------------------------------------------</p>
	<p>Message : <?php  echo $mail['message']; ?></p>

<form method="post">
	<input type="submit" value="Retour" name="retour">
</form>
<?php 
session_start();
if(isset($_POST['retour'])){
	header('Location: Page_messagerie.php');
}
 ?>
</body>
</html>