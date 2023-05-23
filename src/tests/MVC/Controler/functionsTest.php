<?php

include("MVC/Model/functions.php");

// Fonction qui renvoie le nom du fichier de la bannière en fonction du rôle de l'utilisateur connecté
function userConnected() {
    if($_SESSION['role'] == 3) {
        return 'BanniereAdmin.html';
    } else {
        return 'Banniere.html';
    }
}

// Fonction qui insère un nouvel utilisateur dans la base de données
function sinscrire($surname, $name, $role, $mail, $password, $db): void
{
    insertInto("utilisateur(prenom, nom, `role`, mail, mdp)", "(?,?,?,?,?)", array($surname, $name, $role, $mail, $password), $db);
}

/**
 * Fonction qui redirige l'utilisateur vers une autre page
 * 
 * @version 1.0
 * @author Thomas Sandra <Thomas.Sandra@uphf.fr>
 * @param string $name nom de la page que l'on veut atteindre
 */
function page($name) {
    echo "<script type='text/javascript'>document.location.replace('" . $name. "');</script>";
}

/**
* Vérifie si un email est valide et n'existe pas déjà dans la base de données
* 
* @version 3.0
* @author Thomas Sandra <Thomas.Sandra@uphf.fr>
* @author Alexandre Delloue <alexandre.delloue@uphf.fr>
* 
* @param string $mail Adresse mail à vérifier
* @param pdo $db Connexion à la base de données
* @return boolean Un booléen confirmant la non-existence d'un mail dans la base de données et sa validité
*/
function checkEmail($mail,$db) {

    $mailExist = selectRowCount("*", "utilisateur", "mail = ?", array($mail), $db);
   
    // Si l'email contient le symbole "@" et qu'il n'existe pas déjà dans la base de données
    if ((strpos($mail, "@") !== false) && ($mailExist == 0)) {
        // Alors on retourne vrai
        return true;     
    }
    // Dans tous les autres cas, on retourne faux
    return false;
}

/**
* fonctions de validation de mot de passe
* @version 3.0
* @author Thomas Sandra <Thomas.Sandra@uphf.fr>
* @author Alexandre Delloue <alexandre.delloue@uphf.fr>
* 
* @param string $password Mot de passe à valider
* @param string $confirmPassword Confirmation du mot de passe
* @return boolean Un booléen confirmant la sécurité du mot de passe
*/
function checkPassword($password, $confirmPassword) {
    // Vérifie si le mot de passe contient au moins une majuscule
    $checkMajuscule = preg_match("/[ABCDEFGHIJKLMNOPQRSTUVWXYZ]/", $password);
    // Vérifie si le mot de passe contient au moins une minuscule
    $checkMinuscule = preg_match("/[abcdefghijklmnopqrstuvwxyz]/", $password);
    // Vérifie si le mot de passe contient au moins un chiffre
    $checkChiffre = preg_match("/[0123456789]/", $password);

    // Si le mot de passe contient une majuscule, une minuscule et un chiffre,
    // et si la longueur du mot de passe est d'au moins 8 caractères,
    // et si le mot de passe et sa confirmation correspondent,
    // la fonction retourne vrai
    if ($checkMajuscule && $checkMinuscule && $checkChiffre && strlen($password) >= 8 && $password == $confirmPassword) {
        return true;
    }

    // Dans tous les autres cas, la fonction retourne faux
    return false;
}

use PHPUnit\Framework\TestCase;

class FunctionsTest extends TestCase {
    private $db;

    public function setUp(): void {
        $this->db = new PDO('mysql:host=localhost;dbname=sae dpi; charset=utf8', 'root', 'root');
    }

    public function testUserConnected() {
        $_SESSION['role'] = 3;
        $expectedResultAdmin = 'BanniereAdmin.html';
        $this->assertEquals($expectedResultAdmin, userConnected());

        $_SESSION['role'] = 2;
        $expectedResultNonAdmin = 'Banniere.html';
        $this->assertEquals($expectedResultNonAdmin, userConnected());
    }

    public function testSinscrire() {
        $surname = "John";
        $name = "Doe";
        $role = -1;
        $mail = "johndoe@example.com";
        $password = "password1234";
        
        sinscrire($surname, $name, $role, $mail, $password, $this->db);

        $result = selectWhereWithoutValues("*", "utilisateur", "`role` = -1", false, $this->db);
        $this->assertCount(12, $result);

        deleteWhereWithoutValues("utilisateur", "`role` = -1", $this->db);
    }

    public function testPageRedirect() {
        ob_start();
        page('newpage.php');
        $output = ob_get_clean();

        $expectedCode = "<script type='text/javascript'>document.location.replace('newpage.php');</script>";
        $this->assertEquals($expectedCode, $output);
    }

    public function testCheckEmail() {
        $validEmail = 'test@example.com';
        $existingEmail = 'test@test.com';

        $validResult = checkEmail($validEmail, $this->db);
        $existingResult = checkEmail($existingEmail, $this->db);

        $this->assertTrue($validResult);
        $this->assertFalse($existingResult);
    }

    public function testValidPassword() {
        $password = 'Abcdefg1';
        $confirmPassword = 'Abcdefg1';
        $result = checkPassword($password, $confirmPassword);
        $this->assertTrue($result);
    }

    public function testInvalidPassword_NoUppercase() {
        $password = 'abcdefg1';
        $confirmPassword = 'abcdefg1';
        $result = checkPassword($password, $confirmPassword);
        $this->assertFalse($result);
    }

    public function testInvalidPassword_NoLowercase() {
        $password = 'ABCDEFG1';
        $confirmPassword = 'ABCDEFG1';
        $result = checkPassword($password, $confirmPassword);
        $this->assertFalse($result);
    }

    public function testInvalidPassword_NoNumber() {
        $password = 'Abcdefgh';
        $confirmPassword = 'Abcdefgh';
        $result = checkPassword($password, $confirmPassword);
        $this->assertFalse($result);
    }

    public function testInvalidPassword_TooShort() {
        $password = 'Abc123';
        $confirmPassword = 'Abc123';
        $result = checkPassword($password, $confirmPassword);
        $this->assertFalse($result);
    }

    public function testInvalidPassword_ConfirmPasswordMismatch() {
        $password = 'Abcdefg1';
        $confirmPassword = 'Abcdefg2';
        $result = checkPassword($password, $confirmPassword);
        $this->assertFalse($result);
    }
}
?>