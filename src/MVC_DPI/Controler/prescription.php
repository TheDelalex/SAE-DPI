<?php

// Inclure les fonctions
require_once("../Model/connexion_DB.php");
require_once("../Model/prescription.php");
require_once("../Model/fonction.php");

error_reporting(E_ALL);
ini_set("display_errors", 1);

if(session_cache_expire() == 0) {
    session_destroy();
}



require_once("../View/prescription.php");


?>