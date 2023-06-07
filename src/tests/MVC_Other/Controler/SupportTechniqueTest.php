<?php
require 'MVC_Other/Model/functions.php';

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

function page($name) {
    echo "<script type='text/javascript'>document.location.replace('" . $name. "');</script>";
}

function ajoutInfoFormulaire($question, $reponse, $categorie, $db) {
    if($question == "" || $reponse == "" || $categorie == "") {
        echo "Veuillez remplir tous les champs";
    } else {
        insertInto("question_support(idQuestion, categorie, question, reponse)", "(?, ?, ?, ?)", array(null, $categorie, $question, $reponse), $db);
    }
}

function deleteQuestion($sup, $db) {
    foreach($sup as $s) {
        deleteWhere("question_etu", "idQuestion = ?", array($s), $db);
    }
    page("support_technique.php");
}

function validerCategorie($categorie, $db) {
    if($categorie == "") {
        echo "Choisissez une catégorie";
    } else {
        $q = selectWhere("*", "question_support", "categorie = ?", array($categorie), true, $db);

        $i = 0;
        echo "<div class='liste_question'>";
            foreach($q as $question) {
                echo "<div class='accordion'>";
                    echo "<div class='accordion-item'";
                        echo "<button id='accordion-button-$i' aria-expanded='false'>";
                            echo "<span class='accordion-title'>";
                                echo $question[2];
                            echo "</span>";
                            echo "<span class='icon' aria-hidden='true'></span>";
                        echo "</button>";
                        echo "<div class='accordion-content'>";
                            echo "<p>".$question[3]."</p>";
                        echo "</div>";
                    echo "</div>";
                echo "</div>";
                $i += 1;
            }
        echo "</div>";
    }
}

function addQuestion($question_etu, $db) {
    if($question_etu == "") {
        echo "Veuillez entrer une question";
    } else {
        insertInto("question_etu(idQuestion, question, mail_etu)", "(?, ?, ?)", array(null, $question_etu, $_SESSION['mail']), $db);
    }
}

use PHPUnit\Framework\TestCase;

class SupportTechniqueTest extends TestCase {
    
    private $db;

    public function setUp() : void {
        $this->db = new PDO('mysql:host=localhost;dbname=sae dpi', 'root', 'root');
    }

    public function testAjoutInfoFormulaire() {
        // Test pour une entrée valide.
        $this->expectOutputString("");
        ajoutInfoFormulaire("Question", "Réponse", "Catégorie", $this->db);

        // Test pour une entrée invalide.
        $this->expectOutputString("Veuillez remplir tous les champs");
        ajoutInfoFormulaire("", "Réponse", "Catégorie", $this->db);

        deleteWhereWithoutValues("question_support", "reponse = 'Réponse'", $this->db);
    }

    public function testDeleteQuestion() {
        // Insérez des données dans la table question_etu pour tester la suppression.
        insertInto("question_etu(idQuestion, question, mail_etu)", "(?, ?, ?)", array(-1, 'Question 1', 'mail1@test.com'), $this->db);
        insertInto("question_etu(idQuestion, question, mail_etu)", "(?, ?, ?)", array(-2, 'Question 2', 'mail2@test.com'), $this->db);

        // Test pour la suppression.
        deleteQuestion(array(-1, -2), $this->db);

        // Vérifiez si les données ont été supprimées avec succès.
        $result = selectWhereWithoutValues("*", "question_etu", "idQuestion = -1", true, $this->db);
        $this->assertCount(0, $result);
    }

    public function testValiderCategorie() {
        // Insérez des données dans la table question_support pour tester la sélection
        insertInto("question_support(idQuestion, categorie, question, reponse)", "(?, ?, ?, ?)", array(-1, 'Catégorie 1', 'Question 1', 'Réponse 1'), $this->db);
        insertInto("question_support(idQuestion, categorie, question, reponse)", "(?, ?, ?, ?)", array(-2, 'Catégorie 2', 'Question 2', 'Réponse 2'), $this->db);

        // Test pour une catégorie valide.
        $this->expectOutputRegex('/<div class=\'liste_question\'>.*Question 1.*<\/div>/s');
        validerCategorie("Catégorie 1", $this->db);

        // Test pour une catégorie invalide.
        $this->expectOutputString("Choisissez une catégorie");
        validerCategorie("", $this->db);

        deleteWhereWithoutValues("question_support", "idQuestion = -1", $this->db);
        deleteWhereWithoutValues("question_support", "idQuestion = -2", $this->db);
    }

    public function testAddQuestion() {
        $_SESSION['mail'] = 'john.doe@example.com';

        // Test pour une entrée valide
        $this->expectOutputString("");
        addQuestion("Question", $this->db);

        // Test pour une entrée invalide.
        $this->expectOutputString("Veuillez entrer une question");
        addQuestion("", $this->db);

        deleteWhereWithoutValues("question_etu", "question = 'Question'", $this->db);
    }

    public function tearDown() : void {
        $this->db = null;
    }
}
?>