<?php
require("functions.php");
session_start();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <title>Page de connexion</title>
    <meta charset="UTF-8">
</head>
<body>

<form method="post">
    <p>Adresse email :  <input type="text" name="email"><br></p>
    <p>Mot de passe: <input type="password" name="mdp"><br></p>
    <a href="reinitialiser.php">Mot de passe oublié</a><br><br>
    <input type="submit" value="Se connecter" name="connexion"><br>
    <a href="inscription.php">S'inscrire</a>
</form>

<?php
if (isset($_POST['connexion'])) {
    $mail = htmlspecialchars($_POST['email']);
    $password = sha1($_POST['mdp']);
    checkConnection($mail,$password, $db);
}
?>

</body>
</html>
