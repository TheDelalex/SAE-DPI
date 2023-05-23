<?php

include("MVC/Model/functions.php");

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

function page($name) {
    echo "<script type='text/javascript'>document.location.replace('" . $name. "');</script>";
}

// Vérifie si le formulaire a été soumis
function VerifFormulaireInscription($role2, $name2, $prenom2, $email2, $password2, $confirmPassword2, $profcode2, $db) {
    // Si le rôle sélectionné est "étudiant" ou le rôle sélectionné est "professeur" et que le champ "Prof'Code" est correct
    if($role2 == "1" || ($role2 == "2" && $profcode2 == '589203')){
        // Conversion du rôle en entier
        $role = intval($role2);
        // Sanitation des données du nom et du prénom
        $name = htmlspecialchars($name2);
        $surname = htmlspecialchars($prenom2);
        // Sanitation de l'adresse email
        $mail = htmlspecialchars($email2);
        // Récupération du mot de passe et de la confirmation du mot de passe
        $password = $password2;
        $confirmPassword = $confirmPassword2;
        // Appel de la fonction pour demander la validation de l'inscription
        demanderValidation($surname, $name, $role, $mail, $password, $confirmPassword, $db);
    }
}

/**
 * Fonction d'envoie de validation à l'admin
 * Cette fonction permet de s'inscrire en tant qu'utilisateur et de demander une validation par un administrateur
 * 
 * @version 1.0
 * @author Thomas Sandra <Thomas.Sandra@uphf.fr>
 * @param string $surname Prénom de l'utilisateur qui s'inscrit
 * @param string $name Nom de l'utilisateur qui s'inscrit
 * @param int $role Rôle de l'utilisateur (étudiant = 1, professeur = 2)
 * @param string $mail Mail de l'utilisateur
 * @param string $password Mot de passe de l'utilisateur
 * @param string $confirmPassword Confirmation du mot de passe de l'utilisateur
 * @param pdo $db Base de données
*/
function demanderValidation($surname, $name, $role, $mail, $password, $confirmPassword, $db) {
    $errorMessage = ""; // Variable pour stocker un message d'erreur, qui sera affiché en cas d'échec de l'inscription

    // On vérifie que tous les paramètres obligatoires ont été passés à la fonction
    if ($surname != null && $name != null && $role != null && $mail != null && $password != null
        && $confirmPassword != null) {
        // On vérifie que le mot de passe et l'adresse mail sont valides en utilisant les fonctions checkPassword et checkEmail
        if (checkPassword($password, $confirmPassword) && checkEmail($mail, $db)) {
            // On crypte le mot de passe et la confirmation du mot de passe
            $password = sha1($password);
            $confirmPassword = sha1($confirmPassword);
            // On insère les informations de l'utilisateur dans la table checkUtilisateur de la base de données
            
            insertInto("checkutilisateur(prenom, nom, `role`, mail, mdp)", "(?, ?, ?, ?, ?)", array($surname, $name, $role, $mail, $password), $db);

            // On redirige l'utilisateur vers la page de connexion
            page("connexion.php");
        } else {
            // Si le mot de passe ou l'adresse mail sont invalides, on affiche un message d'erreur
            $errorMessage = "Une erreur est survenue. Faites attention à bien entrer les bonnes informations. N'oubliez
            pas de mettre au moins une majuscule, une minuscule et un chiffre et surtout 8 caractères.";
        }
    } else {
        // Si un des paramètres obligatoires est manquant, on affiche un message d'erreur
        $errorMessage = "Une erreur est survenue. Faites attention à bien entrer les bonnes informations. N'oubliez pas
        de mettre au moins une majuscule, une minuscule et un chiffre et surtout 8 caractères.";
    }
    // On affiche le message d'erreur (qu'il s'agisse d'une erreur de mot de passe ou d'un paramètre manquant)
    echo $errorMessage;
}

use PHPUnit\Framework\TestCase;

class InscriptionTest extends TestCase {
    private $db;

    public function setUp(): void {
        $this->db = new PDO('mysql:host=localhost;dbname=sae dpi; charset=utf8', 'root', 'root');
    }

    public function testDemanderValidation() {
        $surname = 'John';
        $name = 'Doe';
        $role = -1;
        $mail = 'john.doe@example.com';
        $password = 'password';
        $confirmPassword = 'password';

        $this->expectOutputString('');
        demanderValidation($surname, $name, $role, $mail, $password, $confirmPassword, $this->db);

        $user = selectWhere("*", "checkutilisateur", "prenom = ? AND nom = ? AND mail = ?", [$surname, $name, $mail], false, $this->db);
        $this->assertFalse($user);

        $expectedErrorMessage = "Une erreur est survenue. Faites attention à bien entrer les bonnes informations. N'oubliez
            pas de mettre au moins une majuscule, une minuscule et un chiffre et surtout 8 caractères.";
        $this->expectOutputString($expectedErrorMessage);

        deleteWhereWithoutValues("checkutilisateur", "`role` = -1", $this->db);
    }

    public function testVerifFormulaireInscription() {
        $role = 2;
        $name = "John";
        $prenom = "Doe";
        $email = "john.doe@example.com";
        $password = "PAssword1234";
        $confirmPassword = "PAssword1234";
        $profcode = "589203";

        verifFormulaireInscription($role, $name, $prenom, $email, $password, $confirmPassword, $profcode, $this->db);

        $user = selectWhere("*", "checkutilisateur", "prenom = ? AND nom = ?", [$prenom, $name], false, $this->db);
        $this->assertNotFalse($user);

        deleteWhere("checkutilisateur", "prenom = ? and nom = ?", [$prenom, $name], $this->db);

        $profcode = "123456";
        $this->expectOutputString('');
        VerifFormulaireInscription($role, $name, $prenom, $email, $password, $confirmPassword, $profcode, $this->db);

        $role = -1;
        $this->expectOutputString('<script type=\'text/javascript\'>document.location.replace(\'connexion.php\');</script>');
        VerifFormulaireInscription($role, $name, $prenom, $email, $password, $confirmPassword, $profcode, $this->db);
    }
}
?>