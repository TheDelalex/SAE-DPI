<?php
require 'MVC_Other/Model/functions.php';

use PHPUnit\Framework\TestCase;

class FunctionsTest extends TestCase {

    private $db;

    protected function setUp(): void {
        $this->db = new PDO('mysql:host=localhost;dbname=sae dpi; charset=utf8', 'root', 'root');
        $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    public function testNumber() {
        $result = number($this->db);
        $this->assertIsInt($result);
    }

    public function testSelectWhere() {
        $result = selectWhere("nom", "utilisateur", "idUtil = ?", array(0), false, $this->db);
        $this->assertIsArray($result);
        $this->assertCount(2, $result);
        $this->assertArrayHasKey('nom', $result);
    }

    public function testSelect() {
        $result = select("nom", "utilisateur", false, $this->db);
        $this->assertIsArray($result);
        $this->assertCount(2, $result);
        $this->assertArrayHasKey('nom', $result);
    }

    public function testSelectWhereWithoutValues() {
        $result = selectWhereWithoutValues("nom", "utilisateur", "idUtil = 0", false, $this->db);
        $this->assertIsArray($result);
        $this->assertCount(2, $result);
        $this->assertArrayHasKey('nom', $result);
    }

    public function testInsertInto() {
        insertInto("utilisateur (idUtil, prenom, nom, `role`, mail, mdp)", "(?, ?, ?, ?, ?, ?)", array(-1, 'John', 'Doe', 1, 'johndoe@example.com', 'password'), $this->db);
        $result = selectWhereWithoutValues("*", "utilisateur", "idUtil = -1", true, $this->db);
        $this->assertCount(1, $result);
        $this->db->query("DELETE FROM utilisateur WHERE idUtil = -1");
    }

    public function testDeleteWhere() {
        insertInto("utilisateur (idUtil, prenom, nom, `role`, mail, mdp)", "(?, ?, ?, ?, ?, ?)", array(-1, 'John', 'Doe', 1, 'johndoe@example.com', 'password'), $this->db);
        deleteWhere("utilisateur", "idUtil = ?", array(-1), $this->db);
        $result = selectWhereWithoutValues("*", "utilisateur", "idUtil = -1", true, $this->db);
        $this->assertCount(0, $result);
    }

    public function testDeleteWhereWithoutValues() {
        insertInto("utilisateur (idUtil, prenom, nom, `role`, mail, mdp)", "(?, ?, ?, ?, ?, ?)", array(-1, 'John', 'Doe', 1, 'johndoe@example.com', 'password'), $this->db);
        deleteWhereWithoutValues("utilisateur", "idUtil = -1", $this->db);
        $result = selectWhereWithoutValues("*", "utilisateur", "idUtil = -1", true, $this->db);
        $this->assertCount(0, $result);
    }

    protected function tearDown(): void {
        $this->db = null;
    }
}