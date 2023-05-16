<?php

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


//function delete
function delete($table, $db){
    $sql=$db->prepare("DELETE FROM " . $table);
    $sql->execute();
}

//function update 
function update($table, $set, $where, $execute, $db) {
    $update = $db->prepare("UPDATE " . $table . " SET " . $set . " WHERE " . $where);
    $update->execute($execute);
}

//function select fetchAll()
function selectFetchAll($table, $champs, $where, $execute, $db) {
    $select = $db->prepare("SELECT " . $champs . " FROM " . $table . " WHERE " . $where);
    $select->execute($execute);
    $s = $select->fetchAll();

    return $s;
}

//function select fetch()
function selectFetch($table, $champs, $where, $execute, $db) {
    $select = $db->prepare("SELECT " . $champs . " FROM " . $table . " WHERE " . $where);
    $select->execute($execute);
    $s = $select->fetch();

    return $s;
}

function selectFetchAllSansWhere($table, $champs, $db) {
    $select = $db->prepare("SELECT " . $champs . " FROM " . $table);
    $select->execute();
    $s = $select->fetchAll();

    return $s;
}

function selectFetchSansWhere($table, $champs, $db) {
    $select = $db->prepare("SELECT " . $champs . " FROM " . $table);
    $select->execute();
    $s = $select->fetch();

    return $s;
}

?>