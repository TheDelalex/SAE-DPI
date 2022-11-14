<?php
/**
* Page contenant toutes les fonctions du site
* @version 1.5
* @author Thomas Sandra <Thomas.Sandra@uphf.fr>
* @author Delloue Alexandre <alexandre.delloue@uphf.fr>
* @author Williame Anthony <Anthony.Williame@uphf.fr>
*/

require("connexion_DB.php"); // importation de la base de données
session_start(); // commencement de la session
//importation de phpMailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;
error_reporting(0);

require 'phpmailer/includes/PHPMailer.php';
require 'phpmailer/includes/SMTP.php';
require 'phpmailer/includes/Exception.php';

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
    $errorMessage = "";
    if($mail != null && $password != null) {
        // selection des utilisateurs correspondant au mail et au mot de passe
        $selectUser = $db->prepare("SELECT * FROM utilisateur where mail = ? and mdp = ?");
        $selectUser->execute(array($mail, $password));
        $userExist = $selectUser->rowCount();

        if($userExist == 1) {
            // entrée des données utilisateur dans la session en cours
            $userInfo = $selectUser->fetch();
            $_SESSION['idUtil'] = $userInfo['idUtil'];
            $_SESSION['prenom'] = $userInfo['prenom'];
            $_SESSION['nom'] = $userInfo['nom'];
            $_SESSION['role'] = $userInfo['role'];
            $_SESSION['mail'] = $userInfo['mail'];
            $_SESSION['mdp'] = $userInfo['mdp'];

            header('Location: accueil.php'); // redirection vers la page d'accueil du site
        } else {
            $errorMessage = "Veuillez vérifier votre email ou votre mot de passe.";
        }
    } else {
        $errorMessage = "Veuillez vérifier votre email ou votre mot de passe.";
    }
    echo $errorMessage;
}

/**
* fonction de validation de mot de passe
* @version 2.5
* @author Thomas Sandra <Thomas.Sandra@uphf.fr>
* @author Alexandre Delloue <alexandre.delloue@uphf.fr>
* @param string $password Mot de passe
* @param string $confirmPassword Confirmation du mot de passe
* @return boolean Un booléen confirmant la sécurité du mot de passe
*/
function checkPassword($password, $confirmPassword) {
    $checkMajuscule = preg_match("/[ABCDEFGHIJKLMNOPQRSTUVWXYZ]/", $password); //Vérification d'une majucscule dans le mot de passe
    $checkMinuscule = preg_match("/[abcdefghijklmnopqrstuvwxyz]/", $password); //Vérification d'une minuscule dans le mot de passe
    $checkChiffre = preg_match("/[0123456789]/", $password); //Vérification d'un chiffre dans le mot de passe

    if ($checkMajuscule && $checkMinuscule && $checkChiffre && strlen($password) >= 8 && $password == $confirmPassword) {
        return true;
    }

    return false;
}

/**
* fonction de vérification de l'email
* @version 2.0
* @author Thomas Sandra <Thomas.Sandra@uphf.fr>
* @author Alexandre Delloue <alexandre.delloue@uphf.fr>
* @param string $mail Adresse mail
* @param pdo $db Base de données
* @return boolean Un booléen confirmant la non-existence d'un mail dans la base de données
*/
function checkEmail($mail,$db) {
    $selectMail = $db->prepare("SELECT * FROM utilisateur where mail = ?");
    $selectMail->execute(array($mail));
    $mailExist = $selectMail->rowCount();
    if ((strpos($mail, "@") !== false) && ($mailExist == 0)) {
        return true;     
    }
    return false;
}

/**
* fonction d'inscription utilisateur
* @version 3.0
* @author Thomas Sandra <Thomas.Sandra@uphf.fr>
* @author Alexandre Delloue <alexandre.delloue@uphf.fr>
* @param string $surname Prénom de l'utilisateur qui s'inscrit
* @param string $name Nom de l'utilisateur qui s'inscrit
* @param int $role Rôle de l'utilisateur (étudiant = 1, professeur = 2)
* @param string $mail Mail de l'utilisateur
* @param string $password Mot de passe de l'utilisateur
* @param string $confirmPassword Confirmation du mot de passe de l'utilisateur
* @param pdo $db Base de données
*/
function sinscrire($surname, $name, $role, $mail, $password, $db): void
{
    $insertUser = $db->prepare("INSERT INTO utilisateur(prenom, nom, `role`, mail, mdp) VALUES (?,?,?,?,?)");
    $insertUser->execute(array($surname, $name, $role, $mail, $password));
}

/**
 * Fonction permettant d'envoyer un mail à quelqu'un
 * @version 1.0
 * @author Thomas Sandra <Thomas.Sandra@uphf.fr>
 * @param string $mail Mail de l'utilisateur
*/
function sendMailAtPerson($mail, $message) {
    $email = new PHPMailer();
    try {
        $email->SMTPDebug = 1;
        $email->isSMTP();
        $email->CharSet = "UTF-8";
        $email->Host = "smtp.gmail.com";
        $email->SMTPAuth = true;
        $email->SMTPSecure = "tls";
        $email->Port = "25";
        $email->Username = "sae.dpi12345678@gmail.com";
        $email->Password = "xxbvaabkkrccueqr";
        $email->Subject = "Réinitialisation du mot de passe";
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

/**
* Fonction d'envoie d'email pour réinitialiser le mot de passe utilisateur
* @version 2.0
* @author Thomas Sandra <Thomas.Sandra@uphf.fr>
* @param string $mail Mail de l'utilisateur
* @param pdo $db Base de données
*/
function sendReinitialisationMail($mail,$db) {
    if(checkEmail($mail, $db) == false) {
        $message = "Si vous voulez réinitialiser votre mot de passe, merci de suivre ce lien : http://localhost/SAE-DPI/src/reinitialisation.php.\nSi vous n'êtes pas à l'origine de la demande, prévenez le support technique.";
        sendMailAtPerson($mail, $message);
        $setMail = $db->prepare("INSERT INTO mailtemp(mail) VALUES (?)");
        $setMail->execute(array($mail));
        header("Location: connexion.php");
    } else {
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
 * Fonction pour inséré les valeurs dans le DPI 
 * 
 * PHP version 8
 * 
 * @version 1.0
 * @author Anthony WILLIAME <anthony.williame@uphf.fr>
 * 
 * 
 */


function insertPatient($ipp,$nom,$prenom,$ddn,$poids,$age,$taille,$iep,$dde,$dds,$lieuHP,$db){
    $sql=$db->prepare("INSERT INTO patient (ipp,nom,prenom,ddn,poids,age,taille,iep,dde,dds,lieuHP)
    VALUES (?,?,?,?,?,?,?,?,?,?,?)");
    $sql->execute(array($ipp,$nom,$prenom,$ddn,$poids,$age,$taille,$iep,$dde,$dds,$lieuHP));
 }

 function insertDonneAdmin($ipp,$adresse,$tel_perso,$tel_pro,$pap,$pap_tel,$pc,$lien_p,$formulaire_signe,$db){
    $sql2=$db->prepare("INSERT INTO donneesadministratives (ipp,adresse,tel_perso,tel_pro,pap,pap_tel,pc,lien_p,formulaire_signe)
    VALUES (?,?,?,?,?,?,?,?,?)");
    $sql2->execute(array($ipp,$adresse,$tel_perso,$tel_pro,$pap,$pap_tel,$pc,$lien_p,$formulaire_signe));

 }
function insertDonneSociale($ipp,$mesure_protection,$suivi_assistant_sociale,$mode_vie,$db){
    $sql3=$db->prepare("INSERT INTO donnees_sociales(ipp,mesure_protection,suivi_assistant_sociale,mode_vie) VALUES (?,?,?,?)");
    $sql3->execute(array($ipp,$mesure_protection,$suivi_assistant_sociale,$mode_vie));
}

function insertDonneePhysiqueEtSociale($ipp,$infos,$db){
    $sql4=$db->prepare("INSERT INTO donneesphysiquespsychologiques(ipp,infos)VALUES (?,?)");
    $sql4->execute(array($ipp,$infos));
}

function insertInfoMedical($ipp,$medecin_traitant,$adresse,$medecin_spe,$medecin_referent,$db){
    $sql5=$db->prepare("INSERT INTO informationsmedicale(ipp,medecin_traitant,adresse,medecin_spe,medecin_referent)
    VALUES(?,?,?,?,?)");
    $sql5->execute(array($ipp,$medecin_traitant,$adresse,$medecin_spe,$medecin_referent));

}

function insertDonneMedicale($ipp,$allergies,$antecedents,$obstericaux,$medicaux,$chirurgicaux,$db){
    $sql6=$db->prepare("INSERT INTO donneesmedicales(ipp,allergies,antecedents,obstericaux,medicaux,chirurgicaux) VALUES (?,?,?,?,?,?)");
    $sql6->execute(array($ipp,$allergies,$antecedents,$obstericaux,$medicaux,$chirurgicaux));
}

function insertTraitementaDomicile($ipp,$traitements,$db){
    $sql7=$db->prepare("INSERT INTO traitementdomicile(traitement,ipp) VALUES (?,?)");
    $sql7->execute(array($traitements,$ipp));

}

function insertMacrocibleEntre($ipp,$synthese,$hygienecorpo,$habillage,$toilette,$locomotion,$continence,$repas,$db){
    $sql8=$db->prepare("INSERT INTO macrocibleentree(ipp,synthese,hygienecorpo,habillage,toilette,locomotion,continence,repas)
    VALUES (?,?,?,?,?,?,?,?)");
    $sql8->execute(array($ipp,$synthese,$hygienecorpo,$habillage,$toilette,$locomotion,$continence,$repas));

}


function inputIntervenants($ipp,$date,$professionnel,$compterendu,$db){
    $sql=$db->prepare("INSERT INTO intervenant(ipp,`date`,professionnel,compterendu) VALUES (?,?,?,?)");
    $sql->execute(array($ipp,$date,$professionnel,$compterendu));
}

function insertObservationsTrans($ipp,$observationmedic,$date,$initiales,$cible,$donnees,$action,$resultat,$db){
    $sql=$db->prepare("INSERT INTO observetrans(ipp,observationmedic,`date`,initiales,cible,donnees,`action`,resultat)
    VALUES (?,?,?,?,?,?,?,?)");
    $sql->execute(array($ipp,$observationmedic,$date,$initiales,$cible,$donnees,$action,$resultat));
}

function selectPatient($db){
    $sql=$db->prepare("SELECT max(ipp) as ipp FROM patient");
    $sql->execute();
    $ipp=$sql->fetch();
    return $ipp['ipp'];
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
    sendMailAtPerson($mail, $message);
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

function effacerUtilisateur($mail) {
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
?>
