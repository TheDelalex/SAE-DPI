<?php

// Inclure les fonctions
require_once("../Model/connexion_DB.php");
require_once("../Model/functions.php");
require("functions.php");



if(session_cache_expire() == 0) {
    session_destroy();
}


$_SESSION['correction'] = 'off';
$_SESSION['visu'] = 'off';

$simulation = selectWhereWithoutValues("*", "simulation", "etat = 1", true, $db);

//return le createur du scénario
function SelectIdCreateur($idCreateur, $db) {
	return selectWhere("*", "utilisateur", "idUtil = ?", array($idCreateur), false, $db);
}

//Selectionne la table simuaccess pour chaque scénario et l'id utilisateur
function SelectAcess($scenario, $idUtil, $db) {
	return selectWhere("*", "simuaccess", "idScenario = ? AND idUtilisateur = ?", array($scenario, $idUtil), false, $db);
}

function rea($idE, $cle, $idUtil, $page, $db) {
	$_SESSION['idScenario'] = $idE;

	$scenario = selectWhere("*", "simulation", "idScenario = ?", array($idE), false, $db);

	if($scenario['cle'] == $cle) {
		$str = "Lancement du scénario " . $_SESSION['idScenario'] . " par l'étudiant";
		insertInto("log(idUtil, actions)", "(?, ?)", array($idUtil, $str), $db);
		page($page);
	} else {
		echo "Ce n'est pas la bonne clé pour ce scénario.";
	}
}

function correct($idE, $page) {
	$_SESSION['idScenario'] = $idE;
	$_SESSION['visu'] = 'on';
	$_SESSION['correct'] = 'on';
	page($page);
}

function creer($name, $acces, $etat, $description, $idUtil, $page, $db) {
	insertInto("simulation(nom, cle, etat, description, idCreateur)", "(?, ?, ?, ?, ?)", array($name, $acces, $etat, $description, $idUtil), $db);
	$simulation = selectScenario($db);
	$_SESSION['idScenario'] = $simulation['idScenario'];
	page($page);
}

function modifier($id, $page) {
	$_SESSION['idScenario'] = $id;
	page($page);
}

function supprimer($idScenario, $idUtil, $id, $page, $db) {
	$str = "Suppression du scénario par l'enseignant : " . $idScenario;
	insertInto("log(idUtil, actions)", "(?, ?)", array($idUtil, $str), $db);

	deleteWhere("simulation", "idScenario = ?", array($id), $db);
	page($page);
}

require_once("../View/Simulation.php");
