<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../visu/support_technique.css">
    <title>Support technique</title>
</head>
<body>

    <?php
         require('../fonctions/functions.php');
        if ($_SESSION['role']!=3){
            include('../visu/Banniere.html');
        }
        else{
        include('../visu/BanniereAdmin.html'); 
        }
        require('../fonctions/connexion_DB.php');
       
    ?>

    <h1>Support technique</h1>

    <?php
    
        //si l'utilisateur est l'admin : 
	    if($_SESSION['role'] == '3') { ?>
            <div class="container">
                <h2>Ajouter une nouvelle question :</h2>
                <form method="post">
                    <select name="categorie">
                        <option value="">-- Chosissez une catégorie --</option>
                        <option value="Compte">Compte</option>
                        <option value="Messagerie">Messagerie</option>
                        <option value="Simulation">Simulation</option>
                        <option value="DPI">DPI</option>
                        <option value="Autres">Autres</option>
                    </select>
                    <br>

                    <textarea name="question"  cols="50" rows="10" placeholder="Entrez la question ..."></textarea>
                    <br>
                    <textarea name="reponse"  cols="50" rows="10" placeholder="Entrez la réponse ..."></textarea>
                    <br>

                    <input class="bouton" type="submit" name="valider" value="Valider">
                </form>

                <?php

                    if(isset($_POST['valider']))
                    {
                        //permet d'ajouter les informations du formulaire dans la BDD
                        if(isset($_POST['question'], $_POST['reponse'], $_POST['categorie'])) 
                        {
                            $insert = $db->prepare("INSERT INTO question_support(idQuestion, categorie, question, reponse) VALUES(?, ?, ?, ?)");
                            $insert->execute(array(null, $_POST['categorie'], $_POST['question'], $_POST['reponse']));
                        
                        }
                        //vérifie que tous les champs sont remplis
                        if($_POST['question']=="" || $_POST['reponse']=="" || $_POST['categorie']=="") {
                            echo "Veuillez remplir tous les champs";
                        }
                    }

                ?>
            </div>


    
    <div class="container">
        <h2>Vos questions en attente : </h2>

        <form method="post">
            <?php 
            //affiche les questions posées par les étudiants

            $question_etu= $db->prepare("SELECT * FROM question_etu");
            $question_etu->execute();
            $q_etu =$question_etu->fetchAll();

            $i=0;
            foreach($q_etu as $q) {
                echo "<input type='checkbox' name='sup[]' value='".$q_etu[$i][0]."'/>" ;
                echo $q_etu[$i][1]."<br>". $q_etu[$i][2]. 
                    "<input type='submit' name='envoyer_mail' value='envoyer mail'/>"
                    ."<br><br>";
                $mail_etu = $q_etu[$i][2];
                $i+=1;
            }

            if(isset($_POST['envoyer_mail']))
            {
                $_SESSION['mail_etu'] = $mail_etu;
                header("Location: message.php");
            }

            echo "<input class='bouton' type='submit' name='supprimer' value='Supprimer'/>" ;



            if(isset($_POST['supprimer'])) {
                foreach($_POST['sup'] as $s) {
                    $delete = $db->prepare("DELETE FROM question_etu WHERE idQuestion = ?");
                    $delete->execute(array($s)); 
                }
                header("Location: support_technique.php");
            }    
            ?>
        </form>
    </div>
    <?php } //Fin de la partie admin ?>


    <?php 
    
    //si l'utilisateur est un étudiant ou un enseignant : 
    if($_SESSION['role'] == '1' || $_SESSION['role'] == '2') { ?>

        <div class="container">
        
            <!-- Formulaire pour choisir une catégorie -->
            <form method="post">
                <select name="categorie">
                    <option value="">-- Chosissez une catégorie --</option>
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
            }?>
        </div>
                
    

    <div class="container">
        <h2>Aucune réponse à votre question ?</h2>
        <form method="POST">
            <textarea name="question_etu"  cols="50" rows="10" placeholder="Entrez votre question ..."></textarea>
            <br>
            <input class="bouton" type="submit" name="envoyer" value="Envoyer question">
        </form>
            
        <?php
            if(isset($_POST['envoyer']))
            {
                if($_POST['question_etu']=="") {
                    echo "Veuillez entrer une question";
                }
                $insert = $db->prepare("INSERT INTO question_etu(idQuestion, question, mail_etu) VALUES(?, ?, ?)");
                $insert->execute(array(null, $_POST['question_etu'], $_SESSION['mail']));
            }
        } //Fin de la partie étudiante/enseignante
    ?>
    </div>
    




    
    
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