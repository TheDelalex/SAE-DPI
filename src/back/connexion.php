<?php
/**
 * Permet au utilisateurs de se connecter à leur compte
 * 
 * PHP version 8
 * 
 * @version 1.0
 * @author Thomas Sandra <thomas.sandra@uphf.fr>
 * @author Alexandre Delloue <alexandre.delloue@uphf.fr>
 */

require("../fonctions/functions.php");
//Initialise les variables, permet de les reset à chaque retour sur la page
$_SESSION['idUtil'] = null;
$_SESSION['prenom'] = null;
$_SESSION['nom'] = null;
$_SESSION['role'] = null;
$_SESSION['mail'] = null;
$_SESSION['mdp'] = null;
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <title>Page de connexion</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../visu/connexion.css">

</head>
<body>

<h1>Dossier Patient Informatisé</h1>

<div class="container main">

    <div class="titre">
        <h2>Connexion</h2>
    </div>

    <form method="post">
        <div class="info_input">
            <p>Adresse email : </p><input type="text" name="email" placeholder="Entrez votre email"><br>
            <p>Mot de passe: </p><input type="password" name="mdp" placeholder="Entrez votre mot de passe" class="input_margin_bottom"><br>
            <a href="reinitialiser.php">Mot de passe oublié</a><br><br>
        </div>

        
        <input type="submit" value="Se connecter" name="connexion" class="button input_margin_bottom"><br>
        <a href="inscription.php">S'inscrire</a>
    </form>

    <a href="support_technique.php" class="support"><img src="../visu/support_technique.png" alt="icon support technique"></a>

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
