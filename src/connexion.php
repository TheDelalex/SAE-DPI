<?php
require("functions.php");
//session_start();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <title>Page de connexion</title>
    <meta charset="UTF-8">
</head>
<link rel="stylesheet" href="connexion.css">
<body>

<h1>Connexion</h1>

<div class="container main">
    <form method="post">
        <p>Adresse email : </p><input type="text" name="email" placeholder="Entrez votre email"><br>
        <p>Mot de passe: </p><input type="password" name="mdp" placeholder="Entrez votre mot de passe" class="input_margin_bottom"><br>
        <a href="reinitialiser.php">Mot de passe oublié</a><br><br>
        <input type="submit" value="Se connecter" name="connexion" class="button input_margin_bottom"><br>
        <a href="inscription.php">S'inscrire</a>
    </form>

    <a href="support_technique.php" class="support"><img src="support_technique.png"></a>

</div>

<?php
if (isset($_POST['connexion'])) {
    $mail = htmlspecialchars($_POST['email']);
    $password = sha1($_POST['mdp']);
    checkConnection($mail,$password, $db);
}
?>

</body>
</html>
