<?php
/**
 * Description
 * 
 * PHP version 8
 * 
 * @version 1.0.1
 * @author Théo Vesque
 * @author Thomas Sandra <thomas.sandra@uphf.fr>
 */
?>
<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="../View/support_technique.css">
        <title>Support technique</title>
    </head>
    <body>
        <?php include(userConnected()); ?>
        <h1>Support technique</h1>

        <?php if($_SESSION['role'] == 3): ?>
            <div class="container">
                <h2>Ajouter une nouvelle question :</h2>
                <form method="post">
                    <select name="categorie">
                        <option value="">-- Choisissez une catégorie --</option>
                        <option value="Compte">Compte</option>
                        <option value="Messagerie">Messagerie</option>
                        <option value="Simulation">Simulation</option>
                        <option value="DPI">DPI</option>
                        <option value="Autres">Autres</option>
                    </select>
                    <br>

                    <textarea name="question" cols="50" rows="10" placeholder="Entrez la question..."></textarea>
                    <br>
                    <textarea name="reponse" cols="50" rows="10" placeholder="Entrez la réponse..."></textarea>
                    <br>
                    
                    <input class="bouton" type="submit" name="valider" value="Valider">
                </form>
                <?php
                if(isset($_POST['valider'])) {
                    ajoutInfoFormulaire($_POST['question'], $_POST['reponse'], $_POST['categorie'], $db);
                }
                ?>
            </div>
            <div class="container">
                <h2>Vos questions en attente :</h2>

                <form method="post">
                    <?php
                    foreach($q_etu as $q) {
                        echo "<input type='checkbox' name='sup[]' value='".$q[0]."'/>";
                        echo $q[1]."<br>".$q[2]."<input type='submit' name='envoyer_mail' value='envoyer mail' />"."<br><br>";
                        $mail_etu = $q[2];
                    }

                    if(isset($_POST['envoyer_mail'])) {
                        $_SESSION['mail_etu'] = $mail_etu;
                        page("../Controler/message.php");
                    }

                    echo "<input class='bouton' type='submit' name='supprimer' value='Supprimer' />";

                    if(isset($_POST['supprimer'])) {
                        deleteQuestion($_POST['sup'], $db);
                    }
                    ?>
                </form>
            </div>
        <?php endif;

        if($_SESSION['role'] != 3): ?>
            <div class="container">
                <form method="POST">
                    <select name="categorie">
                        <option value="">-- Choisissez une catégorie -- </option>
                        <option value="Compte">Compte</option>
                        <option value="Messagerie">Messagerie</option>
                        <option value="Simulation">Simulation</option>
                        <option value="DPI">DPI</option>
                        <option value="Autres">Autres</option>
                    </select>
                    <br>

                    <input class="bouton" type="submit" name="valider" value="Valider">
                </form>

                <?php
                if(isset($_POST['valider']))
                {   
                    if($_POST['categorie']=="") {
                        echo "Chosissez une catégorie";
                    }
    
                    $categorie = $_POST['categorie'];
    
                    //récupère dans la BDD chaque lignes pour la catégorie choisie
                    $question= $db->prepare("SELECT * FROM question_support WHERE categorie = ?");
                    $question->execute(array($categorie));
                    $q =$question->fetchAll();
    
                    //affiche toutes les questions et réponses pour la catégorie choisie
                    $nb = 0;
                    $j=0;
                    echo"<div class='liste_question'>";
                        foreach($q as $question)
                        {
                            echo"<div class='accordion'>";
                                    echo"<div class='accordion-item'>";
                                        echo"<button id='accordion-button-$j' aria-expanded='false'>";
                                        echo"<span class='accordion-title'>";
                                            echo $q[$nb][2];
                                        echo"</span>";
                                        echo("<span class='icon' aria-hidden='true'></span>");
                                        echo"</button>";
                                            echo"<div class='accordion-content'>";
                                                echo "<p>".$q[$nb][3]. "</p>";
                                            echo"</div>";
                                    echo"</div>";
                            echo"</div>";
    
                            $nb+=1;
                            $j=+1;
                        } 
                        $i=0;
                    echo "</div>";
                }
                ?>
            </div>
            <div class="container">
                <h2>Aucune réponse à votre question ?</h2>
                <form method="POST">
                    <textarea name="question_etu" cols="50" rows="10" placeholder="Entrez votre question..."></textarea>
                    <br>
                    <input class="bouton" type="submit" name="envoyer" value="Envoyer question">
                </form>

                <?php
                if(isset($_POST['envoyer'])) {
                    addQuestion($_POST['question_etu'], $db);
                }
                ?>
            </div>
        <?php endif; ?>
        <script>
        const items = document.querySelectorAll(".accordion button");
        console.log(items);
        function toggleAccordion() {
            const itemToggle = this.getAttribute('aria-expanded');

            
            for (i = 0; i < items.length; i++) {
                items[i].setAttribute('aria-expanded', 'false');
            }
            
            if (itemToggle == 'false') {
                this.setAttribute('aria-expanded', 'true');
            }
        }

        items.forEach(item => item.addEventListener('click', toggleAccordion));
    </script>
    </body>
</html>