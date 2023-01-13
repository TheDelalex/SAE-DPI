<?php
/**
 * Page affichant les questions et les réponses de l'étudiant
 * 
 * PHP version 8
 * 
 * @version 1.0
 * @author Thomas Sandra <Thomas.Sandra@uphf.fr>
 */

// Inclure le fichier 'Banniere.html' et le fichier 'functions.php'
include ('../visu/Banniere.html');
require ("../fonctions/functions.php");

// Préparer et exécuter une requête SQL pour récupérer les informations d'un scénario avec un idScenario spécifique de la table 'simulation'
$scenarios = $db->prepare("SELECT * FROM simulation WHERE idScenario = ?");
$scenarios->execute(array($_SESSION['idScenario']));
$scenario = $scenarios->fetch();

// Préparer et exécuter une autre requête SQL pour récupérer les lignes de la table 'reponse' qui correspondent à l'idScenario courant et l'idUtilisateur de l'utilisateur que l'on veut corriger
$afficheReponse = $db->prepare("SELECT * FROM reponse WHERE idScenario = ? AND idUtilisateur = ?");
$afficheReponse->execute(array($_SESSION['idScenario'], $_SESSION['userId']));
$reponses = $afficheReponse->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../visu/creerSimuCSS.css">
    <script src="../fonctions/functions.js"></script>
    <title>Correction Simulation</title>
</head>
<body>
    <div class="container">
        <p>Nom : <?php echo $scenario['nom']; ?></p>
        <p>Description : <?php echo $scenario['description']; ?></p>
        <form method="POST">
        	<?php 
            // Générer un formulaire HTML qui contient un champ caché pour chaque question, avec l'idQuestion en tant que valeur, et une case à cocher et un champ de texte pour chaque réponse
            foreach($reponses as $reponse): ?>
            	<input type="hidden" name="idQuestion" value=<?php echo $reponse['idQuestion']; ?> />
                <p><?php echo $reponse['question']; ?> : <?php echo $reponse['reponse']; ?> <input type="checkbox" name=<?php echo "correct" . $reponse['idReponse']; ?> /> <?php if($_SESSION['visu'] == 'off'): ?>
                <input type="text" name=<?php echo "commentaire" . $reponse['idReponse']; ?> placeholder="Entrez votre commentaire ici..." <?php echo $reponse['commentaire'] == null ? "" : "value = ".$reponse['commentaire']; ?> /></p>
            <?php else: ?>
                <?php echo $reponse['commentaire']; ?>
            <?php endif; ?>
            <?php endforeach; ?>
            <div class="container_button">
                <input type="submit" value="Accéder aux dossiers patient" class="button" name="submit">
                <input type="submit" <?php echo $_SESSION['role'] == 2 ? "value='Enregistrer et Quitter'" : "value='Quitter'"; ?> name="back" class="button">
            </div>
        </form>
    </div>
    <?php
    // Si le bouton 'Accéder aux dossiers patient' est cliqué, boucler sur toutes les réponses et exécuter une requête SQL pour mettre à jour les champs 'commentaire' et 'correct' de la table 'reponse' pour chaque réponse
    if(isset($_POST['submit'])) {
        if($_SESSION['role'] == 2) {
    	   $commentaire = $db->prepare("UPDATE reponse SET commentaire = ?, correct = ? WHERE idReponse = ?");
            foreach($reponses as $reponse) {
                if(empty($_POST['correct' . $reponse['idReponse']])) {
                    $commentaire->execute(array($_POST['commentaire' . $reponse['idReponse']], 0, $reponse['idReponse']));
                } else {
                $commentaire->execute(array($_POST['commentaire' . $reponse['idReponse']], 1, $reponse['idReponse']));
                }
            }
        }
        page('selectionDPI.php');
    }
    // Si le bouton 'Enregistrer et Quitter' est cliqué, boucler sur toutes les réponses et exécuter une requête SQL pour mettre à jour le champ 'commentaire' et 'correct' de la table 'reponse' pour chaque réponse
    if(isset($_POST['back'])) {
        if($_SESSION['role'] == 2) {
            $commentaire = $db->prepare("UPDATE reponse SET commentaire = ?, correct = ? WHERE idReponse = ?");
            foreach($reponses as $reponse) {
                if(empty($_POST['correct' . $reponse['idReponse']])) {
                    $commentaire->execute(array($_POST['commentaire' . $reponse['idReponse']], 0, $reponse['idReponse']));
                } else {
                    $commentaire->execute(array($_POST['commentaire' . $reponse['idReponse']], 1, $reponse['idReponse']));
                }
            }
        }
        page("Simulation.php");
    } ?>
</body>
</html>
</body>