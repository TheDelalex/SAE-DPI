<?php
require 'MVC_Other/Model/functions.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;
error_reporting(0);

require 'phpmailer/includes/PHPMailer.php';
require 'phpmailer/includes/SMTP.php';
require 'phpmailer/includes/Exception.php';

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

function sendMailAtPerson($mail, $message, $subject) {
    $email = new PHPMailer();
    try {
        $email->SMTPDebug = 1;
        $email->isSMTP();
        $email->CharSet = "UTF-8";
        $email->Host = "smtp.gmail.com";
        $email->SMTPAuth = true;
        $email->SMTPSecure = "tls";
        $email->Port = "25";
        $email->Username = "sae.dpi12345678àgmail.com";
        $email->Password = "xxbvaabkkrccueqr";
        $email->Subject = $subject;
        $email->setFrom("sae.dpi12345678@gmail.com", "Admin DPI");
        $email->isHTML(true);
        $email->Body = $message;
        $email->AltBody = $message;
        $email->addAddress($mail);
        $email->Send();
    } catch (Exception $e) {
        echo "Un problème technique est survenu !" . $e;
    }
}

function page($name) {
    echo "<script type='text/javascript'>document.location.replace('" . $name. "');</script>";
}

function validerUtilisateur($id, $db) {
    $mail = selectWhere("*", "checkutilisateur", "id = ?", array($id), false, $db);
    $user = selectWhere("*", "checkutilisateur", "mail = ?", array($mail['mail']), false, $db);
    sinscrire($user['prenom'], $user['nom'], $user['role'], $mail['mail'], $user['mdp'], $db);
    $message = "Votre inscription a été accepté. Veuillez vous connecter grâce à l'adresse suivante : http://localhost/SAE-DPI/src/MVC_Connexion/Controler/connexion.php";
    sendMailAtPerson($mail['mail'], $message, "Inscription accepté");
    deleteWhere("checkutilisateur", "mail = ?", array($mail['mail']), $db);
    page("Valider.php");
}

function effacerUtilisateur($id, $db) {
    $mail = selectWhere("*", "checkutilisateur", "id = ?", array($id), false, $db);
    deleteWhere("checkutilisateur", "mail = ?", array($mail['mail']), $db);
    $message = "Votre inscription n'est pas légitime et a donc été refusé.";
    sendMailAtPerson($mail['mail'], $message, "Refus d'inscription");
    page("Valider.php");
}

function resetIns($db) {
    deleteWhere("utilisateur", "`role` = ?", array(1), $db);
}

use PHPUnit\Framework\TestCase;

class ValiderTest extends TestCase {

    private $db;

    public function setUp() : void {
        $this->db = new PDO('mysql:host=localhost;dbname=sae dpi; charset=utf8', 'root', 'root');
    }

    public function tearDown() : void {
        $this->db = null;
    }

    public function testValiderUtilisateur() {
        // Créer un utilisateur fictif dans la base de données pour les tests
        $id = -1;
        $prenom = "John";
        $nom = "Doe";
        $role = 2;
        $mail = "john.doe@example.com";
        $mdp = "password";

        insertInto("checkutilisateur", "(?,?,?,?,?,?)", array($id, $prenom, $nom, $role, $mail, $mdp), $this->db);

        // Appeler la fonction validerUtilisateur avec l'utilisateur fictif
        validerUtilisateur($id, $this->db);

        // Vérifier si l'utilisateur a été incrit dans la base de données
        $user = selectWhere("*", "utilisateur", "mail = ?", array($mail), false, $this->db);
        $this->assertEquals($prenom, $user['prenom']);
        $this->assertEquals($nom, $user['nom']);
        $this->assertEquals($role, $user['role']);
        $this->assertEquals($mdp, $user['mdp']);

        // Vérifier si l'utilisateur n'est plus dans la table checkutilisateur
        $user = selectWhere("*", "checkutilisateur", "mail = ?", array($mail), false, $this->db);
        $this->assertEquals(false, $user);

        // Effacer l'utilisateur de la base de données
        deleteWhere("utilisateur", "mail = ?", array($mail), $this->db);
    }

    public function testEffacerUtilisateur() {
        // Créer un utilisateur fictif dans la base de données pour les tests
        $id = -1;
        $prenom = "John";
        $nom = "Doe";
        $role = 2;
        $mail = "john.doe@example.com";
        $mdp = "password";

        insertInto("checkutilisateur", "(?,?,?,?,?,?)", array($id, $prenom, $nom, $role, $mail, $mdp), $this->db);

        // Appeler la fonction effacerUtilisateur avec l'utilisateur fictif
        effacerUtilisateur($id, $this->db);

        // Vérifier si l'utilisateur n'est pas dans la table utilisateur
        $user = selectWhere("*", "utilisateur", "mail = ?", array($mail), false, $this->db);
        $this->assertEquals(false, $user);

        // Vérifier si l'utilisateur n'est plus dans la table checkutilisateur
        $user = selectWhere("*", "checkutilisateur", "mail = ?", array($mail), false, $this->db);
        $this->assertEquals(false, $user);
    }

    public function testResetIns() {
        // Créer deux utilisateurs fictifs dans la base de données pour les tests
        $idUtil = -1;
        $prenom = "John";
        $nom = "Doe";
        $role = 1;
        $mail = "john.doe@example.com";
        $mdp = "password";

        $idUtil1 = -2;
        $prenom1 = "Jane";
        $nom1 = "Smith";
        $role1 = 1;
        $mail1 = "jane.smith@example.com";
        $mdp1 = "password";

        insertInto("utilisateur", "(?,?,?,?,?,?), (?,?,?,?,?,?)", array($idUtil, $prenom, $nom, $role, $mail, $mdp, $idUtil1, $prenom1, $nom1, $role1, $mail1, $mdp1), $this->db);

        // Appeler la fonction resetIns
        resetIns($this->db);

        // Vérifier si les utilisateurs ne sont plus dans la table utilisateur
        $users = selectWhere("*", "utilisateur", "idUtil = ? AND idUtil = ?", array(-1, -2), true, $this->db);
        $this->assertEquals(array(), $users);
    }
}