<?php

session_start();

error_reporting(E_ALL);
ini_set("display_errors", 1);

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

//SELECT Historique
function selectHistoriqueIntervenants($db) {
    $selectHistorique = $db->prepare("SELECT * FROM historiquesoins WHERE ipp = ? AND idScenario = ?");
    $selectHistorique->execute(array($_SESSION['ipp'], $_SESSION['idScenario']));
    $soins = $selectHistorique->fetchAll();

    return $soins;
}

//SELECT intervenants
function selectIntervenants($db) {
    $sql = $db->prepare("SELECT * FROM intervenant WHERE ipp = ? AND idScenario = ?");
    $sql->execute(array($_SESSION['ipp'], $_SESSION['idScenario']));
    $data = $sql->fetchAll();

    return $data;
}

//SELECT intervenant_simu
function selectIntervenants_simu($db) {
    $requete=$db->prepare("SELECT * FROM intervenant_simu WHERE ipp=? AND idScenario= ? AND idUtilisateur = ?");
    $requete->execute(array($_SESSION['ipp'],$_SESSION['idScenario'],$_SESSION['idUtil']));
    $value= $requete->fetchAll();

    return $value;
}


//On supprime les données de la table intervenant_simu
function deleteIntervenants_simu($ipp, $idscenario, $db) {
    $requete = $db->prepare("DELETE FROM intervenant_simu WHERE ipp=? AND idScenario=? AND idUtilisateur=?");
    $requete->execute(array($ipp, $idscenario, $_SESSION['idUtil']));
}


//insert intervenants_simu
function insertIntervenants_simu($ipp, $idscenario, $date, $profession, $compteRendu, $db) {
    //On insère les données dans la table intervenant_simu
    insertDPI("intervenant_simu(ipp,idScenario,idUtilisateur,`date`,professionnel,compterendu)","(?,?,?,?,?,?)", 
    array($ipp,$idscenario,$_SESSION['idUtil'],$date,$profession,$compteRendu), $db);
} 

//select intervenants_simu
function insertIntervenant_simu($db) {
    $requete = $db->prepare('SELECT * FROM intervenant_simu WHERE idUtilisateur=?');
    $requete->execute(array($_SESSION['user_id']));
    $reponse= $requete->fetchAll();
    return $reponse;
}

?>

