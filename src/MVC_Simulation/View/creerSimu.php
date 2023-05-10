<?php
/**
 * Page permettant d'afficher les simulations au utilisateur et permettant au prof d'entrer dans la création d'un scénario
 * 
 * PHP version 8
 * 
 * @version 1.0
 * @author Théo Vesque <theo.vesque@uphf.fr>
 * @author Alexandre Delloue <alexandre.delloue@uphf.fr>
 * @author Thomas Sandra <Thomas.Sandra@uphf.fr>
 */

// Inclure les fonctions
require_once("../Model/connexion_DB.php");
require_once("../Model/creerSimu.php");

error_reporting(E_ALL);
ini_set("display_errors", 1);

if(session_cache_expire() == 0) {
    session_destroy();
} 
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../View/CSS/creerSimuCSS.css">
    <script src="../functions.js"></script>
    <title>Créer Simulation</title>
</head>
<body>
    <?php
    // Inclut le contenu de la bannière dans la page
    include '../View/Banniere.html';
    ?>
    <h1>Créer une simulation</h1>
    <div class="container">
    <form method="POST">
            <input type="text" placeholder="Nom du Scenario" name="name" class="input_message">
            <input type="text" placeholder="Mot de Passe" name="acces" class="input_mdp">
            <textarea rows="4" cols="50" name="description" placeholder="Entrez votre description ..." class="input_description"></textarea>
            <div id="newQ">
                <!-- Ajout des nouvelles questions dans cette div-->
            </div>
        <div class="center">
            <p>Voulez-vous publier votre scénario aux étudiants ?</p>
            <label class="switch">
                <input type="checkbox" name="etat" value="on">
                <span class="slider"></span>
            </label>
        </div>
        <div class="container_button">
            <input type="submit" value="Accéder aux dossiers patient" class="button" name="submit">
            <input type="submit" value="Quitter et Sauvegarder" name="back" class="button">
        </div>
        <div class="center">
            <input type="button" value="Ajouter une Question" name="addQ" class="button" onclick="addQuestion()">
            <input type="submit" value="Annuler" name="cancel" class="button">
        </div>
    </form>
    </div>
    <?php
    // Vérifie si le formulaire a été soumis
    if(isset($_POST['back']) || isset($_POST['submit'])){
        $idscenario = updateScenarioInfos($_POST['acces'], $_POST['name'], $_SESSION['idUtil'], $_POST['description'], $_POST['etat'], $db);
        updateScenarioInfos($_POST['acces'], $_POST['name'], $_SESSION['idUtil'], $_POST['description'], $_POST['etat'], $db);

        // Vérifie s'il y a des questions dans le formulaire
        $ok = true;
        $j=0;
        // Ajoute chaque question à la base de données
        while ($ok) {
            $question=$_POST["question".$j];
            if($question != NULL){
                addQuestions($question, $_SESSION['idUtil'], $db);
                $j++;
            }
            else {
                $ok = false;
            }
        // Redirige vers la page des dossiers patients si le bouton "Accéder aux dossiers patient" a été cliqué
        if (isset($_POST['submit'])){
            $_SESSION['idScenario'] = $idscenario;
            pageCreerSimu("selectionDPI.php");
        }
        // Sinon, redirige vers la page de création de simulation
        else{
            pageCreerSimu("Simulation.php");
        }
    }
    }
    // Si le bouton "Annuler" a été cliqué, redirige vers la page de création de simulation
    if(isset($_POST['cancel'])){
        pageCreerSimu("Simulation.php"); 
    }

	?>
</body> 
</html>