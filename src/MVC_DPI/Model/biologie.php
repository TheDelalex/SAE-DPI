<?php

session_start();

error_reporting(E_ALL);
ini_set("display_errors", 1);

function showBiologie ($db,$ipp){
    $donnees=$db->prepare("SELECT `chemin`, idImage FROM `biologie` WHERE idPatient = ? ORDER BY idImage  DESC");
    $donnees->execute(array($ipp));
    $donnees=$donnees->fetchAll();
    return $donnees;
}

function showBiologietxt ($db,$ipp){
    $donnees=$db->prepare("SELECT `chemin`, idTxt FROM `biologietxt` WHERE idPatient = ? ORDER BY idTxt  DESC");
    $donnees->execute(array($ipp));
    $donnees=$donnees->fetchAll();
    return $donnees;
}

?>