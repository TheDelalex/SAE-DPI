<?php
/**
 * Page de support technique où les utilisateurs peuvent poser des questions et l'administrateur y répondre, mais aussi voir toutes les réponses au question posé auparavant
 * 
 * PHP version 8
 * 
 * @version 1.0
 * @author Thomas Sandra <thomas.sandra@uphf.fr>
 */
require("../Model/connexion_DB.php");
require("../Model/functions.php");

require("functions.php");

function ajoutInfoFormulaire($question, $reponse, $categorie, $db) {
    if($question == "" || $reponse == "" || $categorie == "") {
        echo "Veuillez remplir tous les champs";
    } else {
        insertInto("question_support(idQuestion, categorie, question, reponse)", "(?, ?, ?, ?)", array(null, $categorie, $question, $reponse), $db);
    }
}

$q_etu = select("*", "question_etu", true, $db);

function deleteQuestion($sup, $db) {
    foreach($sup as $s) {
        deleteWhere("question_etu", "idQuestion = ?", array($s), $db);
    }
    page("support_technique.php");
}

function addQuestion($question_etu, $db) {
    if($question_etu == "") {
        echo "Veuillez entrer une question";
    } else {
        insertInto("question_etu(idQuestion, question, mail_etu)", "(?, ?, ?)", array(null, $question_etu, $_SESSION['mail']), $db);
    }
}

require("../View/support_technique.php");
?>