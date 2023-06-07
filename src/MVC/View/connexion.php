<?php
/**
 * Permet aux utilisateurs de se connecter à leur compte
 * 
 * PHP version 8
 * 
 * @version 1.0
 * @author Thomas Sandra <thomas.sandra@uphf.fr>
 * @author Alexandre Delloue <alexandre.delloue@uphf.fr>
 */

 ob_start();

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
    <link rel="stylesheet" href="../View/connexion.css">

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
        </div>

        <!-- Vérifier les informations de connexion -->
        <input type="submit" value="Se connecter" name="connexion" class="button input_margin_bottom"><br>
        <!-- Lien pour s'inscrire et Réinitialiser mot de passe -->
        <button name="reinitialiser" class="button_connexion_reinitialiser">Réinitialiser</button>
        <button name="inscription" class="button_connexion_reinitialiser button_connexion_inscrire">S'inscrire</button>
    </form>
</div>

<?php
    if(isset($_POST['connexion'])) {
        // Récupérer les données du formulaire
        $mail = htmlspecialchars($_POST['email']);
        $password = sha1($_POST['mdp']);
        // Vérifier les informations de connexion
        checkConnection($mail, $password, $db);
    }

    if(isset($_POST['reinitialiser'])) {
        page("reinitialiser.php");
    }


    if(isset($_POST['inscription'])) {
        page("../Controler/inscription.php");
    }
?>

</body>
</html>
