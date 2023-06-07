<?php

session_start();

error_reporting(E_ALL);
ini_set("display_errors", 1);




//Ajoute dans les log 
function insertLOG($values, $db){
    $sql=$db->prepare("INSERT INTO log(idUtil, actions) VALUES (?,?)");
    $sql->execute($values);
}


//Selectionne toutes les simulations avec un état = 1 si user = prof
function SelectSimulation($db) {
    $selectSimulation = $db->prepare("SELECT * FROM simulation WHERE etat=1");
    $selectSimulation->execute();
    $simulation = $selectSimulation->fetchAll();

    return $simulation;
}

//Selectionne toutes les simulations avec un état = 1 si user = étudiant
function SelectSimulationEtudiant($db) {
    $selectSimulation = $db->prepare("SELECT * FROM simulation WHERE etat=1 or idCreateur=?");
    $selectSimulation->execute(array($_SESSION['idUtil']));
    $simulation = $selectSimulation->fetchAll();

    return $simulation;
}


//Selectionne la table simuaccess pour chaque scénario et l'id utilisateur
function SelectAccess($scenario, $idUtil, $db) {
    $query = $db->prepare("SELECT * FROM simuaccess WHERE idScenario = ? AND idUtilisateur = ?");
	$query->execute(array($scenario, $idUtil));
	$access = $query->fetch();

    return $access;
}



/**
 * Permet d'ajouter un nouveau scénario à une base de données
 * 
 * @param string $name Le nom du scénario
 * @param string $mdp Le mot de passe du scénario
 * @param int $etat L'état du scénario
 * @param string $desc La description du scénario
 * @param int $idC L'ID du créateur du scénario
 * @param pdo $db Un objet de connexion à la base de données
 */
function addScenario($name,$mdp,$etat,$desc,$idC,$db):void{
    // Prépare une requête d'insertion de données dans la table "simulation"
    $insertSce=$db->prepare("INSERT INTO simulation(nom, cle, etat, description, idCreateur) VALUES (?,?,?,?,?)");
    // Exécute la requête avec les valeurs fournies en argument
    $insertSce->execute(array($name, $mdp,$etat,$desc, $idC));
}



//return le createur du scénario
function SelectIdCreateur($idCreateur, $db) {
    $util = $db->prepare("SELECT * FROM utilisateur WHERE idUtil=?");
	$util->execute(array($idCreateur));
	$autor = $util->fetch();

    return $autor;
}


//Selectionne le scénario grâce à son ID
function selectionneScenarioAvecId($id, $db) {
    $scenarios = $db->prepare("SELECT * FROM simulation WHERE idScenario = ?");
    $scenarios->execute(array($id));
    $scenario = $scenarios->fetch();

    return $scenario;
}



/**
 * Supprime un scénario dans la table "simulation" de la base de données
 * 
 * @param int $idScenario L'identifiant du scénario à supprimer
 * @param pdo $db Connexion à la base de données
 */
function deleteSimu($idScenario,$db) {
    // Préparation de la requête SQL pour supprimer une entrée dans la table "simulation"
    $deleteMail = $db->prepare("DELETE FROM simulation WHERE idScenario = ?");
    // Exécution de la requête en passant l'identifian du scénario en paramètre
    $deleteMail->execute(array($idScenario));
}


?>