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

function showCourriers ($db,$ipp){
    return selectWhere("`chemin`, idImage", "`courriers`", "idPatient = ? ORDER BY idImage DESC", array($ipp), true, $db);
}

function insert($ipp, $idIma, $nomDestination, $db) {
    insertInto("courriers(idPatient, idImage, `chemin`)", "(?, ?, ?)", array($ipp, $idIma, $nomDestination), $db);
}


/*Suppression d'une image de la base de données ainsi que du dossier du patient*/
function deleteImage($db, $donnees)
{
    deleteWhere("courriers", "idImage = ? AND chemin = ?", array($donnees[1], $donnees[0]), $db);
    unlink($donnees[0]);
}

require_once("../View/observation_medicales.php");



?>