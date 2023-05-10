<?php

require 'MVC_Other/Model/functions.php';

function userConnected() {
    if($_SESSION['role'] == 3) {
        return 'BanniereAdmin.html';
    } else {
        return 'Banniere.html';
    }
}

function sinscrire($surname, $name, $role, $mail, $password, $db): void
{
    insertInto("utilisateur(prenom, nom, `role`, mail, mdp)", "(?,?,?,?,?)", array($surname, $name, $role, $mail, $password), $db);
}

function page($name) {
    echo "<script type='text/javascript'>document.location.replace('" . $name. "');</script>";
}

use PHPUnit\Framework\TestCase;

class FunctionsTest extends TestCase {

    public function testUserConnectedAdmin() {
        $_SESSION['role'] = 3;
        $this->assertEquals('BanniereAdmin.html', userConnected());
    }

    public function testUserConnectedNotAdmin() {
        $_SESSION['role'] = 2;
        $this->assertEquals('Banniere.html', userConnected());
    }

    public function testSinscrire() {
        $db = new PDO("mysql:host=localhost;dbname=sae dpi", "root", "root");
        sinscrire('John', 'Doe', 2, 'john.doe@example.com', 'password123', $db);
        $stmt = $db->prepare("SELECT * FROM utilisateur WHERE prenom = ? AND nom = ? AND mail = ?");
        $stmt->execute(array('John', 'Doe', 'john.doe@example.com'));
        $user = $stmt->fetch();
        $this->assertEquals('John', $user['prenom']);
        $this->assertEquals('Doe', $user['nom']);
        $this->assertEquals(2, $user['role']);
        $this->assertEquals('john.doe@example.com', $user['mail']);
        $this->assertEquals('password123', $user['mdp']);
        $db->query("DELETE FROM utilisateur WHERE mdp = 'password123'");
    }

    public function testPage() {
        ob_start();
        page('example.php');
        $output = ob_get_clean();
        $this->assertStringContainsString('<script type=\'text/javascript\'>document.location.replace(\'example.php\');</script>', $output);
    }
    
}


?>