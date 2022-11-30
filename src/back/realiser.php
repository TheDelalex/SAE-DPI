<?php 
/**
 * Page permettant au professeur de crée une simulation pour les étudiants
 * 
 * PHP version 8
 * 
 * @version 1.0
 * @author Thomas Sandra <thomas.sandra@uphf.fr>
 */
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../visu/creerSimuCSS.css">
    <script src="../fonctions/functions.js"></script>
    <title>Réaliser Simulation</title>
</head>
<body>
    <?php include ('../visu/Banniere.html');
    require("../fonctions/connexion_DB.php");
    session_start();

    $scenarios = $db->prepare("SELECT * FROM simulation WHERE idScenario = ?");
    $scenarios->execute(array($_SESSION['idScenario']));
    $scenario = $scenarios->fetch();

    $afficheQuestion = $db->prepare("SELECT * FROM questions WHERE idScenario = ?");
    $afficheQuestion->execute(array($_SESSION['idScenario']));
    $questions = $afficheQuestion->fetchAll();
    ?>
    <div class="container">
        <p>Nom : <?php echo $scenario['nom']; ?></p>
        <p>Description : <?php echo $scenario['description']; ?></p>
        <form method="POST">
            <?php foreach($questions as $question): ?>
                <input type="hidden" name="idQuestion" value=<?php echo $question['idQuestion']; ?> />
                <p><?php echo $question['Qscenario']; ?> : <input type="text" name="reponse" /></p>
            <?php endforeach; ?>
            <div class="container_button">
                <!--<input type="submit" value="ajouter un dossier patient" class="button" name="addPatient">
                <input type="button" value="supprimer un dossier patient" class="button">-->
                <input type="submit" value="Accéder aux dossiers patient" class="button" name="submit">
                <input type="submit" value="Quitter et Sauvegarder" name="back" class="button">
            </div>
        </form>
    </div>
</body>
</html>