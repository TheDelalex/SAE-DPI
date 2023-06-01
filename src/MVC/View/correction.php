<?php
/**
 * Page affichant les étudiants ayant répondu au scénario
 * 
 * PHP version 8
 * 
 * @version 1.0
 * @author Thomas Sandra <Thomas.Sandra@uphf.fr>
 */

require_once("../Model/connexion_DB.php");


//On se connecte à la base de données et on pépare la requête pour sélectionner les étudiants ayant accédé au scénario
$idsEtu = selectWhere("*", "simuaccess", "idScenario = ? AND access = 1", array($_SESSION['idScenario']), true, $db);

// On prépare la requête pour récupérer les informations sur un étudiant à partir de son ID
$select = $db->prepare("SELECT * FROM utilisateur WHERE idUtil = ?");
?>


<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="website icon" href="../visu/UPHF_logo.png">
    <title>Correction</title>
    <link rel="stylesheet" href="../View/simulation.css">
</head>

<body>
    <h1>Correction</h1>
    <?php
    require(userConnected());
    // Pour chaque étudiant ayant accédé au scénario
    foreach($idsEtu as $idEtu):
        // On exécute la requête pour récupérer les informations sur l'étudiant
        $select->execute(array($idEtu['idUtilisateur']));
        $etudiant = $select->fetch();

        // On affiche un formulaire avec le nom et le prénom de l'étudiant et un bouton pour sélectionner l'étudiant
        ?>

        <form method="POST">
            <div class="item">
                <p><input type="hidden" name="id" value=<?php echo $etudiant['idUtil']; ?> />
                <?php echo $etudiant['prenom']; ?> <?php echo $etudiant['nom']; ?>
                <input type="submit" name="submit" value="Choisir Étudiant" class="bouton"/></p>
            </div>
        </form>
    <?php endforeach;

    // Si le bouton "Choisir Étudiant" est cliqué
    if($_POST['submit']) {
        // On enregistre l'ID de l'étudiant sélectionné en session
        $_SESSION['userId'] = $_POST['id'];
        // On redirige vers la page de correction de scénario
        page("correctionSimu.php");
    }
    ?>
</body>
</html>