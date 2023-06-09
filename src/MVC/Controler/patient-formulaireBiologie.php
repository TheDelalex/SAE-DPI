<?php

// Inclure les fonctions
require_once("../Model/connexion_DB.php");
require_once("../Model/functions.php");
require("functions.php");


if(session_cache_expire() == 0) {
    session_destroy();
}



require_once("../View/patient-formulaireBiologie.php");


?>