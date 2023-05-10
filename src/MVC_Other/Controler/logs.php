<?php
/**
 * Page contenant les actions que les utilisateurs ont effectués sur le site
 * 
 * PHP version 8
 * 
 * @version 1.0
 * @author Thomas Sandra <thomas.sandra@uphf.fr>
 */
require("../Model/connexion_DB.php");
require("../Model/functions.php");

function recupval($name, $db) {
    $nom = selectWhere("idUtil", "utilisateur", "nom = ?", array($name), false, $db);

    // selectionne tous les logs
    $logs = select("*", "log", true, $db);
    $logs2 = selectWhere("*", "log", "idUtil = ?", array($nom[0]), true, $db);

    //selectionne les logs de connection
    $logs_connexion = selectWhereWithoutValues("*", "log", "actions LIKE 'Connexion%'", true, $db);
    if($name != "") {
        $logs_connexion2 = selectWhere("*", "log", "actions LIKE 'Connexion%' AND idUtil = ?", array($nom[0]), true, $db);
    } else {
        $logs_connexion2 = null;
    }

    //selectionne les logs de lancement de scénario
    $logs_lancement = selectWhereWithoutValues("*", "log", "actions LIKE 'Lancement%'", true, $db);
    if($name != "") {
        $logs_lancement2 = selectWhere("*", "log", "actions LIKE 'Lancement%' AND idUtil = ?", array($nom[0]), true, $db);
    } else {
        $logs_lancement2 = null;
    }

    //selectionne les logs de modification de scénario
    $logs_modification_s = selectWhereWithoutValues("*", "log", "actions LIKE 'Modification%'", true, $db);
    if($name != "") {
        $logs_modification_s2 = selectWhere("*", "log", "actions LIKE 'Modification%' AND idUtil = ?", array($nom[0]), true, $db);
    } else {
        $logs_modification_s2 = null;
    }

    //selectionne les logs de suppression de DPI
    $logs_suppression_dpi = selectWhereWithoutValues("*", "log", "actions LIKE 'Suppression du DPI%'", true, $db);
    if($name != "") {
        $logs_suppression_dpi2 = selectWhere("*", "log", "actions LIKE 'Suppression du DPI%' AND idUtil = ?", array($nom[0]), true, $db);
    } else {
        $logs_suppression_dpi2 = null;
    }

    //selectione les logs de suppression de scénarios
    $logs_suppression_scenario = selectWhereWithoutValues("*", "log", "actions LIKE 'Suppression du sc%'", true, $db);
    if($name != "") {
        $logs_suppression_scenario2 = selectWhere("*", "log", "actions LIKE 'Suppression du sc%' AND idUtil = ?", array($nom[0]), true, $db);
    } else {
        $logs_suppression_scenario2 = null;
    }

    $utilisateurs = select("*", "utilisateur", true, $db);

    return [$nom, $logs, $logs2, $logs_connexion, $logs_connexion2, $logs_lancement, $logs_lancement2, $logs_modification_s, $logs_modification_s2, $logs_suppression_dpi, $logs_suppression_dpi2, $logs_suppression_scenario, $logs_suppression_scenario2, $utilisateurs];
}

function afficheUtilisateurs($values, $db) {
    $afficheUtilisateurs = selectWhere("prenom, nom", "utilisateur", "idUtil = ?", $values, false, $db);
    return "<strong>Nom</strong> : " . $afficheUtilisateurs[1] . " " . $afficheUtilisateurs[0] . " ";
}

require("../View/logs.php");

?>