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
 */

// Inclusion du fichier contenant les fonctions
require("../fonctions/functions.php");

?>

<!DOCTYPE html>

<html lang="fr">
<head>
    <title>Page d'inscription</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../visu/connexion.css">
    <script src="../fonctions/functions.js"></script>

</head>
<body>

<h1>Dossier Patient Informatisé</h1>

<div class="container main">
    <div class="titre">
        <h2>Inscription</h2>
    </div>
    <form method="post">
        <div class="info_input">
            <p>Nom : </p><input type="text" name="nom" placeholder="Entrez votre nom"><br>
            <p>Prénom : </p><input type="text" name="prenom" placeholder="Entrez votre prénom"><br>
            <p>Adresse email : </p><input type="text" name="email" placeholder="Entrez votre email">
            <p>Mot de passe : </p><input type="password" name="mdp" placeholder="Entrez votre mot de passe">
            <p>Confirmer le mot de passe : </p><input type="password" name="confirm_mdp" placeholder="Confirmez votre mot de passe"><br>
            <p id="p_code" hidden>Si vous êtes prof, entrer le Prof'Code : </p><input type="password" name="profCode" placeholder="Entrez le Prof'Code" id="input_code" hidden><br>
            <input type="radio" id="1" name="role" value="1" class="input_radio" onchange="afficherCheckboxEtudiant(this)"><span>Étudiant</span>
            <input type="radio" id="2" name="role" value="2" class="input_radio" onchange="afficherCheckboxEnseignant(this)"><span>Professeur</span><br>
        </div>
        <input type="submit" value="S'inscrire" name="inscrire" class="button input_margin_bottom"><br>
        <a href="connexion.php">Se connecter</a>
    </form>

    <a href="support_technique.php" class="support"><img src="../visu/support_technique.png" alt="icon support technique"></a>
</div>

<?php
// Vérifie si le formulaire a été soumis
if(isset($_POST['inscrire'])) {
    // Si le rôle sélectionné est "étudiant" ou le rôle sélectionné est "professeur" et que le champ "Prof'Code" est correct
    if($_POST['role'] == "1" || ($_POST['role'] == "2" && $_POST['profCode'] == '589203')){
        // Conversion du rôle en entier
        $role = intval($_POST['role']);
        // Sanitation des données du nom et du prénom
        $name = htmlspecialchars($_POST['nom']);
        $surname = htmlspecialchars($_POST['prenom']);
        // Sanitation de l'adresse email
        $mail = htmlspecialchars($_POST['email']);
        // Récupération du mot de passe et de la confirmation du mot de passe
        $password = $_POST['mdp'];
        $confirmPassword = $_POST['confirm_mdp'];
        // Appel de la fonction pour demander la validation de l'inscription
        demanderValidation($surname, $name, $role, $mail, $password, $confirmPassword, $db);
    }
}
?>
</body>
</html>
