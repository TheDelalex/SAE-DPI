<?php

// Inclure les fonctions
require_once("../Model/connexion_DB.php");
require_once("../Model/functions.php");
require("functions.php");

error_reporting(E_ALL);
ini_set("display_errors", 1);

if(session_cache_expire() == 0) {
    session_destroy();
}

function addHisto($histo, $page, $db) {
    // Si l'utilisateur est un professeur, ajout de l'historique dans la table historiquesoins
    if($_SESSION['role'] == 2) {
        insertInto("historiquesoins(soin, ipp, idScenario)", "(?, ?, ?)", array($histo, $_SESSION['ipp'], $_SESSION['idScenario']), $db);
    }
    // Sinon, si l'utilisateur est un étudiant, ajout de l'historique dans la table historiquesimu
    else {
        insertInto("historiquesimu(soin, ipp, idScenario, idUtilisateur)", "(?, ?, ?, ?)", array($histo, $_SESSION['ipp'], $_SESSION['idScenario'], $_SESSION['idUtil']), $db);
    }
    // Redirection vers la page diagrammeSoins.php
    page($page);
}


require_once("../View/addHisto.php");


?>