<?php

// Inclure les fonctions
require_once("../Model/connexion_DB.php");
require_once("../Model/functions.php");
require("functions.php");

error_reporting(E_ALL);
ini_set("display_errors", 1);

if(session_cache_expire() == 0) {
    session_destroy();
}

//Récupère les informations du formulaire et met à jour les informations
function updateScenarioInfos($acces, $name, $idUtil, $description, $etat, $db) {
	// Récupère les données du formulaire
	$mdp = $acces;
	$idC = $idUtil;
	$desc = $description;
	// Vérifie si la case "publier" a été cochée
	if($etat == 'on') {
		$etat = 0;
	}
	// Sinon, la simulation restera privée
	else {
		$etat = 0;
	}
	// Si aucun nom n'a été entré, utilise un nom par défaut
	if($name == null) {
		$name = "ScenarioSansNom";
	}
	// Récupère l'ID du dernier scénario créé
	$idscenario = select("max(idScenario)", "simulation", false, $db)[0];
	// Met à jour les informations du scénario avec les données du formulaire
	updateWhere("simulation", "nom = ?, cle = ?, etat = ?, `description` = ?", "idScenario = ?", array($name, $mdp, $etat, $desc, $idscenario), $db);

	return $idscenario;
}

/**
 * Ajoute une nouvelle question à la table "questions" de la base de données
 * 
 * @version 1.0
 * @author Anthony Williame <Anthony.williame@uphf.fr>
 * @param string $question La question à ajouter
 * @param int $idScenario L'ID du scénario auquel la question appartient
 * @param pdo $db L'objet PDO représentant la connexion à la base de données
 */
function addQuestions($question, $idScenario, $db): void {
	insertInto("questions(idScenario, Qscenario)", "(?, ?)", array($idScenario, $question), $db);	
}

require_once("../View/creerSimu.php");



?>