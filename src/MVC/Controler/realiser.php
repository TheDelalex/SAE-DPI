<?php

// Inclure les fonctions
require_once("../Model/connexion_DB.php");
require_once("../Model/functions.php");
require("functions.php");


if(session_cache_expire() == 0) {
    session_destroy();
}

$scenario = selectWhere("*", "simulation", "idScenario = ?", array($_SESSION['idScenario']), false, $db);
$questions = selectWhere("*", "questions", "idScenario = ?", array($_SESSION['idScenario']), true, $db);


function insertDPI($insert, $nbValues, $values, $db) {
	insertInto($insert, $nbValues, $values, $db);
}

function setResponse($table, $set, $where, $execute, $db) {
	updateWhere($table, $set, $where, $execute, $db);
}

require_once("../View/realiser.php");

?>





