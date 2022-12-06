<?php 
/**
 * Page permettant aux étudiants d'accéder à un scénario pour répondre aux questions où modifier les DPI du scénario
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
    require("../fonctions/functions.php"); 
    session_start();

    $scenarios = $db->prepare("SELECT * FROM simulation WHERE idScenario = ?");
    $scenarios->execute(array($_SESSION['idScenario']));
    $scenario = $scenarios->fetch();

    $afficheQuestion = $db->prepare("SELECT * FROM questions WHERE idScenario = ?");
    $afficheQuestion->execute(array($_SESSION['idScenario']));
    $questions = $afficheQuestion->fetchAll();
    ?>
    <div class="container">
        <!-- visibilité du scénario pour l'étudiant -->
        <p>Nom : <?php echo $scenario['nom']; ?></p>
        <p>Description : <?php echo $scenario['description']; ?></p>
        <form method="POST">
            <!-- Si l'utilisateur a déjà entré les réponses, elles seront affichés dans les input, sinon il pourra les rentrés -->
            <?php $afficheReponse = $db->prepare("SELECT * FROM reponse WHERE idUtilisateur = ? AND idScenario = ? AND idQuestion = ?"); ?>
            <?php foreach($questions as $question): ?>
                <?php $afficheReponse->execute(array($_SESSION['idUtil'], $_SESSION['idScenario'], $question['idQuestion']));
                $reponse = $afficheReponse->fetch(); ?>
                <input type="hidden" name="idQuestion" value=<?php echo $question['idQuestion']; ?> />
                <p><?php echo $question['Qscenario']; ?> : <input type="text" name=<?php echo "reponse" . $question['idQuestion']; ?> <?php echo $reponse == null ? "" : "value = ".$reponse['reponse']; ?> /></p>
            <?php endforeach; ?>
            <div class="container_button">
                <!-- Le bouton accéder aux dossiers patient permettra à l'utilisateur de voir tous les patients du scénario-->
                <input type="submit" value="Accéder aux dossiers patient" class="button" name="submit">
                <!-- Le bouton Enregistrer et Quitter enregistrera toute les données que l'utilisateur a ajouté au scénario (réponses, modification de dossier patient) et retourna sur la page de toutes les simulations (cette action ne permettra plus à l'étudiant de modifier quoi que ce soit donc fermera le scénario) -->
                <input type="submit" value="Enregistrer et Quitter" name="back" class="button">
            </div>
        </form>
    </div>
    <?php if(isset($_POST['submit'])) {
        foreach($questions as $question) {
            $afficheReponse->execute(array($_SESSION['idUtil'], $_SESSION['idScenario'], $question['idQuestion']));
            $reponse = $afficheReponse->fetch();
            if($reponse == null) {
                insertDPI("reponse(idQuestion, idUtilisateur, idScenario, question)","(?,?,?,?)",array($question['idQuestion'],$_SESSION['idUtil'], $_SESSION['idScenario'], $question['question']), $db);
            } else {
                $query = $db->prepare("UPDATE reponse SET reponse = ? WHERE idQuestion = ? AND idScenario = ? AND idUtilisateur = ?");
                $query->execute(array($_POST['reponse' . $question['idQuestion']], $question['idQuestion'], $_SESSION['idScenario'], $_SESSION['idUtil']));
            }
        }
        header('Location: selectionDPI.php');
    }
    if(isset($_POST['back'])) {
        foreach($questions as $question) {
            $afficheReponse->execute(array($_SESSION['idUtil'], $_SESSION['idScenario'], $question['idQuestion']));
            $reponse = $afficheReponse->fetch();
            if($reponse == null) {
                insertDPI("reponse(idQuestion, idUtilisateur, idScenario, question)","(?,?,?,?)",array($question['idQuestion'],$_SESSION['idUtil'], $_SESSION['idScenario'], $question['question']), $db);
            } else {
                $query = $db->prepare("UPDATE reponse SET reponse = ? WHERE idQuestion = ? AND idScenario = ? AND idUtilisateur = ?");
                $query->execute(array($_POST['reponse' . $question['idQuestion']], $question['idQuestion'], $_SESSION['idScenario'], $_SESSION['idUtil']));
            }
        }
        insertDPI("simuaccess(idScenario,idUtilisateur,access)", "(?,?,?)", array($_SESSION['idScenario'], $_SESSION['idUtil'], 1), $db);
        header("Location: Simulation.php");
    } ?>
</body>
</html>