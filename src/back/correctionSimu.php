<?php
/**
 * Page affichant les questions et les réponses de l'étudiant
 * 
 * PHP version 8
 * 
 * @version 1.0
 * @author Thomas Sandra <Thomas.Sandra@uphf.fr>
 */
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../visu/creerSimuCSS.css">
    <script src="../fonctions/functions.js"></script>
    <title>Corriger Simulation</title>
</head>
<body>
    <?php include ('../visu/Banniere.html'); 
    require("../fonctions/functions.php");

    $scenarios = $db->prepare("SELECT * FROM simulation WHERE idScenario = ?");
    $scenarios->execute(array($_SESSION['idScenario']));
    $scenario = $scenarios->fetch();

    $afficheReponse = $db->prepare("SELECT * FROM reponse WHERE idScenario = ? AND idUtilisateur = ?");
    $afficheReponse->execute(array($_SESSION['idScenario'], $_SESSION['userId']));
    $reponses = $afficheReponse->fetchAll();
    ?>
    <div class="container">
        <p>Nom : <?php echo $scenario['nom']; ?></p>
        <p>Description : <?php echo $scenario['description']; ?></p>
        <form method="POST">
        	<?php foreach($reponses as $reponse): ?>
            	<input type="hidden" name="idQuestion" value=<?php echo $reponse['idQuestion']; ?> />
                <p><?php echo $reponse['question']; ?> : <?php echo $reponse['reponse']; ?> <input type="checkbox" name="reponse" /> <input type="text" name=name=<?php echo "commentaire" . $reponse['idReponse']; ?> placeholder="Entrez votre commentaire ici..." /></p>
            <?php endforeach; ?>
            <div class="container_button">
                <input type="submit" value="Accéder aux dossiers patient" class="button" name="submit">
                <input type="submit" value="Enregistrer et Quitter" name="back" class="button">
            </div>
        </form>
    </div>
    <?php if(isset($_POST['submit'])) {
    	$commentaire = $db->prepare("UPDATE reponse SET commentaire = ? WHERE idReponse = ?")
        foreach($reponses as $reponse) {
            $commentaire->execute(array($_POST['commentaire' . $reponse['idReponse']], $reponse['idReponse']));
            if($reponse == null) {
                insertDPI("reponse(idQuestion, idUtilisateur, idScenario, question)","(?,?,?,?)",array($question['idQuestion'],$_SESSION['idUtil'], $_SESSION['idScenario'], $question['question']), $db);
            } else {
                $query = $db->prepare("UPDATE reponse SET reponse = ? WHERE idQuestion = ? AND idScenario = ? AND idUtilisateur = ?");
                $query->execute(array($_POST['reponse' . $question['idQuestion']], $question['idQuestion'], $_SESSION['idScenario'], $_SESSION['idUtil']));
            }
        }
        page('selectionDPI.php');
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
        page("Simulation.php");
    } ?>
</body>
</html>
</body>