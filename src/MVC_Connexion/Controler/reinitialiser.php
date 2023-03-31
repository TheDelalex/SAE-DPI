<?php

// Inclure les fonctions
require_once("../Model/connexion_DB.php");
require_once("../Model/functions.php");

error_reporting(E_ALL);
ini_set("display_errors", 1);

if(session_cache_expire() == 0) {
    session_destroy();
}



function userConnected() {
    if($_SESSION['role'] == 3) {
        return 'BanniereAdmin.html';
    } else {
        return 'Banniere.html';
    }
}





/**
* Fonction de relocalisation de page
* Cette fonction permet de rediriger l'utilisateur vers une autre page
* 
* @version 1.0
* @author Thomas Sandra <Thomas.Sandra@uphf.fr>
* @param string $name nom de la page que l'on veut atteindre
*/
function page($name){
    // On affiche un script qui redirige vers la page spécifiée
    echo "<script type='text/javascript'>document.location.replace('" . $name . "');</script>";
}









require_once("../View/reinitialiser.php");
