<?php
require("functions.php");
session_start();
?>

<!DOCTYPE html>

<html lang="fr">
<head>
    <title>Page d'inscription</title>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="inscription.css">
    <script src="inscription.js"></script>
    <meta name="viewport" content="width=device-width, user-scalable=no">

</head>
<body>

<h1>Inscription</h1>

<div class="container main">
    <form method="post">
        <p>Nom : </p><input type="text" name="nom" placeholder="Entrez votre prénom"><br>
        <p>Prénom : </p><input type="text" name="prenom" placeholder="Entrez votre prénom"><br>
        <p>Adresse email : </p><input type="text" name="email" placeholder="Entrez votre email">
        <p>Mot de passe : </p><input type="password" name="mdp" placeholder="Entrez votre mot de passe">
        <p>Confirmer le mot de passe : </p><input type="password" name="confirm_mdp" placeholder="Confirmez votre mot de passe"><br>
        <p id="p_code" hidden>Si vous êtes prof, entrer le Prof'Code : </p><input type="password" name="profCode" placeholder="Entrez le Prof'Code" id="input_code" hidden><br>
        <input type="radio" id="1" name="role" value="1" class="input_radio" onchange="afficherCheckboxEtudiant(this)"><span>Étudiant</span>
        <input type="radio" id="2" name="role" value="2" class="input_radio" onchange="afficherCheckboxEnseignant(this)"><span>Professeur</span><br>
        <input type="submit" value="S'inscrire" name="inscrire" class="button input_margin_bottom"><br>
        <a href="connexion.php">Se connecter</a>
    </form>

    <a href="support_technique.php" class="a_img"><img src="support_technique.png"></a>
</div>

<?php
if(isset($_POST['inscrire'])) {
    if($_POST['role'] == "1" || ($_POST['role'] == "2" && $_POST['profCode'] == '589203')){
        $role = intval($_POST['role']);
        $name = htmlspecialchars($_POST['nom']);
        $surname = htmlspecialchars($_POST['prenom']);
        $mail = htmlspecialchars($_POST['email']);
        $password = $_POST['mdp'];
        $confirmPassword = $_POST['confirm_mdp'];
        inscription($surname, $name, $role, $mail, $password, $confirmPassword, $db);
    }
}
?>
</body>
</html>
