<?php

// Inclure les fonctions
require_once("../Model/connexion_DB.php");
require_once("../Model/macrocible.php");

error_reporting(E_ALL);
ini_set("display_errors", 1);

if(session_cache_expire() == 0) {
    session_destroy();
}

function insertLOG($values, $db){
    $sql=$db->prepare("INSERT INTO log(idUtil, actions) VALUES (?,?)");
    $sql->execute($values);
}



require_once("../View/macrocible_anglais.php");


?>