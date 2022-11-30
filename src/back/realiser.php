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
    require("../fonctions/functions");
    session_start();

    $scenarios = $db->prepare("SELECT * FROM simulation WHERE idScenario = ?");
    $scenarios->execute(array($_SESSION['idScenario']));
    $scenario = $scenarios->fetch();

    $afficheQuestion = $db->prepare("SELECT * FROM questions WHERE idScenario = ?");
    $afficheQuestion->execute(array($_SESSION['idScenario']));
    $questions = $afficheQuestion->fetchAll();

    $delete = $db->prepare("DELETE FROM reponse WHERE idQuestion = ? AND idUtilisateur = ? AND idScenario = ?");
    $delete->execute(array($question['idQuestion'], $_SESSION['idUtil'], $_SESSION['idScenario']));

    $query = $db->prepare("INSERT INTO reponse(idQuestion, idUtilisateur, idScenario, question) VALUES (?,?,?)");
    foreach($questions as $question) {
        $query->execute(array($question['idQuestion'],$_SESSION['idUtil'], $_SESSION['idScenario'], $question['question']));
    }

    $afficheReponse = $db->prepare("SELECT * FROM reponse WHERE idUtilisateur = ? AND idScenario = ?");
    $afficheQuestion->execute(array($_SESSION['idUtil'], $_SESSION['idScenario']));
    $reponses = $afficheReponse->fetchAll();
    ?>
    <div class="container">
        <p>Nom : <?php echo $scenario['nom']; ?></p>
        <p>Description : <?php echo $scenario['description']; ?></p>
        <form method="POST">
            <?php foreach($reponses as $reponse): ?>
                <input type="hidden" name="idQuestion" value=<?php echo $reponse['idQuestion']; ?> />
                <p><?php echo $reponse['Qscenario']; ?> : <input type="text" name=<?php echo "reponse" . $reponse['idQuestion']; ?> <?php echo $reponse['reponse'] == null ? "" : "value = ".$reponse['reponse']; ?> /></p>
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