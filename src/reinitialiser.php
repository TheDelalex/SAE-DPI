<?php
require("functions.php");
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
    if($_POST['email'] != null) {
        sendReinitialisationMail($_POST['email']);
    } else {
        echo "Réessayez en entrant votre email !";
    }
}
?>
</body>
</html>
