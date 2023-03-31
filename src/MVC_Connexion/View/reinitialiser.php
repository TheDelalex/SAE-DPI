<?php
/**
 * Page permettant à l'utilisateur de réinitialiser son mot de passe par envoie de mail en cas d'oubli
 * 
 * PHP version 8
 * 
 * @version 1.0
 * @author Thomas Sandra <thomas.sandra@uphf.fr>
 */

// Inclure les fonctions
require_once("../Model/connexion_DB.php");
require_once("../Model/functions.php");
require_once("../Controler/connexion.php");

session_start();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <title>Réinitialiser</title>
    <meta charset="UTF-8">
</head>
<link rel="stylesheet" href="../View/CSS/reinitialiser.css">
<body>

<div class="container">
    <h1>Réinitialiser mot de passe</h1>
    <form method="POST">
        <input type="text" name="email" placeholder="Entrez votre email"/></p>
        <input type="submit" name="submit" value="Réinitialiser mot de passe" class="button"/>
    </form>
</div>
<?php
if(isset($_POST['submit'])) {
    if($_POST['email'] != null) {
        sendReinitialisationMail($_POST['email'],$db);
    } else {
        echo "Réessayez en entrant votre email !";
    }
}
?>
</body>
</html>
