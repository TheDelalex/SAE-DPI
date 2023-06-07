<?php

// Inclure les fonctions
require_once("../Model/connexion_DB.php");
require_once("../Model/functions.php");
require_once("functions.php");


error_reporting(E_ALL);
ini_set("display_errors", 1);

if(session_cache_expire() == 0) {
    session_destroy();
}

function showBiologie($db, $ipp) {
    return selectWhere("`chemin`, idImage", "`biologie`", "idPatient = ? ORDER BY idImage DESC", array($ipp), true, $db);
}

function submit($donnees, $page, $db) {
    // Si un fichier a été téléchargé
    if(is_uploaded_file($_FILES['fichier']['tmp_name'])) {
        // On récupère le nom et le chemin du fichier téléchargé
        $fichier = $_FILES['fichier']['tmp_name'];
        $nom = basename($_FILES['fichier']['name']);
        // On crée le chemin du dossier où stocker le fichier
        $nomDir = "../Fichiers/".$_SESSION['ipp']."/"."Biologie/";
        $nomDestination = $nomDir.$nom;
        // Si le dossier n'existe pas, on crée un dossier correspondant au $nomDir
        if(!file_exists($nomDestination)) {
            $idIma = $donnees[0][1] + 1;
            if(!is_dir($nomDir)) {
                mkdir($nomDir, 0750, true);
            }
            insertInto("biologie(idPatient, idImage, `chemin`)", "(?, ?, ?)", array($_SESSION['ipp'], $idIma, $nomDestination), $db);
            // On ajoute le fichier téléchargé au dossier correspondant
            move_uploaded_file($fichier, $nomDestination);
            $_FILES['fichier'] = null;
            page($page);
        }
    }
}

require_once("../View/biologie.php");


?>