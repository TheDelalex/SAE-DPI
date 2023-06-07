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

$soins = selectSoins($db);

function submit($table, $set, $where, $array, $db) {
    updateWhere($table, $set, $where, $array, $db);
}


require_once("../View/modifSoins.php");


?>