<?php

/**
 * Fichier contenant les fonctions utiles à toutes les pages du controler
 * 
 * PHP version 8
 * 
 * @author Thomas Sandra <Thomas.Sandra@uphf.fr>
 * @version 1.0
 */

// Importation des classes nécessaires pour utilisater PHPMailer et désactivation des messages d'erreur
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;
error_reporting(0);

// Importation des fichiers requis pour PHPMailer
require '../../phpmailer/includes/PHPMailer.php';
require '../../phpmailer/includes/SMTP.php';
require '../../phpmailer/includes/Exception.php';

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

// Fonction qui envoie un e-mail à une adresse spécifiée
function sendMailAtPerson($mail, $message, $subject) {
    $email = new PHPMailer();
    try {
        // Configuration de l'objet PHPMailer pour envoyer l'e-mail
        $email->SMTPDebug = 1;
        $email->isSMTP();
        $email->CharSet = "UTF-8";
        $email->Host = "smtp.gmail.com";
        $email->SMTPAuth = true;
        $email->SMTPSecure = "tls";
        $email->Port = "25";
        $email->Username = "sae.dpi12345678@gmail.com";
        $email->Password = "xxbvaabkkrccueqr";
        $email->Subject = $subject;
        $email->setFrom("sae.dpi12345678@gmail.com", "Admin DPI");
        $email->isHTML(true);
        $email->Body = $message;
        $email->AltBody = $message;
        $email->addAddress($mail);
        $email->Send();
    } catch (Exception $e) {
        // Affichage d'un message d'erreur si l'e-mail n'a pas pu être envoyé
        echo "Un problème technique est survenu !" . $e;
    }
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



/**
 * Fonction d'ajout de destinataire
 * 
 * Cette fonction permet d'ajouter un destinataire à la liste des destinataires de l'email
 * 
 * @version 2.1
 * @author Thomas Sandra <Thomas.Sandra@uphf.fr>
 * @author Théo Vesque <Theo.Vesque@uphf.fr>
 * 
 * @param string $destinataire L'adresse email du destinataire à ajouter, ou la chaîne "etu" ou "prof" pour ajouter tous les utilisateurs étudiants ou professeurs à la liste des destinataires
 * @param pdo $db Connexion à la base de données
 * @return void
*/
function addDestinataire($destinataire, $db) {
    if($destinataire == "etu" || $destinataire == "prof") {
        // Sélection des utilisateurs dont le rôle est soit 1 (étudiant), soit 2 (professeur)
        $selectEtuRequete = $db->prepare("SELECT * FROM utilisateur WHERE `role` = ?");
        $selectEtuRequete->execute(array("3"));
        if($destinataire == "etu") {
            // Sélection des utilisateurs étudiants (rôle = 1)
            $selectEtuRequete->execute(array("1"));
        } else {
            // Sélection des utilisateurs professeurs (rôle = 2)
            $selectEtuRequete->execute(array("2"));
        }
        // Récupération des lignes résultantes
        $selectEtu = $selectEtuRequete->fetchAll();
        // Pour chaque ligne, ajout de l'adresse email à la liste des destinataires si elle n'y est pas déjà présente
        foreach($selectEtu as $Etu) {
            if(!in_array($Etu['mail'], $_SESSION['destinataires'])) {
                array_push($_SESSION['destinataires'], $Etu['mail']);
            }
        }
        // Redirection vers la page message.php
        page("message.php");
    } else {
        // Si le paramètre $destinataire n'est pas "etu" ni "prof", ajout de la valeur à la liste des destinataires
        // si elle n'y est pas déjà présente
        if(!in_array($destinataire, $_SESSION['destinataires'])) {
            array_push($_SESSION['destinataires'], $destinataire);
            // Redirection vers la page message.php
            page("message.php");
        }
    }
}

/**
 * Fonction de retrait de destinataire
 * 
 * Cette fonction permet de retirer le dernier destinataire ajouté à la liste des destinataires de l'email
 * 
 * @version 1.0
 * @author Thomas Sandra <Thomas.Sandra@uphf.fr>
 * @return void
*/
function deleteDestinataire() {
    // Retire le dernier élément de l'array $_SESSION['destinataires']
    array_pop($_SESSION['destinataires']);

    // Redirige l'utilisateur vers la page message.php
    page("message.php");
}

/**
 * Fonction d'affichage des destinataires d'un mail
 * 
 * Cette fonction permet d'afficher la liste des destinataires d'un mail
 * 
 * @version 1.0
 * @author Thomas Sandra <Thomas.Sandra@uphf.fr>
 * @return void
*/
function afficheDestinataires() {
    // Pour chaque élément dans le tableau des destinataires de la session en cours
    foreach($_SESSION['destinataires'] as $d) {
        // Si la longueur de l'élément n'est pas égale à 1
        if(strlen($d) != 1) {
            // Afficher l'élément suivi de " || "
            echo $d . " || ";
        }
    } 
}

function deleteImage($db, $donnees) {
    deleteWhere("biologie", "idImage = ? AND chemin = ?", array($donnees[1], $donnees[0]), $db);
    unlink($donnees[0]);
}

function insertLOG($values, $db){
    $sql=$db->prepare("INSERT INTO log(idUtil, actions) VALUES (?,?)");
    $sql->execute($values);
}

function insertDPIMacrocible($ipp, $nom, $prenom, $ddn, $poids, $age, $taille, $iep, $dde, $dds, $lieuHP, $db) {
    $idscenario = $_SESSION['idScenario'];
    $_SESSION['ipp'] = $ipp;
    insertInto("patient(ipp,idScenario,nom,prenom,ddn,poids,age,taille,iep,dde,dds,lieuHP)","(?,?,?,?,?,?,?,?,?,?,?,?)",array($ipp,$idscenario,$nom,$prenom,$ddn,$poids,$age,$taille,$iep,$dde,$dds,$lieuHP), $db);
}

function insertLogMacrocible($db) {
    $str = "Création du DPI du patient " . $_SESSION['ipp'] . " par le prof";
    insertInto("log(idUtil, actions)", "(?, ?)", array($_SESSION['idUtil'], $str), $db);
}

function insertDPIDonneesAdministratives($idscenario, $ipp, $adresse, $tel_perso, $tel_pro, $pap, $pap_tel, $pc, $lien_p, $formulaire_signe, $db) {        
    //Insert les valeurs dans la table donnees administrative
    insertInto("donneesadministratives (ipp,idScenario,adresse,tel_perso,tel_pro,pap,pap_tel,pc,lien_p,formulaire_signe)","(?,?,?,?,?,?,?,?,?,?)",array($ipp,$idscenario,$adresse,$tel_perso,$tel_pro,$pap,$pap_tel,$pc,$lien_p,$formulaire_signe),$db);
}

function insertDPIDonnees_sociales($idscenario, $ipp, $mesure_protection, $suivi_assistant_sociale, $mode_vie, $db) {
    //Sinère les valeurs dans la table donnees sociales
    insertInto("donnees_sociales(ipp,idScenario,mesure_protection,suivi_assistant_sociale,mode_vie)","(?,?,?,?,?)",array($ipp,$idscenario,$mesure_protection,$suivi_assistant_sociale,$mode_vie),$db);
}

function selectDPIPatientMacrocible($db) {
    return selectWhere("*", "patient", "ipp = ?", array($_SESSION['ipp']), false, $db);
}

function selectDPIDonneesadministrativesMacrocible($db) {   
    return selectWhere("*", "donneesadministratives", "ipp = ?", array($_SESSION['ipp']), false, $db);
}

function selectDPIdonnees_socialesMacrocible($db) {
    return selectWhere("*", "donnees_sociales", "ipp = ?", array($_SESSION['ipp']), false, $db);
}

function selectDPIdonneesphysiquespsychologiquesMacrocible($db) {
    return selectWhere("*", "donneesphysiquespsychologiques", "ipp = ?", array($_SESSION['ipp']), false, $db);
}

function selectDPIinformationsmedicaleMacroible($db) {
    return selectWhere("*", "informationsmedicale", "ipp = ?", array($_SESSION['ipp']), false, $db);
}

function selectDPIdonneesmedicalesMacroible($db) { 
    return selectWhere("*", "donneesmedicales", "ipp = ?", array($_SESSION['ipp']), false, $db);
}

function selectDPItraitementdomicileMacroible($db) { 
    return selectWhere("*", "traitementdomicile", "ipp = ?", array($_SESSION['ipp']), false, $db);
}

function selectDPImacrocibleentreeMacrocible($db) { 
    return selectWhere("*", "macrocibleentree", "ipp = ?", array($_SESSION['ipp']), false, $db);
}
?>


?>

