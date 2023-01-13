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

            //ajout dans les logs la connexion
            insertLOG(array($_SESSION['idUtil'], "Connexion"), $db);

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
    // Vérifie si le mot de passe et la confirmation correspondent
    if(checkPassword($mdp, $confirm)) {
        // Récupère l'adresse email de la table mailtemp
        $selectMaile = $db->prepare("SELECT mail FROM mailtemp");
        $selectMaile->execute();
        $mailes = $selectMaile->fetchAll();
        foreach($mailes as $truc) {
            $ema = $truc['mail'];
        }
        // Met à jour le mot de passe de l'utilisateur avec l'adresse email récupérée
        $updatePassword = $db->prepare("UPDATE utilisateur SET mdp = ? WHERE mail = ?");
        $motdepasse = sha1($_POST['mdp']);
        $updatePassword->execute(array($motdepasse,$ema));
        // Supprime l'adresse email de la table mailtemp
        $deleteMail = $db->prepare("DELETE FROM mailtemp WHERE mail = ?");
        $deleteMail->execute(array($ema));
        // Redirige l'utilisateur vers la page de connexion
        page("connexion.php");
    } else {
        // Affiche un message d'erreur si le mot de passe et la confirmation ne correspondent pas
        echo "Mot de passe invalide.";
    }
}

/**
 * Fonction d'ajout de destinataire
 * @version 2.1
 * @author Thomas Sandra <Thomas.Sandra@uphf.fr>
 * @author Théo Vesque <Theo.Vesque@uphf.fr>
 * 
 * @param string $destinataire L'adresse email du destinataire à ajouter, ou la chaîne "etu" ou "prof" pour ajouter tous les utilisateurs étudiants ou professeurs à la liste des destinataires
 * @param pdo $db Connexion à la base de données
*/
function addDestinataire($destinataire, $db) {
    if($destinataire == "etu" || $destinataire == "prof") {
        // Sélection des tuilisateurs dont le rôle est soit 1 (étudiant), soit 2 (professeur)
        $selectEtu = $db->prepare("SELECT * FROM utilisateur WHERE `role` = ?");
        $selectEtu->execute(array("3"));
        if($destinataire == "etu") {
            // Sélection des utilisateurs étudiants (rôle = 1)
            $selectEtu->execute(array("1"));
        } else {
            // Sélection des utilisateurs professeurs (rôle = 2)
            $selectEtu->execute(array("2"));
        }
        // Récupération des lignes résultantes
        $mailsEtu = $selectEtu->fetchAll();
        // Pour chaque ligne, ajout de l'adresse email à la liste des destinataires si elle n'y est pas déjà présente
        foreach($mailsEtu as $mailEtu) {
            if(!in_array($mailEtu['mail'], $_SESSION['destinataires'])) {
                array_push($_SESSION['destinataires'], $mailEtu['mail']);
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
 * @version 1.0
 * @author Thomas Sandra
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
 * @version 1.0
 * @author Thomas Sandra <THomas.Sandra@uphf.fr>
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
            $password = sha1($_POST['mdp']);
            $confirmPassword = sha1($_POST['confirm_mdp']);
            // On insère les informations de l'utilisateur dans la table checkUtilisateur de la base de données
            $insertUser = $db->prepare("INSERT INTO checkUtilisateur(prenom, nom, `role`, mail, mdp) VALUES (?,?,?,?,?)");
            $insertUser->execute(array($surname, $name, $role, $mail, $password));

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

/**
 * Permet d'ajouter un nouveau scénario à une base de données
 * 
 * @param string $name Le nom du scénario
 * @param string $mdp Le mot de passe du scénario
 * @param int $etat L'état du scénario
 * @param string $desc La description du scénario
 * @param int $idC L'ID du créateur du scénario
 * @param pdo $db Un objet de connexion à la base de données
 */
function addScenario($name,$mdp,$etat,$desc,$idC,$db):void{
    // Prépare une requête d'insertion de données dans la table "simulation"
    $insertSce=$db->prepare("INSERT INTO simulation(nom, cle, etat, description, idCreateur) VALUES (?,?,?,?,?)");
    // Exécute la requête avec les valeurs fournies en argument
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
 * @param pdo $db base de données
*/
function updateScenario($name,$mdp,$etat,$desc,$db):void {
    // Préparation de la requête de mise à jour du scénario
    $updateSce=$db->prepare("UPDATE simulation SET nom = ?, cle = ?, etat = ?, description = ? WHERE idScenario = ?");
    // Exécution de la requête en utilisant les valeurs fournies en paramètres et l'idScenario de la session actuelle
    $updateSce->execute(array($name, $mdp, $etat, $desc, $_SESSION['idScenario']));
}

/**
 * Ajoute une nouvelle question à la table "questions" de la base de données
 * 
 * @version 1.0
 * @author Anthony Williame <Anthony.williame@uphf.fr>
 * @param string $question La question à ajouter
 * @param int $idScenario L'ID du scénario auquel la question appartient
 * @param pdo $db L'objet PDO représentant la connexion à la base de données
 */
function addQuestions($question,$idScenario, $db):void{
    // Prépare la requête d'insertion de la nouvelle question dans la table "questions"
    $insertQuestion=$db->prepare("INSERT INTO questions(idScenario,Qscenario) VALUES (?,?)");

    // Exécute la requête avec les valeurs de $idScenario et $question
    $insertQuestion->execute(array($idScenario,$question));
}

/**
 * Met à jour la colonne Qscenario d'une ligne de la table questions dans la base de données
 * 
 * @param int $j Valeur de la colonne idQuestion de la ligne à mettre à jour
 * @param string $question Nouvelle valeur de la colonne Qscenario
 * @param int $idScenario Valeur de la colonne idScenario de la ligne à mettre à jour
 * @param PDO $db Connexion à la base de données
 */
function updateQuestions($j, $question, $idScenario, $db) {
    // Prépare la requête UPDATE
    $updateQuestion = $db->prepare("UPDATE questions SET Qscenario = ? WHERE idQuestion = ? AND idScenario = ?");

    // Exécute la requête en remplaçant les paramètres par les valeurs passées en argument
    $updateQuestion->execute(array($question, $j, $idScenario));
}

/**
 * Fonction pour insérer les valeurs dans le DPI, peu importe la table
 * 
 * PHP version 8
 * 
 * @version 2.0
 * @author Anthony WILLIAME <anthony.williame@uphf.fr>
 * @author Thomas Sandra <Thomas.Sandra@uphf.fr>
 * 
 * @param string $insert Le nom de la table dans laquelle les valeurs seront insérées
 * @param string $nbValues La chaîne de caractères contenant les placeholders pour les valeurs à insérer
 * @param array $values Un tableau contenant les valeurs à insérer, qui seront liées aux placeholders dans l'ordre où elles apparaissent dans le tableau
 * @param PDO $db La connexion à la base de données à utiliser pour exécuter la requête
 */
function insertDPI($insert, $nbValues, $values,$db){
    // Préparation de la requête INSERT avec placeholders pour les valeurs à insérer
    $sql=$db->prepare("INSERT INTO " . $insert . " VALUES " . $nbValues);

    // Exécution de la requête préparée avec les valeurs fournies
    $sql->execute($values);
}



function insertLOG($values, $db){
    $sql=$db->prepare("INSERT INTO log(idUtil, actions) VALUES (?,?)");
    $sql->execute($values);
}


function afficheUtilisateurs($values, $db)
{
    $query = $db->prepare("SELECT prenom, nom FROM utilisateur WHERE idUtil = ?");
    $query->execute($values);
    $utilisateurs = $query->fetch();

    echo "<strong>Nom</strong> : " . $utilisateurs[1] . " " . $utilisateurs[0] . " ";
}



/**
 * 
 * Récupère le dernier scénario créé en se basant sur l'ID le plus élevé dans la table simulation
 * 
 * PHP version 8
 * 
 * @version 1.0
 * @author anthony williame <anthony.williame@uphf.fr>
 * 
 * @param pdo $db Connexion à la base de données
 * @return int Valeur de l'ID du scénario le plus récent
 */
function selectMaxIdscenar($db){
        // Préparation de la requête SQL qui sélectionne le maximum de l'ID du scénario dans la table simulation
        $sql_requete=$db->prepare("SELECT max(idScenario) FROM simulation");

        // Exécution de la requête
        $sql_requete->execute();

        // Récupération de la valeur de l'ID du scénario
        $idscenario=$sql_requete->fetch();

        // Renvoi de la valeur de l'ID du scénario
        return $idscenario[0];
}

/**
 * Permet à l'admin de valider un utilisateur
 * @version 2.0
 * @author Thomas Sandra <Thomas.Sandra@uphf.fr>
 * @param string $mail Mail de l'utilisateur
 * @param pdo $db Connexion à la base de données
*/
function validerUtilisateur($mail, $db) {
    // Récupère les informations de l'utilisateur dans la table checkutilisateur
    $selectUser = $db->prepare("SELECT * FROM checkutilisateur WHERE mail = ?");
    $selectUser->execute(array($mail));
    $user = $selectUser->fetch();

    // Appelle la fonction s'inscrire avec les informations de l'utilisateur
    sinscrire($user['prenom'], $user['nom'], $user['role'], $mail, $user['mdp'], $db);

    // Envoie un email de confirmation à l'utilisateur
    $message = "Votre inscription a été accepté. Veuillez vous connecter grâce à l'adresse suivante : http://localhost/SAE-DPI/src/back/connexion.php";
    sendMailAtPerson($mail, $message, "Inscription accepté");

    // Supprime les informations de l'utilisateur de la table checkUtilisateur
    $deleteMail = $db->prepare("DELETE FROM checkUtilisateur WHERE mail = ?");
    $deleteMail->execute(array($mail));

    // Redirige l'utilisateur vers la page Valider.php
    page("Valider.php");
}

/**
 * Supprime un scénario dans la table "simulation" de la base de données
 * 
 * @param int $idScenario L'identifiant du scénario à supprimer
 * @param pdo $db Connexion à la base de données
 */
function deleteSimu($idScenario,$db) {
    // Préparation de la requête SQL pour supprimer une entrée dans la table "simulation"
    $deleteMail = $db->prepare("DELETE FROM simulation WHERE idScenario = ?");
    // Exécution de la requête en passant l'identifian du scénario en paramètre
    $deleteMail->execute(array($idScenario));
}

/**
 * Cette fonction permet de réinitialiser les utilisateurs ayant le rôle étudiant dans la base de données
 * 
 * @param pdo $db Connexion à la base de données
 */
function resetIns($db){
    // Préparation de la requête SQL pour supprimer tous les utilisateurs ayant le rôle étudiant
    $resetI=$db-> prepare("DELETE FROM utilisateur WHERE role=1");
    // Exécution de la requête SQL
    $resetI->execute();
}

/**
 * Cette fonction supprime un utilisateur de la base de données et envoie un email de notification
 * 
 * @param string $mail Mail de l'utilisateur qui va être refusé
 * @param pdo $db Connexion à la base de données
 */
function effacerUtilisateur($mail,$db) {
    // Préparation de la requête SQL pour supprimer l'utilisateur de la base de données
    $deleteMail = $db->prepare("DELETE FROM checkUtilisateur WHERE mail = ?");
    // Exécution de la requête en remplaçant le "?" par l'adresse email de l'utilisateur
    $deleteMail->execute(array($mail));

    // Préparation du message de notification à envoyer par email
    $message = "Votre inscription n'est pas légitime et a donc été refusé.";
    // Envoie de l'email à l'utilisateur
    sendMailAtPerson($mail, $message, "Refus d'inscription");

    // Redirection de l'utilisateur vers la page "Valider.php"
    page("Valider.php");
}

/**
 * Cette fonction renvoie le nombre de messages non lus par l'utilisateur
 * 
 * @version 1.0
 * @author Thomas Sandra <Thomas.Sandra@uphf.fr>
 * @param pdo $db Connexion à la base de données
 * @return int Nombre de messages non lus
 */
function number($db) {
    // On prépare une requête SQL qui sélectionne tous les enregistrements de la table "mail" où le champ "lu" est égal à 0 et où le champ "destinataire" est égal à l'ID de l'utilisateur enregistré dans la variable de session
    $selectMailsNonLus = $db->prepare("SELECT * FROM mail WHERE lu = ? AND destinataire = ?");
    // On exécute la requête en remplaçant les marqueurs "?" par les valeurs 0 et l'ID de l'utilisateur enregistré dans la variable de session
    $selectMailsNonLus->execute(array(0, $_SESSION['idUtil']));
    // On retourne le nombre de lignes retournées par la requête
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

function showBiologietxt ($db,$ipp){
    $donnees=$db->prepare("SELECT `chemin`, idTxt FROM `biologietxt` WHERE idPatient = ? ORDER BY idTxt  DESC");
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

    //création d'une fonction permettant de stocker les informations d'hématologie dans un txt 

    
    function txtHema($path, $name){
        if (!is_dir($path)){
              mkdir($path,0750,true);
        }
        $file=fopen($path.$name,"w");
        fwrite($file,"1\n");
        for($i=0;$i<18;$i++){
            if ($i==7 || $i==11 || $i==13 || $i==15 || $i==17){
                for($j=0; $j<3;$j++){
                    fwrite($file,$_POST['l'.$i.'c'.$j]."|");
                }
            }
            else if($i==10 || $i==12 || $i==14 || $i==16){
                    fwrite($file,$_POST['l'.$i]."|");
            }
            else {
                for($j=0; $j<4;$j++){
                    fwrite($file,$_POST['l'.$i.'c'.$j]."|");
                }
            }
            fwrite($file,"*\n");
        }
        fclose($path,$name);
        addNewFileInBiologie($path.$name);
    }
    

    //création d'une fonction permettant de stocker les informations d'hématologie dans un txt

    
        function txtBio($path,$name){
            if (!is_dir($path)){
                mkdir($path,0750,true);
            }
            $file=fopen($path.$name,"w"); 
            fwrite($file,"2\n");
            for($i=0;$i<8;$i++){
                if($i==4 || $i==6){
                    for ($j=0;$j<2;$j++){
                        fwrite($file,$_POST['l'.$i.'c'.$j]."|");
                    }
                }
                else if ($i==7) {
                    for($j=0; $j<4;$j++){
                        fwrite($file,$_POST['l'.$i.'c'.$j]."|");
                    }
                }
                else {
                    for($j=0; $j<3;$j++){
                        fwrite($file,$_POST['l'.$i.'c'.$j]."|");
                    }
                }
                fwrite($file,"*\n");
            }
            fclose($path.$name);
            addNewFileInBiologie($path.$name);
        }
    

    //création d'une fonction permettant de stocker les informations d'hématologie dans un txt

    
        function txtHemo($path,$name){
            if (!is_dir($path)){
                mkdir($path,0750,true);
            } 
            $file=fopen($path.$name,"w");
            fwrite($file,"1\n");
            for($i=0;$i<18;$i++){
                if ($i==2 || $i==6){
                    for($j=0; $j<2;$j++){
                        fwrite($file,$_POST['l'.$i.'c'.$j]."|");
                    }
                }
                else {
                    fwrite($file,$_POST['l'.$i]."|");     
                }
                fwrite($file,"*\n");
            }
            fclose($path.$name);
            addNewFileInBiologie($path.$name);
        }

        function maxBioTxt(){
            $select=$db->prepare("SELECT max(idTxt) FROM biologietxt WHERE idPatient=?");
            $select->execute(array($_SESSION['ipp']));
            $select= $select->fetchAll();
            return $select[0][1];
        }

function addNewFileInBiologie($path){
    $insert=$db->prepare("INSERT INTO biologietxt(idPatient,idTxt,chemin) values (?,?,?)");
    $insert->execute(array($_SESSION['ipp'],maxBioTxt(),$path));
}

