<?php

// Inclure les fonctions
require_once("../Model/connexion_DB.php");
require_once("../Model/Simulation.php");

error_reporting(E_ALL);
ini_set("display_errors", 1);

if(session_cache_expire() == 0) {
    session_destroy();
}


function pageSimulation($name){
	// On affiche un script qui redirige vers la page spécifiée
	echo "<script type='text/javascript'>document.location.replace('" . $name . "');</script>";
}


//si clique sur correction 
function IfIssetPostCorrection($idE) {
	if(isset($_POST['correct'])) {
    	$_SESSION['idScenario'] = $idE;
    	$_SESSION['visu'] = 'on';
    	pageSimulation('correctionSimu.php');
    }
}


//si clique sur créer
function IfIssetPostCreer($mdp, $name, $idC, $desc, $etat, $db) {
	if (isset($_POST['creer'])) {
	    addScenario($name, $mdp, $etat, $desc, $idC, $db);
	    pageSimulation("creerSimu.php");
    }
}


//si clique sur corriger
function IfIssetPostCorriger($id) {
	$_SESSION['idScenario'] = $id;
	$_SESSION['correction'] = 'on';
	pageSimulation("correction.php");
}


//si clique sur modifier
function IfIssetPostModifier($id) {
	$_SESSION['idScenario'] = $id;
	pageSimulation("modification.php");
}


//si clique sur suprimer
function IfIssetPostSupprimer($id, $db) {
	$str = "Suppression du scénario par l'enseignant : " . $_SESSION['idScenario'];
	insertLOG(array($_SESSION['idUtil'], $str), $db);

	deleteSimu($id, $db);
	pageSimulation("Simulation.php");
}


require_once("../View/Simulation.php");
