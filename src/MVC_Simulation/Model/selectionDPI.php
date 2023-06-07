<?php

session_start();

error_reporting(E_ALL);
ini_set("display_errors", 1);




//ajoute les log 
function insertLOG($values, $db){
    $sql=$db->prepare("INSERT INTO log(idUtil, actions) VALUES (?,?)");
    $sql->execute($values);
}



/**
 * Fonction pour insérer les valeurs dans le DPI, peu importe la table
 * 
 * PHP version 8
 * 
 * @version 2.0
 * @author Anthony WILLIAME <anthony.williame@uphf.fr>
 * @author Thomas Sandra <Thomas.Sandra@uphf.fr>
 * 
 * @param string $insert Le nom de la table dans laquelle les valeurs seront insérées
 * @param string $nbValues La chaîne de caractères contenant les placeholders pour les valeurs à insérer
 * @param array $values Un tableau contenant les valeurs à insérer, qui seront liées aux placeholders dans l'ordre où elles apparaissent dans le tableau
 * @param PDO $db La connexion à la base de données à utiliser pour exécuter la requête
 */
function insertDPI($insert, $nbValues, $values,$db){
    // Préparation de la requête INSERT avec placeholders pour les valeurs à insérer
    $sql=$db->prepare("INSERT INTO " . $insert . " VALUES " . $nbValues);

    // Exécution de la requête préparée avec les valeurs fournies
    $sql->execute($values);
}



//retourne la liste des patients pour ce scénario 
function selectPatientSelectDPI($db) {
    $sql = $db->prepare("SELECT * from patient WHERE idScenario = ?");
    $sql->execute(array($_SESSION['idScenario']));
    $patient = $sql->fetchAll();

    return $patient;
}



//retourne un patient
function selectPatientSimuSelectionDPI($p, $db) {
    $query = $db->prepare("SELECT * FROM patientsimu WHERE ipp = ? AND idScenario = ? AND idUtilisateur = ?");
            if($_SESSION['correction'] == "off") {
                $query->execute(array($p, $_SESSION['idScenario'], $_SESSION['idUtil']));
            } else {
                $query->execute(array($p, $_SESSION['idScenario'], $_SESSION['userId']));
            }
            $res = $query->fetch();

    return $res;
}


//ajoute dans la table patientsimu les infos 
function insertDPIselectionDPI($p, $db) {
    insertDPI("patientsimu(ipp,idScenario,idUtilisateur,etat,nom,prenom, ddn,poids,age,taille,iep,dde,dds,lieuHP)", "(?,?,?,?,?,?,?,?,?,?,?,?,?,?)", array($p['ipp'], $_SESSION['idScenario'], $_SESSION['idUtil'], 1, $p['nom'], $p['prenom'], $p['ddn'], $p['poids'], $p['age'], $p['taille'], $p['iep'], $p['dde'], $p['dds'], $p['lieuHP']),$db);
}


//retourne la liste des patientSimu
function selectPatientSimuSelectionDPI2($db) { 
    $query = $db->prepare("SELECT * FROM patientsimu WHERE idScenario = ? AND idUtilisateur = ?");
    $query->execute(array($_SESSION['idScenario'], $_SESSION['idUtil']));
    $patient = $query->fetchAll();

    return $patient;
}



?>