<?php

// Inclure les fonctions
require_once("../Model/connexion_DB.php");
require_once("../Model/functions.php");
require("functions.php");



if(session_cache_expire() == 0) {
    session_destroy();
}
$_SESSION['etu'] = null;
$_SESSION['ipp'] = null;
$patient = selectWhere("*", "patient", "idScenario = ?", array($_SESSION['idScenario']), true, $db);
// pour chaque patient, on regarde si ce patient est déjà dans la base de données de l'étudiant, si ce n'est pas le cas, on l'ajoute
if($_SESSION['role'] == 1 || $_SESSION['correction'] != "off") {
	foreach($patient as $p) {
		$res = selectPatientSimuSelectionDPI($p['ipp'], $db);

		if($res == null) {
			insertInto("patientsimu(ipp, idScenario, idUtilisateur, etat, nom, prenom, ddn, poids, age, taille, iep, dde, dds, lieuHP)", "(?,?,?,?,?,?,?,?,?,?,?,?,?,?)", array($p['ipp'], $_SESSION['idScenario'], $_SESSION['idUtil'], 1, $p['nom'], $p['prenom'], $p['ddn'], $p['poids'], $p['age'], $p['taille'], $p['iep'], $p['dde'], $p['dds'], $p['lieuHP']), $db);
		}
	}

	$patient = selectWhere("*", "patientsimu", "idScenario = ? AND idUtilisateur = ?", array($_SESSION['idScenario'], $_SESSION['idUtil']), true, $db);
}

function selectCommentaire($idUtil, $idScenario, $ipp, $db) {
	return selectWhere("commentaire", "patientsimu", "idUtilisateur = ? AND idScenario = ? AND ipp = ?", array($idUtil, $idScenario, $ipp), true, $db);
}

function creerDPI($role, $page) {
	if($role == 1) {
		$_SESSION['etu'] = "oui";
	}
	page($page);
}

function modifDPI($id, $correction, $execute, $page, $db) {
	$_SESSION['ipp'] = $id;
	if($correction != "off") {
		updateWhere("diagrammesimu", "commentaire = ?", "ipp = ? AND idScenario = ? AND idUtilisateur = ?", $execute, $db);
	}
	page($page);
}

function suppDPI($id, $idScenario, $db) {
    deleteWhere("patient", "ipp = ? AND idScenario = ?", array($id, $idScenario), $db);
    insertInto("log(idUtil, actions)", "(?,?)", array($_SESSION['idUtil'], "Suppression du DPI"), $db);
    page("selectionDPI.php");
}

function submit($execute, $page, $db) {
	updateWhere("diagrammesimu", "commentaire = ?", "ipp = ? AND idScenario = ? AND idUtilisateur = ?", $execute, $db);
	page($page);
}


require_once("../View/selectionDPI.php");



?>


<?php
/**
 * 
 * Page permettant le choix du DPI et d'en ajouter un a la smiluation
 * 
 * PHP version 8
 * 
 * @version 1.0
 * @author Anthony Williame <anthony.williame@uphf.fr>
 * @author Alexandre Delloue <alexandre.delloue@uphf.fr>
 */


?>
