<?php

// Inclure les fonctions
require_once("../Model/connexion_DB.php");
require_once("../Model/functions.php");
require_once("functions.php");

error_reporting(E_ALL);
ini_set("display_errors", 1);

if(session_cache_expire() == 0) {
    session_destroy();
}

$prescriptions = selectWhere("*", "prescription", "ipp = ? AND idScenario = ?", array($_SESSION['ipp'], $_SESSION['idScenario']), true, $db);
$valeurMedicament = selectWhere("*", "valeur_medicament", "ipp = ? AND idScenario = ?", array($_SESSION['ipp'], $_SESSION['idScenario']), true, $db);
$joursPrescription = selectWhere("*", "jours_prescriptions", "ipp = ? AND idScenario = ?", array($_SESSION['ipp'], $_SESSION['idScenario']), true, $db);

require_once("../View/prescription.php");


?>