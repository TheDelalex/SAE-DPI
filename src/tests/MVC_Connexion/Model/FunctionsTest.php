<?php
require 'MVC_Connexion/Model/functions.php';

use PHPUnit\Framework\TestCase;

class FunctionsTest extends TestCase {

    private $db;

    protected function setUp(): void {
        $this->db = new PDO('mysql:host=localhost;dbname=sae dpi; charset=utf8', 'root', 'root');
        $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    public function testCheckConnection_RequeteUserExist() {
        $idUtil = -1;
        $prenom = "John";
        $nom = "Doe";
        $role = 1;
        $mail = "test@example.com";
        $password = "password123";

        // Insertion d'un utilisateur dans la base de données
        $insertUser = $this->db->prepare("INSERT INTO utilisateur (idUtil, prenom, nom, `role`, mail, mdp) VALUES (?, ?, ?, ?, ?, ?)");
        $insertUser->execute(array($idUtil, $prenom, $nom, $role, $mail, $password));

        // Vérification que l'utilsiateur existe dans la base de données
        $this->assertEquals(1, checkConnection_RequeteUserExist($mail, $password, $this->db));

        // Suppression de l'utilisateur de la base de données
        $deleteUser = $this->db->prepare("DELETE FROM utilisateur WHERE idUtil = ?");
        $deleteUser->execute(array($idUtil));
    }

    public function testCheckConnection_RequeteSelectUser() {
        $idUtil = -1;
        $prenom = "John";
        $nom = "Doe";
        $role = 1;
        $mail = "test@example.com";
        $password = "password123";

        $insertUser = $this->db->prepare("INSERT INTO utilisateur (idUtil, prenom, nom, `role`, mail, mdp) VALUES (?, ?, ?, ?, ?, ?)");
        $insertUser->execute(array($idUtil, $prenom, $nom, $role, $mail, $password));

        // Appeler la fonction à tester avec des paramètres valides
        $userInfo = checkConnection_RequeteSelectUser($mail, $password, $this->db);

        // Vérifier que la fonction renvoie les informations de l'utilisateur
        $this->assertEquals($prenom, $userInfo['prenom']);
        $this->assertEquals($nom, $userInfo['nom']);
        $this->assertEquals($role, $userInfo['role']);
        $this->assertEquals($password, $userInfo['mdp']);

        // Appeler la fonction à tester avec des paramètres invalides
        $userInfo = checkConnection_RequeteSelectUser($mail, "password", $this->db);

        // Vérifier que la fonction renvoie null si le mot de passe est incorrect
        $this->assertEquals(false, $userInfo);

        $deleteUser = $this->db->prepare("DELETE FROM utilisateur WHERE idUtil = ?");
        $deleteUser->execute(array($idUtil));
    }

    public function testCheckEmail_mailExist() {
        // Ajouter un utilisateur avec l'e-mail spécifié
        $idUtil = -1;
        $prenom = "John";
        $nom = "Doe";
        $role = 1;
        $mail = "test@example.com";
        $password = "password123";

        $insertUser = $this->db->prepare("INSERT INTO utilisateur (idUtil, prenom, nom, `role`, mail, mdp) VALUES (?, ?, ?, ?, ?, ?)");
        $insertUser->execute(array($idUtil, $prenom, $nom, $role, $mail, $password));

        $this->assertEquals(1, CheckEmail_mailExist($mail, $this->db));

        $deleteUser = $this->db->prepare("DELETE FROM utilisateur WHERE idUtil = ?");
        $deleteUser->execute(array($idUtil));
    }

    public function testSinscrire() {
        // Ajouter un utilisateur avec l'e-mail spécifié
        $prenom = "John";
        $nom = "Doe";
        $role = 1;
        $mail = "test@example.com";
        $password = "password123";
        sinscrire($prenom, $nom, $role, $mail, $password, $this->db);

        // Vérification que l'utilisateur a bien été inséré dans la base de données
        $stmt = $this->db->prepare("SELECT * FROM utilisateur WHERE prenom = ? AND nom = ?");
        $stmt->execute(array($prenom, $nom));
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        $this->assertEquals($user['prenom'], $prenom);
        $this->assertEquals($user['nom'], $nom);
        $this->assertEquals($user['role'], $role);
        $this->assertEquals($user['mail'], $mail);
        $this->assertEquals($user['mdp'], $password);

        $deleteUser = $this->db->prepare("DELETE FROM utilisateur WHERE mdp = ?");
        $deleteUser->execute(array($password));
    }

    public function testInsertUserAdminValide() {
        // Ajouter un utilisateur avec l'e-mail spécifié
        $prenom = "John";
        $nom = "Doe";
        $role = 1;
        $mail = "test@example.com";
        $password = "password123";
        insertUserAdminValide($prenom, $nom, $role, $mail, $password, $this->db);

        // Vérification que l'utilisateur a bien été inséré dans la base de données
        $stmt = $this->db->prepare("SELECT * FROM checkutilisateur WHERE prenom = ? AND nom = ?");
        $stmt->execute(array($prenom, $nom));
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        $this->assertEquals($user['prenom'], $prenom);
        $this->assertEquals($user['nom'], $nom);
        $this->assertEquals($user['role'], $role);
        $this->assertEquals($user['mail'], $mail);
        $this->assertEquals($user['mdp'], $password);

        $deleteUser = $this->db->prepare("DELETE FROM checkutilisateur WHERE mdp = ?");
        $deleteUser->execute(array($password));
    }

    public function testInsertLOG() {
        $idUtil = "-1";
        $actions = "Connexion";
        insertLog(array($idUtil, $actions), $this->db);

        $stmt = $this->db->prepare("SELECT * FROM log WHERE idUtil = ?");
        $stmt->execute(array($idUtil));
        $log = $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    protected function tearDown(): void {
        $this->db = null;
    }

}
?>