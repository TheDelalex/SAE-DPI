<?php

session_start();

error_reporting(E_ALL);
ini_set("display_errors", 1);


//On supprime les données de la table intervenant_simu
function deleteIntervenants_simu($ipp, $idscenario, $db) {
    $requete = $db->prepare("DELETE FROM intervenant_simu WHERE ipp=? AND idScenario=? AND idUtilisateur=?");
    $requete->execute(array($ipp, $idscenario, $_SESSION['idUtil']));
}

//select intervenants_simu
function selectIntervenant_simu($db) {
    $requete = $db->prepare('SELECT * FROM intervenant_simu WHERE idUtilisateur=?');
    $requete->execute(array($_SESSION['user_id']));
    $reponse= $requete->fetchAll();
    return $reponse;
}

?>

