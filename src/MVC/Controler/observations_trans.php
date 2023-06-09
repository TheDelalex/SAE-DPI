<?php

// Inclure les fonctions
require_once("../Model/connexion_DB.php");
require_once("../Model/functions.php");
require("functions.php");



if(session_cache_expire() == 0) {
    session_destroy();
}

$selectIdCreateur = selectWhere("*", "patientsimu", "ipp = ? AND idUtilisateur = ?", array($_SESION['ipp'], $_SESSION['idUtil']), true, $db);

function deleteObservetrans($ipp, $idscenario, $db) {
    deleteWhere("observetrans", "ipp = ? AND idScenario = ?", array($ipp, $idscenario), $db);
}

function deleteObservetransSimu($ipp, $idscenario, $db) {
    deleteWhere("observetrans_simu", "ipp = ? AND idScenario = ?", array($ipp, $idscenario), $db);
}

require_once("../View/observations_trans.php");

?>