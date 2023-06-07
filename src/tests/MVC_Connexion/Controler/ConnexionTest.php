<?php

require 'MVC_Connexion/Model/functions.php';

function userConnectedConnexion() {
    if($_SESSION['role'] == 3) {
        return 'BanniereAdmin.html';
    } else {
        return 'Banniere.html';
    }
}

function pageConnexion($name){
    // On affiche un script qui redirige vers la page spécifiée
    echo "<script type='text/javascript'>document.location.replace('" . $name . "');</script>";
}

function checkConnection($mail, $password, $db): void
{
    // Initialisation du message d'erreur
    $errorMessage = "";

    // Si le mail et le mot de passe sont renseignés
    if($mail != null && $password != null) {
        
        $userExist = checkConnection_RequeteUserExist($mail, $password, $db);

        // Si l'utilisateur existe
        if($userExist == 1) {
            // Récupération des informations de l'utilisateur
            $userInfo = checkConnection_RequeteSelectUser($mail, $password, $db);
            // Enregistrement des informations de l'utilisateur dans la session en cours
            $_SESSION['idUtil'] = $userInfo['idUtil'];
            $_SESSION['prenom'] = $userInfo['prenom'];
            $_SESSION['nom'] = $userInfo['nom'];
            $_SESSION['role'] = $userInfo['role'];
            $_SESSION['mail'] = $userInfo['mail'];
            $_SESSION['mdp'] = $userInfo['mdp'];

            //ajout dans les logs la connexion
            insertLOG(array($_SESSION['idUtil'], "Connexion"), $db);

            // Redirection vers la page d'accueil du site
            pageConnexion('../../MVC_Other/Controler/accueil.php');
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

function VerifFormulaireConnexion($db, $mdp) {
    if (isset($_POST['connexion'])) {
        // Récupérer les données du formulaire
        $mail = htmlspecialchars($_POST['email']);
        $password = sha1($mdp);
        // Vérifier les informations de connexion
        checkConnection($mail,$password, $db);
    }
}

function inputPourReinitialisation() {
    if(isset($_POST['reinitialiser'])) {
        pageConnexion("reinitialiser.php");
    }
}

function inputPourInscription() {
    if(isset($_POST['inscription'])) {
        pageConnexion("inscription.php");
    }
}

use PHPUnit\Framework\TestCase;

class ConnexionTest extends TestCase {

    private $db;

    protected function setUp(): void {
        $this->db = new PDO('mysql:host=localhost;dbname=sae dpi; charset=utf8', 'root', 'root');
        $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    protected function tearDown(): void {
        $this->db = null;
    }

    public function testPageConnexion() {
        ob_start();
        pageConnexion('http://www.example.com');
        $output = ob_get_contents();
        ob_end_clean();

        $expectedOutput = "<script type='text/javascript'>document.location.replace('http://www.example.com');</script>";
        $this->assertEquals($expectedOutput, $output);
    }

    public function testCheckConnection() {
        $mail = 'test@test.com';
        $password = sha1('testpassword');

        checkConnection($mail, $password, $this->db);

        $this->assertEquals($_SESSION['idUtil'], -1);
        $this->assertEquals($_SESSION['prenom'], "test");
        $this->assertEquals($_SESSION['nom'], "test");
        $this->assertEquals($_SESSION['role'], 1);
        $this->assertEquals($_SESSION['mail'], $mail);
        $this->assertEquals($_SESSION['mdp'], $password);
    }

    public function testVerifFormulaireConnexion() {
        $mdp = 'testpassword';
        $_POST['connexion'] = true;
        $_POST['email'] = 'test@test.com';

        VerifFormulaireConnexion($this->db, $mdp);

        $this->expectOutputString('<script type=\'text/javascript\'>document.location.replace(\'../../MVC_Other/Controler/accueil.php\');</script>');
    }
}
?>