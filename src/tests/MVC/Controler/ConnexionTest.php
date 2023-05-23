<?php

include("MVC/Model/functions.php");

/**
* Fonction de connexion utilisateur
* @version 2.0
* @author Thomas Sandra <Thomas.Sandra@uphf.fr>
* @param string $mail Le mail de l'utilisateur qui se connecte
* @param string $password Le mot de passe de l'utilisateur qui se connecte
* @param pdo $db Base de données
*/
function checkConnection($mail, $password, $db): void
{
    // Initialisation du message d'erreur
    $errorMessage = "";

    // Si le mail et le mot de passe sont renseignés
    if($mail != null && $password != null) {
        
        $userExist = selectRowCount("*", "utilisateur", "mail = ? AND mdp = ?", array($mail, $password), $db);

        // Si l'utilisateur existe
        if($userExist == 1) {
            // Récupération des informations de l'utilisateur
            $userInfo = selectWhere("*", "utilisateur", "mail = ? AND mdp = ?", array($mail, $password), false, $db);
            // Enregistrement des informations de l'utilisateur dans la session en cours
            $_SESSION['idUtil'] = $userInfo['idUtil'];
            $_SESSION['prenom'] = $userInfo['prenom'];
            $_SESSION['nom'] = $userInfo['nom'];
            $_SESSION['role'] = $userInfo['role'];
            $_SESSION['mail'] = $userInfo['mail'];
            $_SESSION['mdp'] = $userInfo['mdp'];

            //ajout dans les logs la connexion
            insertInto("log(idUtil, actions)", "(?, ?)", array($_SESSION['idUtil'], "Connexion"), $db);

            // Redirection vers la page d'accueil du site
            page('../Controler/accueil.php');
        } else {
            // Si l'utilisateur n'existe pas, affichage d'un message d'erreur
            $errorMessage = "Veuillez vérifier votre email ou votre mot de passe.";
        }
    } else {
        // Si le mail ou le mot de passe sont vide, affichage d'un message d'erreur
        $errorMessage = "Veuillez vérifier votre email ou votre mot de passe.";
    }
    // Affichage du message d'erreur
    echo $errorMessage;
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

use PHPUnit\Framework\TestCase;

class ConnexionTest extends TestCase {
    private $db;

    public function setUp(): void {
        $this->db = new PDO('mysql:host=localhost;dbname=sae dpi; charset=utf8', 'root', 'root');
    }

    public function testValidConnection() {
        $mail = "test@test.com";
        $password = sha1("testpassword");
        checkConnection($mail, $password, $this->db);
        $this->assertEquals($_SESSION['prenom'], 'test');
        $this->assertEquals($_SESSION['nom'], 'test');
        $this->assertEquals($_SESSION['role'], 1);
        $this->assertEquals($_SESSION['mail'], $mail);
        $this->assertEquals($_SESSION['mdp'], $password);
    }

    public function testInvalidConnection() {
        $mail = 'nonexistent@example.com';
        $password = 'invalidpassword';
        checkConnection($mail, $password, $this->db);
        $this->expectOutputString('Veuillez vérifier votre email ou votre mot de passe.');
    }
}
?>