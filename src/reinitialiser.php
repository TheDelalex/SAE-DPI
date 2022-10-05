<?php
require("functions.php");
require("connexion_DB.php");
session_start();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <title>Réinitialiser</title>
    <meta charset="UTF-8">
</head>
<link rel="stylesheet" href="reinitialiser.css">
<body>
<<<<<<< Updated upstream

<div class="container">
    <h1>Réinitialiser mot de passe</h1>
    <form method="POST">
        <input type="text" name="email" placeholder="Entrez votre email"/></p>
        <input type="submit" name="submit" value="Réinitialiser mot de passe" class="button"/>
    </form>
</div>
=======
<form method="POST">
    <p>Veuillez entrer votre email : <input type="text" name="email" /></p>
    <input type="submit" name="submit" value="Réinitialiser" />
</form>

>>>>>>> Stashed changes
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
