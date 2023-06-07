<?php
/**
 * Page contenant les fonctions - requêtes des autres fonctionnalités du site
 * @version 1.0
 * @author Thomas Sandra <Thomas.Sandra@uphf.fr>
 * @author Delloue Alexandre <alexandre.delloue@uphf.fr>
 * @author Williame Anthony <Anthony.Williame@uphf.fr>
 */
session_start();

function number($db) {
    $selectMailsNonLus = $db->prepare("SELECT * FROM mail WHERE lu = ? AND destinataire = ?");
    $selectMailsNonLus->execute(array(0, $_SESSION['idUtil']));
    return $selectMailsNonLus->rowCount();
}

function selectWhere($select, $table, $where, $values, $fetchAll, $db) {
    $query = $db->prepare("SELECT " . $select . " FROM " . $table . " WHERE " . $where);
    $query->execute($values);
    if($fetchAll) {
        return $query->fetchAll();
    }
    return $query->fetch();
}

function select($select, $table, $fetchAll, $db) {
    $query = $db->prepare("SELECT " . $select . " FROM " . $table);
    $query->execute();
    if($fetchAll) {
        return $query->fetchAll();
    }
    return $query->fetch();
}

function selectWhereWithoutValues($select, $table, $where, $fetchAll, $db) {
    $query = $db->prepare("SELECT " . $select . " FROM " . $table . " WHERE " . $where);
    $query->execute();
    if($fetchAll) {
        return $query->fetchAll();
    }
    return $query->fetch();
}

function insertInto($table, $values, $array, $db) {
    $query = $db->prepare("INSERT INTO " . $table . " VALUES " . $values);
    $query->execute($array);
}

function deleteWhere($table, $where, $values, $db) {
    $query = $db->prepare("DELETE FROM " . $table . " WHERE " . $where);
    $query->execute($values);
}

function deleteWhereWithoutValues($table, $where, $db) {
    $query = $db->prepare("DELETE FROM " . $table . " WHERE " . $where);
    $query->execute();
}

?>