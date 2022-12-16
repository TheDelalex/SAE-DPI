<?php
/**
* Page contenant toutes les fonctions du site
* @version 1.5
* @author Thomas Sandra <Thomas.Sandra@uphf.fr>
* @author Delloue Alexandre <alexandre.delloue@uphf.fr>
* @author Williame Anthony <Anthony.Williame@uphf.fr>
*/

require("../fonctions/connexion_DB.php"); // importation de la base de données
session_cache_expire(1);
session_start(); // commencement de la session
if(session_cache_expire() == 0) {
    session_destroy();
}
//importation de phpMailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;
error_reporting(0);

require '../phpmailer/includes/PHPMailer.php';
require '../phpmailer/includes/SMTP.php';
require '../phpmailer/includes/Exception.php';

/**
* Fonction de relocalisation de page
* Cette fonction permet de rediriger l'utilisateur vers une autre page
* 
* @version 1.0
* @author Thomas Sandra <Thomas.Sandra@uphf.fr>
* @param string $name nom de la page que l'on veut atteindre
*/
function page($name){
    // On affiche un script qui redirige vers la page spécifiée
    echo "<script type='text/javascript'>document.location.replace('" . $name . "');</script>";
}

/**
* Fonction de connexion utilisateur
* @version 1.0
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
        // Sélection des utilisateurs correspondant au mail et au mot de passe
        $selectUser = $db->prepare("SELECT * FROM utilisateur where mail = ? and mdp = ?");
        $selectUser->execute(array($mail, $password));
        // Vérification de l'existence de l'utilisateur dans la base de données
        $userExist = $selectUser->rowCount();

        // Si l'utilisateur existe
        if($userExist == 1) {
            // Récupération des informations de l'utilisateur
            $userInfo = $selectUser->fetch();
            // Enregistrement des informations de l'utilisateur dans la session en cours
            $_SESSION['idUtil'] = $userInfo['idUtil'];
            $_SESSION['prenom'] = $userInfo['prenom'];
            $_SESSION['nom'] = $userInfo['nom'];
            $_SESSION['role'] = $userInfo['role'];
            $_SESSION['mail'] = $userInfo['mail'];
            $_SESSION['mdp'] = $userInfo['mdp'];

            // Redirection vers la page d'accueil du site
            page('accueil.php');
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
* fonctions de validation de mot de passe
* @version 2.5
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

/**
* Vérifie si un email est valide et n'existe pas déjà dans la base de données
* 
* @version 2.0
* @author Thomas Sandra <Thomas.Sandra@uphf.fr>
* @author Alexandre Delloue <alexandre.delloue@uphf.fr>
* 
* @param string $mail Adresse mail à vérifier
* @param pdo $db Connexion à la base de données
* @return boolean Un booléen confirmant la non-existence d'un mail dans la base de données et sa validité
*/
function checkEmail($mail,$db) {
    // Préparation de la requête SQL pour sélectionner tous les utilisateurs ayant l'email spécifié
    $selectMail = $db->prepare("SELECT * FROM utilisateur where mail = ?");
    // Exécution de la requête avec l'email en paramètre
    $selectMail->execute(array($mail));
    // Récupération du nombre de lignes retournées par la requête
    $mailExist = $selectMail->rowCount();

    // Si l'email contient le symbole "@" et qu'il n'existe pas déjà dans la base de données
    if ((strpos($mail, "@") !== false) && ($mailExist == 0)) {
        // Alors on retourne vrai
        return true;     
    }
    // Dans tous les autres cas, on retourne faux
    return false;
}

/**
* Fonction d'inscription utilisateur
* @version 3.0
* @author Thomas Sandra <Thomas.Sandra@uphf.fr>
* @author Alexandre Delloue <alexandre.delloue@uphf.fr>
* 
* @param string $surname Prénom de l'utilisateur qui s'inscrit
* @param string $name Nom de l'utilisateur qui s'inscrit
* @param int $role Rôle de l'utilisateur (étudiant = 1, professeur = 2)
* @param string $mail Mail de l'utilisateur
* @param string $password Mot de passe de l'utilisateur
* @param string $confirmPassword Confirmation du mot de passe de l'utilisateur
* @param pdo $db Base de données
* 
* @return void
*/
function sinscrire($surname, $name, $role, $mail, $password, $db): void
{
    // Préparation de la requête d'insertion d'un nouvel utilisateur dans la base de données
    $insertUser = $db->prepare("INSERT INTO utilisateur(prenom, nom, `role`, mail, mdp) VALUES (?,?,?,?,?)");

    // Exécution de la requête avec les valeurs passées en paramètre
    $insertUser->execute(array($surname, $name, $role, $mail, $password));
}

/**
 * Fonction permettant d'envoyer un mail à quelqu'un
 * @version 1.0
 * @author Thomas Sandra <Thomas.Sandra@uphf.fr>
 * @param string $mail Mail de l'utilisateur
*/
function sendMailAtPerson($mail, $message, $subject) {
    // Création d'une instance de PHPMailer
    $email = new PHPMailer();
    try {
        // Activation du débogage SMTP
        $email->SMTPDebug = 1;
        // Utilisation de SMTP
        $email->isSMTP();
        // Jeu de caractères UTF-8
        $email->CharSet = "UTF-8";
        // Serveur SMTP
        $email->Host = "smtp.gmail.com";
        // Authentification SMTP requise
        $email->SMTPAuth = true;
        // Connexion sécurisée au serveur SMTP
        $email->SMTPSecure = "tls";
        // Port SMTP
        $email->Port = "25";
        // Nom d'utilisateur pour l'authentification SMTP
        $email->Username = "sae.dpi12345678@gmail.com";
        // Mot de passe pour l'authentification SMTP
        $email->Password = "xxbvaabkkrccueqr";
        // Sujet de l'email
        $email->Subject = $subject;
        // Expéditeur de l'email
        $email->setFrom("sae.dpi12345678@gmail.com", "Admin DPI");
        // Format HTML pour le contenu de l'email
        $email->isHTML(true);
        // Contenu de l'email
        $email->Body = $message;
        // Contenu alternatif de l'email (texte brut)
        $email->AltBody = $message;
        // Ajout du destinataire
        $email->addAddress($mail);
        // Envoi de l'email
        $email->Send();
    } catch (Exception $e) {
        // Si un problème technique survient, affichage d'un message d'erreur
        echo "Un problème technique est survenu !" . $e;
    }
}

/**
* Fonction d'envoi d'un email de réinitialisation de mot de passe pour un utilisateur
* @version 2.0
* @author Thomas Sandra <Thomas.Sandra@uphf.fr>
* @param string $mail Mail de l'utilisateur
* @param pdo $db Connexion à la base de données
*/
function sendReinitialisationMail($mail,$db) {
    // Vérifie si l'adresse mail est enregistrée dans la base de données
    if(checkEmail($mail, $db) == false) {
        // Si l'adresse mail est enregistrée, envoie un email avec un lien de réinitialisation de mot de passe à l'utilisateur
        $message = "Si vous voulez réinitialiser votre mot de passe, merci de suivre ce lien : http://localhost/SAE-DPI/src/back/reinitialisation.php.\nSi vous n'êtes pas à l'origine de la demande, prévenez le support technique.";
        $subject = "Réinitialisation du mot de passe";
        sendMailAtPerson($mail, $message, $subject);

        // Enregistre l'adresse mail dans la table mailtemp de la base de données
        $setMail = $db->prepare("INSERT INTO mailtemp(mail) VALUES (?)");
        $setMail->execute(array($mail));

        // Redirige l'utilisateur vers la page de connexion
        page("connexion.php");
    } else {
        // Si l'adresse mail n'est pas enregistrée, affiche un message d'erreur
        echo "Compte inexistant.";
    }
}

/**
* Fonction de changement de mot de passe
* @version 2.1
* @author Thomas Sandra <Thomas.Sandra@uphf.fr>
* @author Anthony Williame <Anthony.Williame@uphf.fr>
* @param pdo $db Base de données
* @param string $mdp Mot de passe
* @param string $confirm Confirmation du mot de passe
*/
function updatePassword($db, $mdp, $confirm) {
    if(checkPassword($mdp, $confirm)) {
        $selectMaile = $db->prepare("SELECT mail FROM mailtemp");
        $selectMaile->execute();
        $mailes = $selectMaile->fetchAll();
        foreach($mailes as $truc) {
            $ema = $truc['mail'];
        }
        $updatePassword = $db->prepare("UPDATE utilisateur SET mdp = ? WHERE mail = ?");
        $motdepasse = sha1($_POST['mdp']);
        $updatePassword->execute(array($motdepasse,$ema));
        $deleteMail = $db->prepare("DELETE FROM mailtemp WHERE mail = ?");
        $deleteMail->execute(array($ema));
        header("Location: connexion.php");
    } else {
        echo "Mot de passe invalide.";
    }
}

/**
 * Fonction d'ajout de destinataire
 * @version 2.1
 * @author Thomas Sandra <Thomas.Sandra@uphf.fr>
 * @author Théo Vesque <Theo.Vesque@uphf.fr>
 * @param string $destinataire
*/
function addDestinataire($destinataire, $db) {
    if($destinataire == "etu" || $destinataire == "prof") {
        $selectEtu = $db->prepare("SELECT * FROM utilisateur WHERE `role` = ?");
        $selectEtu->execute(array("3"));
        if($destinataire == "etu") {
            $selectEtu->execute(array("1"));
        } else {
            $selectEtu->execute(array("2"));
        }
        $mailsEtu = $selectEtu->fetchAll();
        foreach($mailsEtu as $mailEtu) {
            if(!in_array($mailEtu['mail'], $_SESSION['destinataires'])) {
                array_push($_SESSION['destinataires'], $mailEtu['mail']);
            }
        }
        header("Location: message.php");
    } else {
        if(!in_array($destinataire, $_SESSION['destinataires'])) {
            array_push($_SESSION['destinataires'], $destinataire);
            header("Location: message.php");
        }
    }
}

/**
 * Fonction de retrait de destinataire
 * @version 1.0
 * @author Thomas Sandra
*/
function deleteDestinataire() {
    array_pop($_SESSION['destinataires']);
    header("Location: message.php");
}

/**
 * Fonction d'affichage des destinataires d'un mail
 * @version 1.0
 * @author Thomas Sandra <THomas.Sandra@uphf.fr>
*/
function afficheDestinataires() {
    foreach($_SESSION['destinataires'] as $d) {
        if(strlen($d) != 1) {
            echo $d . " || ";
        }
    } 
}

/**
 * Fonction d'envoie de validation à l'admin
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
    $errorMessage = "";
    if ($surname != null && $name != null && $role != null && $mail != null && $password != null
        && $confirmPassword != null) {
        if (checkPassword($password, $confirmPassword) && checkEmail($mail, $db)) {
            $password = sha1($_POST['mdp']); //On crypte le mot de passe après l'avoir fait vérifier
            $confirmPassword = sha1($_POST['confirm_mdp']); //Idem
            $insertUser = $db->prepare("INSERT INTO checkUtilisateur(prenom, nom, `role`, mail, mdp) VALUES (?,?,?,?,?)");
            $insertUser->execute(array($surname, $name, $role, $mail, $password));

            header("Location: connexion.php");
        } else {
            $errorMessage = "Une erreur est survenue. Faites attention à bien entrer les bonnes informations. N'oubliez
            pas de mettre au moins une majuscule, une minuscule et un chiffre et surtout 8 caractères.";
        }
    } else {
        $errorMessage = "Une erreur est survenue. Faites attention à bien entrer les bonnes informations. N'oubliez pas
        de mettre au moins une majuscule, une minuscule et un chiffre et surtout 8 caractères.";
    }
    echo $errorMessage;
}

function addScenario($name,$mdp,$etat,$desc,$idC,$db):void{
    $insertSce=$db->prepare("INSERT INTO simulation(nom, cle, etat, description, idCreateur) VALUES (?,?,?,?,?)");
    $insertSce->execute(array($name, $mdp,$etat,$desc, $idC));
}

/**
 * Fonction permettant de modifier les grandes lignes d'un scénario
 * @version 1.0
 * @author Thomas Sandra <Thomas.Sandra@uphf.fr>
 * @param string $name nom du scénario
 * @param string $mdp clé du scénario
 * @param int $etat publié ou non publié
 * @param string $desc description du scénario
 * @param pdo $db base de donnée
*/

function updateScenario($name,$mdp,$etat,$desc,$db):void {
    $updateSce=$db->prepare("UPDATE simulation SET nom = ?, cle = ?, etat = ?, description = ? WHERE idScenario = ?");
    $updateSce->execute(array($name, $mdp, $etat, $desc, $_SESSION['idScenario']));
}

/**
 * 
 * @version 1.0
 * @author Anthony Williame <Anthony.williame@uphf.fr>
 * @param string
 */

function addQuestions($question,$idScenario, $db):void{

    /*foreach ($listeQuestion as $question) {
        $insertQuestion=$db->prepare("INSERT INTO questions(idQuestion,idScenario,Qscenario) VALUES (?,?,?)");
        $insertQuestion->execute(array($j,$idScenario,$question));
    }*/

        //$questions="question$j : $question";
    $insertQuestion=$db->prepare("INSERT INTO questions(idScenario,Qscenario) VALUES (?,?)");
    $insertQuestion->execute(array($idScenario,$question));
}

function updateQuestions($j, $question, $idScenario, $db) {
    $updateQuestion = $db->prepare("UPDATE questions SET Qscenario = ? WHERE idQuestion = ? AND idScenario = ?");
    $updateQuestion->execute(array($question, $j, $idScenario));
}

/**
 * Fonction pour inséré les valeurs dans le DPI peut importe la table
 * 
 * PHP version 8
 * 
 * @version 2.0
 * @author Anthony WILLIAME <anthony.williame@uphf.fr>
 * @author Thomas Sandra <Thomas.Sandra@uphf.fr>
 * 
 */

function insertDPI($insert, $nbValues, $values,$db){
    $sql=$db->prepare("INSERT INTO " . $insert . " VALUES " . $nbValues);
    $sql->execute($values);
}

/**
 * 
 * Permet de récuperer le dernier scénario créer
 * 
 * PHP version 8
 * 
 * @version 1.0
 * @author anthony williame <anthony.williame@uphf.fr>
 * 
 */
function selectMaxIdscenar($db){
        $sql_requete=$db->prepare("SELECT max(idScenario) FROM simulation");
        $sql_requete->execute();
        $idscenario=$sql_requete->fetch();
        return $idscenario[0];
}

/**
 * Permet à l'admin de valider un utilisateur
 * @version 2.0
 * @author Thomas Sandra <Thomas.Sandra@uphf.fr>
 * @param string $mail Mail de l'utilisateur
*/
function validerUtilisateur($mail, $db) {
    $selectUser = $db->prepare("SELECT * FROM checkutilisateur WHERE mail = ?");
    $selectUser->execute(array($mail));
    $user = $selectUser->fetch();
    sinscrire($user['prenom'], $user['nom'], $user['role'], $mail, $user['mdp'], $db);
    $message = "Votre inscription a été accepté. Veuillez vous connecter grâce à l'adresse suivante : http://localhost/SAE-DPI/src/Valider.php";
    sendMailAtPerson($mail, $message, "Inscription accepté");
    $deleteMail = $db->prepare("DELETE FROM checkUtilisateur WHERE mail = ?");
    $deleteMail->execute(array($mail));
    header("Location: Valider.php");
}

function deleteSimu($idScenario,$db) {
    $deleteMail = $db->prepare("DELETE FROM simulation WHERE idScenario = ?");
    $deleteMail->execute(array($idScenario));
}

function resetIns($db){
    $resetI=$db-> prepare("DELETE FROM utilisateur WHERE role=1");
    $resetI->execute();
}

function effacerUtilisateur($mail,$db) {
    $deleteMail = $db->prepare("DELETE FROM checkUtilisateur WHERE mail = ?");
    $deleteMail->execute(array($mail));
    $message = "Votre inscription n'est pas légitime et a donc été refusé.";
    sendMailAtPerson($mail, $message);
    header("Location: Valider.php");
}

function number($db) {
    $selectMailsNonLus = $db->prepare("SELECT * FROM mail WHERE lu = ? AND destinataire = ?");
    $selectMailsNonLus->execute(array(0, $_SESSION['idUtil']));
    return $selectMailsNonLus->rowCount();
}

function showImagerie ($db,$ipp){
    $donnees=$db->prepare("SELECT `chemin`, idImage FROM `imagerie` WHERE idPatient = ? ORDER BY idImage  DESC");
    $donnees->execute(array($ipp));
    $donnees=$donnees->fetchAll();
    return $donnees;
}

function showBiologie ($db,$ipp){
    $donnees=$db->prepare("SELECT `chemin`, idImage FROM `biologie` WHERE idPatient = ? ORDER BY idImage  DESC");
    $donnees->execute(array($ipp));
    $donnees=$donnees->fetchAll();
    return $donnees;
}

function showCourriers ($db,$ipp){
    $donnees=$db->prepare("SELECT `chemin`, idImage FROM `courriers` WHERE idPatient = ? ORDER BY idImage  DESC");
    $donnees->execute(array($ipp));
    $donnees=$donnees->fetchAll();
    return $donnees;
}

function showObserTrans ($db,$ipp){
    $donnees=$db->prepare("SELECT `chemin`, idImage FROM `obserTrans` WHERE idPatient = ? ORDER BY idImage  DESC");
    $donnees->execute(array($ipp));
    $donnees=$donnees->fetchAll();
    return $donnees;
}


