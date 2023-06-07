<?php

session_start();

error_reporting(E_ALL);
ini_set("display_errors", 1);


//DELETE dans la table observetrans 
function deleteObservetrans($ipp, $idscenario, $db) {
    $requete=$db->prepare("DELETE FROM observetrans WHERE ipp=? AND idScenario=?");
    $requete->execute(array($ipp,$idscenario));
}

?>