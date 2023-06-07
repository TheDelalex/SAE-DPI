<?php
/**
 * Permet, en tant qu'utilisateur, de s'inscrire dans la base de données
 * Il doit entrer un nom, prenom, une adresse email, un mot de passe et son rôle (un code sera demandé si c'est un prof)
 * 
 * PHP version 8
 * 
 * @version 1.2
 * @author Alexandre Delloue <alexandre.delloue@uphf.fr>
 * @author Thomas Sandra <thomas.sandra@uphf.fr>
 * @author Theo Vesque <theo.vesque@uphf.fr>
 */

// Inclure les fonctions
require_once("../Model/connexion_DB.php");
require_once("../Model/functions.php");
require_once("../Controler/inscription.php");

?>



<!DOCTYPE html>

<html lang="fr">
<head>
    <title>Page d'inscription</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../View/CSS/connexion.css">
    <script src="../fonctions/functions.js"></script>
    <script defer src="../Controler/inscription.js"></script>

</head>
<body>

<h1>Dossier Patient Informatisé</h1>

<div class="container main">
    <div class="titre">
        <h2>Inscription</h2>
    </div>
    <form method="post">
        <div class="info_input">
            <p>Nom : </p><input type="text" name="nom" placeholder="Entrez votre nom" id="nom"><br>
            <p>Prénom : </p><input type="text" name="prenom" placeholder="Entrez votre prénom" id="prenom"><br>
            <p>Adresse email : </p><input type="text" name="email" placeholder="Entrez votre email" id="email">
            <p>Mot de passe : </p>
                <input type="password" name="mdp" placeholder="Entrez votre mot de passe" id="mdp">

            <p>Confirmer le mot de passe : </p>
                <input type="password" name="confirm_mdp" placeholder="Confirmez votre mot de passe" id="mdp2">
            <br>
            <p id="p_code" hidden>Si vous êtes prof, entrer le Prof'Code : </p><input type="password" name="profCode" placeholder="Entrez le Prof'Code" id="input_code" hidden><br>
            <input type="radio" id="1" name="role" value="1" class="input_radio" onchange="afficherCheckboxEtudiant(this)"><span>Étudiant</span>
            <input type="radio" id="2" name="role" value="2" class="input_radio" onchange="afficherCheckboxEnseignant(this)"><span>Professeur</span><br>
        </div>
        <input type="submit" value="S'inscrire" name="inscrire" class="button input_margin_bottom"><br>
        <a href="connexion.php">Se connecter</a>
    </form>

    <p id="p_erreur"></p>

</div>

<?php
    if(isset($_POST['inscrire'])) {
        VerifFormulaireInscription($_POST['role'], $_POST['nom'], $_POST['prenom'], $_POST['email'], $_POST['mdp'], $_POST['confirm_mdp'], $_POST['profCode'], $db);
    }
?>



</body>
</html>
