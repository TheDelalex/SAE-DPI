<?php

// Inclure les fonctions
require_once("../Model/connexion_DB.php");
require_once("../Model/macrocible.php");

error_reporting(E_ALL);
ini_set("display_errors", 1);

if(session_cache_expire() == 0) {
    session_destroy();
}


/**
* Fonction de relocalisation de page
* Cette fonction permet de rediriger l'utilisateur vers une autre page
* 
* @version 1.0
* @author Thomas Sandra <Thomas.Sandra@uphf.fr>
* @param string $name nom de la page que l'on veut atteindre
*/
function pageMacrocible($name){
    // On affiche un script qui redirige vers la page spécifiée
    echo "<script type='text/javascript'>document.location.replace('" . $name . "');</script>";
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



function insertLOG($values, $db){
    $sql=$db->prepare("INSERT INTO log(idUtil, actions) VALUES (?,?)");
    $sql->execute($values);
}






require_once("../View/macrocible.php");


?>