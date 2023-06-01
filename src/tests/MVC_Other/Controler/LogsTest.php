<?php
require 'MVC_Other/Model/functions.php';

function recupval($name, $db) {
    $nom = selectWhere("idUtil", "utilisateur", "nom = ?", array($name), false, $db);

    // selectionne tous les logs
    $logs = select("*", "log", true, $db);
    $logs2 = selectWhere("*", "log", "idUtil = ?", array($nom[0]), true, $db);

    //selectionne les logs de connection
    $logs_connexion = selectWhereWithoutValues("*", "log", "actions LIKE 'Connexion%'", true, $db);
    if($name != "") {
        $logs_connexion2 = selectWhere("*", "log", "actions LIKE 'Connexion%' AND idUtil = ?", array($nom[0]), true, $db);
    } else {
        $logs_connexion2 = null;
    }

    //selectionne les logs de lancement de scénario
    $logs_lancement = selectWhereWithoutValues("*", "log", "actions LIKE 'Lancement%'", true, $db);
    if($name != "") {
        $logs_lancement2 = selectWhere("*", "log", "actions LIKE 'Lancement%' AND idUtil = ?", array($nom[0]), true, $db);
    } else {
        $logs_lancement2 = null;
    }

    //selectionne les logs de modification de scénario
    $logs_modification_s = selectWhereWithoutValues("*", "log", "actions LIKE 'Modification%'", true, $db);
    if($name != "") {
        $logs_modification_s2 = selectWhere("*", "log", "actions LIKE 'Modification%' AND idUtil = ?", array($nom[0]), true, $db);
    } else {
        $logs_modification_s2 = null;
    }

    //selectionne les logs de suppression de DPI
    $logs_suppression_dpi = selectWhereWithoutValues("*", "log", "actions LIKE 'Suppression du DPI%'", true, $db);
    if($name != "") {
        $logs_suppression_dpi2 = selectWhere("*", "log", "actions LIKE 'Suppression du DPI%' AND idUtil = ?", array($nom[0]), true, $db);
    } else {
        $logs_suppression_dpi2 = null;
    }

    //selectione les logs de suppression de scénarios
    $logs_suppression_scenario = selectWhereWithoutValues("*", "log", "actions LIKE 'Suppression du sc%'", true, $db);
    if($name != "") {
        $logs_suppression_scenario2 = selectWhere("*", "log", "actions LIKE 'Suppression du sc%' AND idUtil = ?", array($nom[0]), true, $db);
    } else {
        $logs_suppression_scenario2 = null;
    }

    $utilisateurs = select("*", "utilisateur", true, $db);

    return [$nom, $logs, $logs2, $logs_connexion, $logs_connexion2, $logs_lancement, $logs_lancement2, $logs_modification_s, $logs_modification_s2, $logs_suppression_dpi, $logs_suppression_dpi2, $logs_suppression_scenario, $logs_suppression_scenario2, $utilisateurs];
}

function afficheUtilisateurs($values, $db) {
    $afficheUtilisateurs = selectWhere("prenom, nom", "utilisateur", "idUtil = ?", $values, false, $db);
    return "<strong>Nom</strong> : " . $afficheUtilisateurs[1] . " " . $afficheUtilisateurs[0] . " ";
}

use PHPUnit\Framework\TestCase;

class LogsTest extends TestCase {

    private $db; // base de données de test

    public function setUp() : void {
        // Initialisez votre base de données de test
        $this->db = new PDO("mysql:host=localhost;dbname=sae dpi", "root", "root");
        insertInto("utilisateur(idUtil, prenom, nom, role, mail, mdp)", "(?, ?, ?, ?, ?, ?)", array(-1, "John", "Doe", 2, "john.doe@example.com", "password"), $this->db);
        insertInto("utilisateur(idUtil, prenom, nom, role, mail, mdp)", "(?, ?, ?, ?, ?, ?)", array(-2, "Jane", "Smith", 1, "jane.smith@example.com", "password"), $this->db);
        insertInto("log(idLog, idUtil, actions)", "(?, ?, ?)", array(-1, -1, "Connexion"), $this->db);
        insertInto("log(idLog, idUtil, actions)", "(?, ?, ?)", array(-2, -2, "Lancement"), $this->db);
    }

    public function testRecupVal() {
        $result = recupVal("Doe", $this->db);
        $this->assertEquals("-1", $result[0][0]); // nom

        $this->assertEquals(1, count($result[2])); // logs2

        $this->assertEquals(1, count($result[4])); // logs_connexion2

        $this->assertEquals(0, count($result[6])); // logs_lancement2

        $this->assertEquals(0, count($result[8])); // logs_modification_s2

        $this->assertEquals(0, count($result[10])); // logs_suppression_dpi2

        $this->assertEquals(0, count($result[12])); // logs suppression_scenario2
    }

    public function testAfficheUtilisateurs() {
        $result = afficheUtilisateurs(array(-1), $this->db);
        $this->assertEquals("<strong>Nom</strong> : Doe John ", $result);
    }

    public function tearDown() : void {
        // Nettoyez votre base de données de test après chaque test
        deleteWhereWithoutValues("utilisateur", "idUtil = -1", $this->db);
        deleteWhereWithoutValues("utilisateur", "idUtil = -2", $this->db);
        deleteWhereWithoutValues("log", "idUtil = -1", $this->db);
        deleteWhereWithoutValues("log", "idUtil = -2", $this->db);
        $this->db = null;
    }
}
?>