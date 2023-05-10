<?php

session_start();

error_reporting(E_ALL);
ini_set("display_errors", 1);


//select la table historique pour l'ipp et l'idScenario
function selectHistoriqueObservations_trans($db) {
    $selectHistorique = $db->prepare("SELECT * FROM historiquesoins WHERE ipp = ? AND idScenario = ?");
    $selectHistorique->execute(array($_SESSION['ipp'], $_SESSION['idScenario']));
    $soins = $selectHistorique->fetchAll();

    return $soins;
} 


//On récupère les données de la table observtrans rempli par le professeur
function selectObservetrans($db) {
    $sql=$db->prepare("SELECT * FROM observetrans WHERE ipp=? AND idScenario=?");
    $sql->execute(array($_SESSION['ipp'],$_SESSION['idScenario']));
    $data=$sql->fetchAll();

    return $data;
}


//On regarde les données dans la table de l'étudiant : 
function selectObservetrans_simu($db) {
    $requete=$db->prepare("SELECT * FROM observtrans_simu WHERE ipp=? AND idScenario= ? AND idUtilisateur = ?");
    $requete->execute(array($_SESSION['ipp'],$_SESSION['idScenario'],$_SESSION['idUtil']));
    $value= $requete->fetchAll();

    return $value;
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


//DELETE dans la table observetrans 
function deleteObservetrans($ipp, $idscenario, $db) {
    $requete=$db->prepare("DELETE FROM observetrans WHERE ipp=? AND idScenario=?");
    $requete->execute(array($ipp,$idscenario));
}

?>