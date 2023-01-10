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

        <input type="text" name="nom" placeholder="Entrez un nom">

        <input class="bouton" type="submit" name="valider" value="Valider">
    </form>


<?php

    // récupération de idUtil
    $query = $db->prepare("SELECT idUtil FROM utilisateur WHERE nom = ?");
    $query->execute(array($_POST['nom']));
    $nom = $query->fetch();

    // selectionne tous les logs
    $query = $db->prepare("SELECT * FROM log");
    $query->execute();
    $logs = $query->fetchAll();

    if(($_POST['nom'] != "")) {
        $query = $db->prepare("SELECT * FROM log WHERE idUtil = ?");
        $query->execute(array($nom[0]));
        $logs2 = $query->fetchAll(); 
    }
    


    //selectionne les logs de connection
    $query = $db->prepare("SELECT * FROM log WHERE actions LIKE 'Connexion%'");
    $query->execute();
    $logs_connexion = $query->fetchAll();

    if(($_POST['nom'] != "")) {
        $query = $db->prepare("SELECT * FROM log WHERE actions LIKE 'Connexion%' AND idUtil = ?");
        $query->execute(array($nom[0]));
        $logs_connexion2 = $query->fetchAll();
    }


    //selectionne les logs de lancement de scénario
    $query = $db->prepare("SELECT * FROM log WHERE actions LIKE 'Lancement%'");
    $query->execute();
    $logs_lancement = $query->fetchAll();

    if(($_POST['nom'] != "")) {
        $query = $db->prepare("SELECT * FROM log WHERE actions LIKE 'Lancement%' AND idUtil = ?");
        $query->execute(array($nom[0]));
        $logs_lancement2 = $query->fetchAll();
    }


    //selectionne les logs de modification de scénario
    $query = $db->prepare("SELECT * FROM log WHERE actions LIKE 'Modification%'");
    $query->execute();
    $logs_modification_s = $query->fetchAll();

    if(($_POST['nom'] != "")) {
        $query = $db->prepare("SELECT * FROM log WHERE actions LIKE 'Modification%' AND idUtil = ?");
        $query->execute(array($nom[0]));
        $logs_modification_s2 = $query->fetchAll();
    }


    //selectionne les logs de suppression de DPI
    $query = $db->prepare("SELECT * FROM log WHERE actions LIKE 'Suppression du DPI%'");
    $query->execute();
    $logs_suppression_dpi = $query->fetchAll();

    if(($_POST['nom'] != "")) {
        $query = $db->prepare("SELECT * FROM log WHERE actions LIKE 'Suppression du DPI%' AND idUtil = ?");
        $query->execute(array($nom[0]));
        $logs_suppression_dpi2 = $query->fetchAll();
    }


    //selectionne les logs de suppression de scénarios
    $query = $db->prepare("SELECT * FROM log WHERE actions LIKE 'Suppression du sc%'");
    $query->execute();
    $logs_suppression_scenario = $query->fetchAll();

    if(($_POST['nom'] != "")) {
        $query = $db->prepare("SELECT * FROM log WHERE actions LIKE 'Suppression du sc%' AND idUtil = ?");
        $query->execute(array($nom[0]));
        $logs_suppression_scenario2 = $query->fetchAll();
    }

    
    $query = $db->prepare("SELECT * FROM utilisateur");
    $query->execute();
    $utilisateurs = $query->fetchAll();

?>

   

    <?php
        if(isset($_POST['type_log']))
        {
            if($_POST['type_log'] == "" && ($_POST['nom'] == "")) //tous les logs
            {
                foreach ($logs as $l) {
                    afficheUtilisateurs(array($l[2]), $db);
                    echo "<br/>" . $l[1] . "<br/> " . $l[3] . "<br/>";
                    echo "<br/>";
                }
            } 

            if(($_POST['type_log'] == "") && ($_POST['nom'] != "")) //tout les logs et seulement nom 
            {
                foreach ($logs2 as $l)
                {
                    afficheUtilisateurs(array($l[2]), $db);
                    echo "<br/>" . $l[1] . "<br/> " . $l[3] . "<br/>";
                    echo "<br/>";
                }
            } 

        
            if($_POST['type_log'] == "connexion" && ($_POST['nom'] == "")) //connexion
            {
                foreach ($logs_connexion as $l) {
                    afficheUtilisateurs(array($l[2]), $db);
                    echo "<br/>" . $l[1] . "<br/>" . $l[3] . "<br/>";
                    echo "<br/>";
                }
            }

            if($_POST['type_log'] == "connexion" && ($_POST['nom'] != "")) //connexion
            {
                foreach ($logs_connexion2 as $l) {
                    afficheUtilisateurs(array($l[2]), $db);
                    echo "<br/>" . $l[1] . "<br/>" . $l[3] . "<br/>"; // connexion et nom
                    echo "<br/>";
                }
            }



            if($_POST['type_log'] == "lancement" && ($_POST['nom'] == "")) //lancement
            {
                foreach($logs_lancement as $l)
                {
                    afficheUtilisateurs(array($l[2]), $db);
                    echo "<br/>" . $l[1] . "<br/> " . $l[3] . "<br/>"; // lancement et nom
                    echo "<br/>";
                }
            }

            if($_POST['type_log'] == "lancement" && ($_POST['nom'] != "")) 
            {
                foreach ($logs_lancement2 as $l) {
                    afficheUtilisateurs(array($l[2]), $db);
                    echo "<br/>" . $l[1] . "<br/>" . $l[3] . "<br/>";
                    echo "<br/>";
                }
            }


            if($_POST['type_log'] == "modification_scenario" && ($_POST['nom'] == "")) //modiciation scenario
            {
                foreach($logs_modification_s as $l)
                {
                    afficheUtilisateurs(array($l[2]), $db);
                    echo "<br/>" . $l[1] . "<br/> " . $l[3] . "<br/>"; // modification scenario et nom
                    echo "<br/>";
                }
            }

            if($_POST['type_log'] == "modification_scenario" && ($_POST['nom'] != "")) 
            {
                foreach ($logs_modification_s2 as $l) {
                    afficheUtilisateurs(array($l[2]), $db);
                    echo "<br/>" . $l[1] . "<br/>" . $l[3] . "<br/>";
                    echo "<br/>";
                }
            }


            if($_POST['type_log'] == "suppression_dpi" && ($_POST['nom'] == "")) //suppression DPI
            {
                foreach($logs_suppression_dpi as $l)
                {
                    afficheUtilisateurs(array($l[2]), $db);
                    echo "<br/>" .  $l[1] . "<br/> " . $l[3] . "<br/>";
                    echo "<br/>";
                }
            }

            if($_POST['type_log'] == "suppression_dpi" && ($_POST['nom'] != "")) // suppression DPI et nom
            {
                foreach ($logs_suppression_dpi2 as $l) {
                    afficheUtilisateurs(array($l[2]), $db);
                    echo "<br/>" . $l[1] . "<br/>" . $l[3] . "<br/>";
                    echo "<br/>";
                }
            }


            if($_POST['type_log'] == "suppression_scenario" && ($_POST['nom'] == "")) //suppression scenario
            {
                foreach($logs_suppression_scenario as $l)
                {
                    afficheUtilisateurs(array($l[2]), $db);
                    echo "<br/>" . $l[1] . "<br/>" . $l[3] . "<br/>";
                    echo "<br/>";
                }
            }

            if($_POST['type_log'] == "suppression_scenario" && ($_POST['nom'] != "")) // suppression scenario et nom
            {
                foreach ($logs_suppression_scenario2 as $l) {
                    afficheUtilisateurs(array($l[2]), $db);
                    echo "<br/>" . $l[1] . "<br/>" . $l[3] . "<br/>";
                    echo "<br/>";
                }
            }
        }
    ?>
    
</body>
</html>