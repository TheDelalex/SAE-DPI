<?php 
/**
 * Page permettant au professeur de créer une simulation pour les étudiants
 * 
 * PHP version 8
 * 
 * @version 1.1
 * @author Thomas Sandra <thomas.sandra@uphf.fr>
 * @author Théo Vesque <theo.vesque@uphf.fr>
 * @author Anthony Williame <anthony.williame@uphf.fr>
 */

// Affiche les erreurs dans le navigateur
error_reporting(E_ALL);
ini_set("display_errors", 1);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../visu/creerSimuCSS.css">
    <script src="../fonctions/functions.js"></script>
    <title>Créer Simulation</title>
</head>
<body>
    <?php
    // Inclut le contenu de la bannière dans la page
    include('../visu/Banniere.html');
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
    // Inclut les fonctions utilisées dans la page
    require("../fonctions/functions.php");
    // Vérifie si le formulaire a été soumis
    if(isset($_POST['back']) || isset($_POST['submit'])){
        // Récupère les données du formulaire
        $mdp = $_POST['acces'];
        $name=$_POST['name'];
        $idC=$_SESSION['idUtil'];
        $desc=$_POST['description'];
        // Vérifie si la case "publier" a été cochée
        if($_POST['etat']=='on'){
            $etat=1;
        }
        // Sinon, la simulation restera privée
        else{
            $etat=0;
        }
        // Si aucun nom n'a été entré, utilise un nom par défaut
        if ($name==null){
            $name="ScenarioSansNom";
        }
        // Récupère l'ID du dernier scénario créé
        $sql_requete=$db->prepare("SELECT max(idScenario) FROM simulation");
        $sql_requete->execute();
        $idscenario=$sql_requete->fetch()[0];
        // Met à jour les informations du scénario avec les données du formulaire
        $sql=$db->prepare("UPDATE simulation SET nom=?,cle=?,etat=?,`description`=? WHERE idScenario=?");
        $sql->execute(array($name,$mdp,$etat,$desc,$idscenario));
        // Vérifie s'il y a des questions dans le formulaire
        $ok = true;
        $j=0;
        // Ajoute chaque question à la base de données
        while ($ok) {
            $question=$_POST["question".$j];
            if($question != NULL){
                addQuestions($question, $idscenario, $db);
                $j++;
            }
            else {
                $ok = false;
            }
        // Redirige vers la page des dossiers patients si le bouton "Accéder aux dossiers patient" a été cliqué
        if (isset($_POST['submit'])){
            $_SESSION['idScenario'] = $idscenario;
            page("selectionDPI.php");
        }
        // Sinon, redirige vers la page de création de simulation
        else{
            page("Simulation.php");
        }
    }
    }
    // Si le bouton "Annuler" a été cliqué, redirige vers la page de création de simulation
    if(isset($_POST['cancel'])){
        page("Simulation.php"); 
    }


	?>
</body> 
</html>