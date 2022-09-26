<?php
require("functions.php");
session_start();
?>

<!DOCTYPE html>

<html lang="fr">
<head>
    <title>Page d'inscription</title>
    <meta charset="UTF-8">
</head>
<body>
<form method="post">
    <input type="radio" id="1" name="role" value="1">Étudiant
    <input type="radio" id="2" name="role" value="2">Professeur
    <p>Nom : <input type="text" name="nom"><br></p>
    <p>Prénom : <input type="text" name="prenom"><br></p>
    <p>Adresse email : <input type="text" name="email"></p>
    <p>Mot de passe : <input type="password" name="mdp"></p>
    <p>Confirmer le mot de passe : <input type="password" name="confirm_mdp"></p>
    <input type="submit" value="S'inscrire" name="inscrire">
</form>

<?php
if(isset($_POST['inscrire'])) {
    if($_POST['role'] == "2") {
        echo "<form method='POST'><p>Veuillez entrer le Prof'Code : <input type='password' name='profCode' /><<input type='submit' name='envoyer' value='Envoyer' /></p></form>";
        if(isset($_POST['envoyer']) && $_POST['profCode'] == '589203') {
            $role = intval($_POST['role']);
            $name = htmlspecialchars($_POST['nom']);
            $surname = htmlspecialchars($_POST['prenom']);
            $mail = htmlspecialchars($_POST['email']);
            $password = sha1($_POST['mdp']);
            $confirmPassword = sha1($_POST['confirm_mdp']);
            inscription($surname, $name, $role, $mail, $password, $confirmPassword, $db);
        }
    }
    $role = intval($_POST['role']);
    $name = htmlspecialchars($_POST['nom']);
    $surname = htmlspecialchars($_POST['prenom']);
    $mail = htmlspecialchars($_POST['email']);
    $password = sha1($_POST['mdp']);
    $confirmPassword = sha1($_POST['confirm_mdp']);
    inscription($surname, $name, $role, $mail, $password, $confirmPassword, $db);
}
?>
</body>
</html>
