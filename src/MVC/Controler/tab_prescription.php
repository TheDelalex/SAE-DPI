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

//récupère les lignes de la table prescription (nombre de lignes du tableau)
$prescriptions = selectWhere("*", "prescription", "idScenario = ? AND ipp = ?", array($_SESSION['idScenario'], $_SESSION['ipp']), true, $db);

//récupère les lignes de la table jours_prescriptions (colonnes du tableau)
$heures = select("*","jours_prescriptions", true, $db);

//récupère les lignes de la table valeur_medicament (les valeurs saisies par l'utilisateur)
$v = selectWhere("*", "valeur_medicament", "idScenario = ? and ipp = ?", array($_SESSION['idScenario'], $_SESSION['ipp']) , true, $db);

//récupère les lignes de la table valeur_medicament de létudiant 
$v2 = selectWhere("*", "valeur_medicament_simu", "idScenario = ? AND idUtilisateur = ? AND ipp = ? ", array($_SESSION['idScenario'], $_SESSION['idUtil'], $_SESSION['ipp']) , true, $db);

require_once("../View/tab_prescription.php");


?>