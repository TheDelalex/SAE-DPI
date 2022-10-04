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
<body>
<form method="POST">
    <p>Veuillez entrer votre email : <input type="text" name="email" /></p>
    <input type="submit" name="submit" value="Réinitialiser" />
</form>
<?php
if(isset($_POST['submit'])) {
    echo "u";
    if($_POST['email'] != null) {
        echo "r dumb";
        sendReinitialisationMail($_POST['email'],$db);
    } else {
        echo "Réessayez en entrant votre email !";
    }
}
?>
</body>
</html>
