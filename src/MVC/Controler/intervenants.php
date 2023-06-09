<?php

// Inclure les fonctions
require_once("../Model/connexion_DB.php");
require_once("../Model/functions.php");
require("functions.php");



if(session_cache_expire() == 0) {
    session_destroy();
}

$soins = selectWhere("*", "historiquesoins", "ipp = ? AND idScenario = ?", array($_SESSION['ipp'], $_SESSION['idScenario']), true, $db);
$data = selectWhere("*", "intervenant", "ipp = ? AND idScenario = ?", array($_SESSION['ipp'], $_SESSION['idScenario']), true, $db);
$value = selectWhere("*", "intervenant_simu", "ipp = ? AND idScenario = ? AND idUtilisateur = ?", array($_SESSION['ipp'], $_SESSION['idScenario'], $_SESSION['idUtil']), true, $db);
$selectIdCreateur = selectWhere("*", "patientsimu", "ipp = ? AND idUtilisateur = ?", array($_SESSION['ipp'], $_SESSION['idUtil']), true, $db);



require_once("../View/intervenants.php");


?>