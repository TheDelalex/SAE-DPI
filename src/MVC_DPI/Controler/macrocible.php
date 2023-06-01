<?php

// Inclure les fonctions
require_once("../Model/connexion_DB.php");
require_once("../Model/macrocible.php");

error_reporting(E_ALL);
ini_set("display_errors", 1);

if(session_cache_expire() == 0) {
    session_destroy();
}


/**
* Fonction de relocalisation de page
* Cette fonction permet de rediriger l'utilisateur vers une autre page
* 
* @version 1.0
* @author Thomas Sandra <Thomas.Sandra@uphf.fr>
* @param string $name nom de la page que l'on veut atteindre
*/
function pageMacrocible($name){
    // On affiche un script qui redirige vers la page spécifiée
    echo "<script type='text/javascript'>document.location.replace('" . $name . "');</script>";
}








function insertLOG($values, $db){
    $sql=$db->prepare("INSERT INTO log(idUtil, actions) VALUES (?,?)");
    $sql->execute($values);
}






require_once("../View/macrocible.php");


?>