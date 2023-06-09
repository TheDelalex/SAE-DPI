<?php

// Inclure les fonctions
require_once("../Model/connexion_DB.php");
require_once("../Model/functions.php");
require("functions.php");



if(session_cache_expire() == 0) {
    session_destroy();
}

function showCourriers ($db,$ipp){
    return selectWhere("`chemin`, idImage", "`courriers`", "idPatient = ? ORDER BY idImage DESC", array($ipp), true, $db);
}

function insert($ipp, $idIma, $nomDestination, $db) {
    insertInto("courriers(idPatient, idImage, `chemin`)", "(?, ?, ?)", array($ipp, $idIma, $nomDestination), $db);
}




require_once("../View/observation_medicales.php");



?>