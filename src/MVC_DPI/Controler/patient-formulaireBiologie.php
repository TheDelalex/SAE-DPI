<?php

// Inclure les fonctions
require_once("../Model/connexion_DB.php");
require_once("../Model/fonction.php");

session_start();

error_reporting(E_ALL);
ini_set("display_errors", 1);

if(session_cache_expire() == 0) {
    session_destroy();
}


function page($name){
    // On affiche un script qui redirige vers la page spécifiée
    echo "<script type='text/javascript'>document.location.replace('" . $name . "');</script>";
}


require_once("../View/patient-formulaireBiologie.php");


?>