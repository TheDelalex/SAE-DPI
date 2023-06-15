<?php
/**
 * Page contenant les fonctions - requêtes des autres fonctionnalités du site
 * @version 1.0
 * @author Thomas Sandra <Thomas.Sandra@uphf.fr>
 * @author Delloue Alexandre <alexandre.delloue@uphf.fr>
 * @author Williame Anthony <Anthony.Williame@uphf.fr>
 */
session_start();

/**
 * Requête SQL : SELECT quelquechose FROM maTable WHERE quelquechose
 * @version 1.0
 * @author Thomas Sandra <Thomas.Sandra@uphf.fr>
 * @param string $select ce que l'on sélectionne
 * @param string $table le nom de la table
 * @param string $where paramètre de recherche
 * @param array $values array contenant les valeurs à mettre dans le execute
 * @param pdo $db base de données
 * @return array le tableau contenant les éléments recherchés
 */
function selectWhere($select, $table, $where, $values, $fetchAll, $db) {
    $query = $db->prepare("SELECT " . $select . " FROM " . $table . " WHERE " . $where);
    $query->execute($values);
    if($fetchAll) {
        return $query->fetchAll();
    }
    return $query->fetch();
}


/**
 * Requête SQL : SELECT quelquechose FROM maTable WHERE quelquechose
 * @version 1.0
 * @author Thomas Sandra <Thomas.Sandra@uphf.fr> Theo Vesque <Theo.Vesque@uphf.com>
 * @param string $select ce que l'on sélectionne
 * @param string $table le nom de la table
 * @param string $where paramètre de recherche
 * @param array $values array contenant les valeurs à mettre dans le execute
 * @param string $orderBy la valeur du order by
 * @param pdo $db base de données
 * @return array le tableau contenant les éléments recherchés
 */
function selectWhereOrderBy($select, $table, $where, $values, $orderBy, $fetchAll, $db) {
    $query = $db->prepare("SELECT " . $select . " FROM " . $table . " WHERE " . $where . " ORDER BY " . $orderBy);
    $query->execute($values);
    if($fetchAll) {
        return $query->fetchAll();
    }
    return $query->fetch();
}

/**
 * Requête SQL : SELECT quelquechose FROM maTable
 * @version 1.0
 * @author Thomas Sandra <Thomas.Sandra@uphf.fr>
 * @param string $select ce que l'on sélectionne
 * @param string $table le nom de la table
 * @param pdo $db base de données
 * @return array le tableau contenant les éléments recherchés
 */
function select($select, $table, $fetchAll, $db) {
    $query = $db->prepare("SELECT " . $select . " FROM " . $table);
    $query->execute();
    if($fetchAll) {
        return $query->fetchAll();
    }
    return $query->fetch();
}

/**
 * Requête SQL : SELECT quelquechose FROM maTable WHERE quelquechose
 * @version 1.0
 * @author Thomas Sandra <Thomas.Sandra@uphf.fr>
 * @param string $select ce que l'on sélectionne
 * @param string $table le nom de la table
 * @param string $where paramètre de recherche
 * @param pdo $db base de données
 * @return array le tableau contenant les éléments recherchés
 */
function selectWhereWithoutValues($select, $table, $where, $fetchAll, $db) {
    $query = $db->prepare("SELECT " . $select . " FROM " . $table . " WHERE " . $where);
    $query->execute();
    if($fetchAll) {
        return $query->fetchAll();
    }
    return $query->fetch();
}

/**
 * Requête SQL : INSERT INTO maTable VALUES (valeurs)
 * @version 1.0
 * @author Thomas Sandra <Thomas.Sandra@uphf.fr>
 * @param string $table le nom de la table
 * @param string $values valeurs
 * @param array $array array contenant les valeurs à mettre dans le execute
 * @param pdo $db base de données
 */
function insertInto($table, $values, $array, $db) {
    $query = $db->prepare("INSERT INTO " . $table . " VALUES " . $values);
    $query->execute($array);
}

/**
 * Requête SQL : DELETE FROM maTable WHERE quelquechose
 * @version 1.0
 * @author Thomas Sandra <Thomas.Sandra@uphf.fr>
 * @param string $table le nom de la table
 * @param string $where paramètre de recherche
 * @param array $values array contenant les valeurs à mettre dans le execute
 * @param pdo $db base de données
 */
function deleteWhere($table, $where, $values, $db) {
    $query = $db->prepare("DELETE FROM " . $table . " WHERE " . $where);
    $query->execute($values);
}

/**
 * Requête SQL : DELETE FROM maTable WHERE quelquechose
 * @version 1.0
 * @author Thomas Sandra <Thomas.Sandra@uphf.fr>
 * @param string $table le nom de la table
 * @param string $where paramètre de recherche
 * @param pdo $db base de données
 */
function deleteWhereWithoutValues($table, $where, $db) {
    $query = $db->prepare("DELETE FROM " . $table . " WHERE " . $where);
    $query->execute();
}

/**
 * Requête SQL : SELECT quelquechose FROM maTable WHERE quelquechose
 * @version 1.0
 * @author Thomas Sandra <Thomas.Sandra@uphf.fr>
 * @param string $select ce que l'on sélectionne
 * @param string $table le nom de la table
 * @param string $where paramètre de recherche
 * @param array $values array contenant les valeurs à mettre dans le execute
 * @param pdo $db base de données
 * @return int le nombre d'élements qu'à donné le résultat de la recherche
 */
function selectRowCount($select, $table, $where, $values, $db) {
    $selectObject = $db->prepare("SELECT " . $select . " FROM " . $table . " WHERE " . $where);
    $selectObject->execute($values);
    return $selectObject->rowCount();
}

/**
 * Requête SQL : UPDATE maTable SET quelquechose WHERE quelquechose
 * @version 1.0
 * @author Thomas Sandra <Thomas.Sandra@uphf.fr>
 * @param string $table le nom de la table
 * @param string $set la valeur à changer
 * @param string $where paramètre de recherche
 * @param array $values array contenant les valeurs à mettre dans le execute
 * @param pdo $db base de données
 */
function updateWhere($table, $set, $where, $values, $db) {
    $update = $db->prepare("UPDATE ". $table . " SET " . $set . " WHERE " . $where);
    $update->execute($values);
}

//retourne un patient
function selectPatientSimuSelectionDPI($p, $db) {
    $query = $db->prepare("SELECT * FROM patientsimu WHERE ipp = ? AND idScenario = ? AND idUtilisateur = ?");
    if($_SESSION['correction'] == "off") {
        $query->execute(array($p, $_SESSION['idScenario'], $_SESSION['idUtil']));
    } else {
        $query->execute(array($p, $_SESSION['idScenario'], $_SESSION['idUtil']));
    }
    return $query->fetch();
}

function selectSoins($db) {
    if($_SESSION['role'] == 2) {
        $selectSoins = $db->prepare("SELECT * FROM diagrammesoins WHERE id = ?");
    } else {
        $selectSoins = $db->prepare("SELECT * FROM diagrammesimu WHERE id = ?");
    }
    $selectSoins->execute(array($_SESSION['idSoins']));
    return $selectSoins->fetch();
}

function deleteAll($table, $db) {
    $sql = $db->prepare("DELETE FROM " . $table);
    $sql->execute();
}

function selectScenario($db) {
    $selectScenario = $db->prepare("SELECT * FROM simulation ORDER BY idScenario DESC limit 1");
    $selectScenario->execute();
    $select = $selectScenario->fetch();
    
    return $select;
}


?>