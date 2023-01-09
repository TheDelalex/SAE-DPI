<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logs</title>
</head>
<body>

<?php

    require('../fonctions/connexion_DB.php');
    require('../fonctions/functions.php');

	include '../visu/BanniereAdmin.html';

    // selectionne tous les logs
    $query = $db->prepare("SELECT * FROM log");
    $query->execute();
    $logs = $query->fetchAll();


    //selectionne les logs de connection
    $query = $db->prepare("SELECT * FROM log WHERE actions LIKE 'Connexion%'");
    $query->execute();
    $logs_connexion = $query->fetchAll();


    //selectionne les logs de lancement de scénario
    $query = $db->prepare("SELECT * FROM log WHERE actions LIKE 'Lancement%'");
    $query->execute();
    $logs_lancement = $query->fetchAll();


    //selectionne les logs de modification de scénario
    $query = $db->prepare("SELECT * FROM log WHERE actions LIKE 'Modification%'");
    $query->execute();
    $logs_modification_s = $query->fetchAll();


    //selectionne les logs de suppression de DPI
    $query = $db->prepare("SELECT * FROM log WHERE actions LIKE 'Suppression du DPI%'");
    $query->execute();
    $logs_suppression_dpi = $query->fetchAll();


    //selectionne les logs de suppression de scénarios
    $query = $db->prepare("SELECT * FROM log WHERE actions LIKE 'Suppression du sc%'");
    $query->execute();
    $logs_suppression_scenario = $query->fetchAll();

    
    $query = $db->prepare("SELECT * FROM utilisateur");
    $query->execute();
    $utilisateurs = $query->fetchAll();

?>

    <form method="post">
        <select name="type_log">
            <option value="">-- Chosissez une catégorie --</option>
            <option value="connexion">Connexion</option>
            <option value="lancement">Lancement d'un scénario</option>
            <option value="modification_scenario">Modification d'un scénario</option>
            <option value="suppression_dpi">Suppression DPI</option>
            <option value="suppression_scenario">Suppression Scenario</option>
        </select>
        <input class="bouton" type="submit" name="valider" value="Valider">
    </form>

    <?php
        if(isset($_POST['type_log']))
        {
            if($_POST['type_log'] == "") //tous les logs
            {
                foreach ($logs as $l) {
                    afficheUtilisateurs(array($l[2]), $db);
                    echo "<br/>" . $l[1] . "<br/> " . $l[3] . "<br/>";
                    echo "<br/>";
                }
            }

        
            if($_POST['type_log'] == "connexion") //connexion
            {
                foreach ($logs_connexion as $l) {
                    afficheUtilisateurs(array($l[2]), $db);
                    echo "<br/>" . $l[1] . "<br/>" . $l[3] . "<br/>";
                    echo "<br/>";
                }
            }


            if($_POST['type_log'] == "lancement") //lancement
            {
                foreach($logs_lancement as $l)
                {
                    afficheUtilisateurs(array($l[2]), $db);
                    echo "<br/>" . $l[1] . "<br/> " . $l[3] . "<br/>";
                    echo "<br/>";
                }
            }


            if($_POST['type_log'] == "modification_scenario") //modiciation scenario
            {
                foreach($logs_modification_s as $l)
                {
                    afficheUtilisateurs(array($l[2]), $db);
                    echo "<br/>" . $l[1] . "<br/> " . $l[3] . "<br/>";
                    echo "<br/>";
                }
            }


            if($_POST['type_log'] == "suppression_dpi") //suppression DPI
            {
                foreach($logs_suppression_dpi as $l)
                {
                    afficheUtilisateurs(array($l[2]), $db);
                    echo "<br/>" .  $l[1] . "<br/> " . $l[3] . "<br/>";
                    echo "<br/>";
                }
            }


            if($_POST['type_log'] == "suppression_scenario") //suppression scenario
            {
                foreach($logs_suppression_scenario as $l)
                {
                    afficheUtilisateurs(array($l[2]), $db);
                    echo "<br/>" . $l[1] . "<br/>" . $l[3] . "<br/>";
                    echo "<br/>";
                }
            }
        }
    ?>
    
</body>
</html>