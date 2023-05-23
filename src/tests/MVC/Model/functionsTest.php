<?php
include('MVC/Model/functions.php');

use PHPUnit\Framework\TestCase;

class FunctionsTest extends TestCase {
    private $db;

    protected function setUp(): void {
        $this->db = new PDO('mysql:host=localhost;dbname=sae dpi; charset=utf8', 'root', 'root');
    }

    protected function tearDown(): void {

    }

    public function testSelectWhereReturnsSingleRow() {
        $select = 'idUtil';
        $table = 'utilisateur';
        $where = 'role = ?';
        $values = ['2'];
        $fetchAll = false;

        $result = selectWhere($select, $table, $where, $values, $fetchAll, $this->db);

        $expected = ['idUtil' => '8', 0 => 8];
        $this->assertEquals($expected, $result);
    }

    public function testSelectWhereReturnsMultipleRows() {
        $select = 'prenom';
        $table = 'utilisateur';
        $where = 'idUtil < ?';
        $values = [15];
        $fetchAll = true;

        $result = selectWhere($select, $table, $where, $values, $fetchAll, $this->db);

        $this->assertCount(4, $result);
        $this->assertEquals('test', $result[0]['prenom']);
        $this->assertEquals('Admin', $result[1]['prenom']);
    }

    public function testSelectReturnsSingleRow() {
        $select = '*';
        $table = 'utilisateur';
        $fetchAll = false;

        $result = select($select, $table, $fetchAll, $this->db);

        $this->assertIsArray($result);
        $this->assertCount(12, $result);
    }

    public function testSelectReturnsMultipleRows() {
        $select = '*';
        $table = 'utilisateur';
        $fetchAll = true;

        $result = select($select, $table, $fetchAll, $this->db);

        $this->assertIsArray($result);
        $this->assertNotEmpty($result);
    }

    public function testInsertInto() {
        $table = 'utilisateur';
        $values = '(?, ?, ?, ?, ?, ?)';
        $array = [-2, 'John', 'Doe', '1', 'johndoe@example.com', 'password'];

        insertInto($table, $values, $array, $this->db);

        $result = selectWhereWithoutValues("*", "utilisateur", "idUtil = -2", false, $this->db);

        $this->assertEquals('John', $result['prenom']);
        $this->assertEquals('Doe', $result['nom']);

        deleteWhereWithoutValues($table, "idUtil = -2", $this->db);
    }

    public function testDeleteWhere() {
        $table = 'utilisateur';
        $values = '(?, ?, ?, ?, ?, ?)';
        $array = [-2, 'John', 'Doe', '1', 'johndoe@example.com', 'password'];

        insertInto($table, $values, $array, $this->db);

        $where = "idUtil = ?";
        $values = [-2];

        deleteWhere($table, $where, $values, $this->db);

        $rowCount = selectRowCount("*", $table, $where, $values, $this->db);

        $this->assertEquals(0, $rowCount);
    }

    public function testDeleteWhereWithoutValues() {
        $table = 'utilisateur';
        $values = '(?, ?, ?, ?, ?, ?)';
        $array = [-2, 'John', 'Doe', '1', 'johndoe@example.com', 'password'];

        insertInto($table, $values, $array, $this->db);

        $where = "idUtil = -2";

        deleteWhereWithoutValues($table, $where, $this->db);

        $rowCount = selectRowCount("*", $table, "idUtil = ?", [-2], $this->db);

        $this->assertEquals(0, $rowCount);
    }

    public function testSelectRowCount() {
        $table = 'utilisateur';
        $values = '(?, ?, ?, ?, ?, ?)';
        $array = [-2, 'John', 'Doe', '1', 'johndoe@example.com', 'password'];

        insertInto($table, $values, $array, $this->db);

        $where = "idUtil = ?";
        $values = [-2];

        $result = selectRowCount("*", $table, $where, $values, $this->db);

        $this->assertEquals(1, $result);
        
        deleteWhere($table, $where, $values, $this->db);
    }

    public function testUpdateWhere() {
        $table = 'utilisateur';
        $values = '(?, ?, ?, ?, ?, ?)';
        $array = [-2, 'John', 'Doe', '1', 'johndoe@example.com', 'password'];

        insertInto($table, $values, $array, $this->db);

        $set = "mdp = ?";
        $where = "idUtil = ?";
        $values = ["password1234", -2];
        updateWhere($table, $set, $where, $values, $this->db);

        $result = selectWhere("mdp", $table, $where, [$values[1]], false, $this->db);

        $this->assertEquals($values[0], $result["mdp"]);

        deleteWhere($table, $where, [$values[1]], $this->db);
    }
}
?>