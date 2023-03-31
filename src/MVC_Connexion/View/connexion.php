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

// Inclure les fonctions
require_once("../Model/connexion_DB.php");
require_once("../Model/functions.php");
require_once("../Controler/connexion.php");

ob_start();


// Initialiser les variables de session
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
    <link rel="stylesheet" href="../View/CSS/connexion.css">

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
            <button name="reinitialiser">Réinitialiser</button>
        </div>

        <!-- Vérifier les informations de connexion -->
        <input type="submit" value="Se connecter" name="connexion" class="button input_margin_bottom"><br>
        <!-- Lien pour s'inscrire -->
        <a href="inscription.php">S'inscrire</a>
        <button name="inscription">S'inscrire</button>
    </form>

    <!-- Lien pour le support technique -->
    <a href="support_technique.php" class="support"><img src="../visu/support_technique.png" alt="icon support technique"></a>

</div>

<?php
    VerifFormulaireConnexion($db, $_POST['mdp']);

    //$_POST reinitialisation
    inputPourReinitialisation();


    //$_POST inscription
    inputPourInscription();
?>

</body>
</html>
