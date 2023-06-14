<?php 
/**
 * Ce fichier permet d'afficher les images associées à la biologie d'un patient dans une page web.
 * 
 * PHP version 8
 * 
 * @author Nathan Lermigeaux <nathan.lermigeaux@uphf.fr>
 * @author Alexandre Delloue <alexandre.delloue@uphf.fr>
 * @version 1.1
 */

// On inclut le fichier BanniereDPI.html à l'emplacement indiqué
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../View/Patient_Images.css">
    <title>Patient-Biologie</title>

</head>

<body>
    <?php
    include_once('../View/BanniereDPI.html');
    ?>
    <h1>Biologie</h1>

    <!-- Bouton permettant de quitter et de sauvegarder -->
    <div class="page_suivante">
        <form action="../Controler/selectionDPI.php">
            <input class="bouton" type="submit" value="Quitter et Sauvegarder">
        </form>
    </div>


    <!-- Script jQuery permettabt de générer le contenue de la page en fonction des données récupérées depuis la base de données -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script>
        <?php
        // On récupère les données de la biologie du patient depuis la base de données
        $donnees = showBiologie($db,$_SESSION['ipp']); ?>
        let donnees = <?php echo json_encode($donnees) ?>;
        // Si des données ont été récupérées
        if (donnees.length != 0) {
            // On génère une div contenant chaque image et éventuellement un bouton de suppression
            document.write('<div class="doc">');
            for (let i = 0; i < donnees.length; i++) {
                document.write('<div class="doc_child">');
                document.write('<img class="img" src="' + donnees[i][0] + '" alt="img_not_found">');
                // Si l'option de visualisation est désactivée, on affiche le bouton de suppression d'image
                <?php if ($_SESSION['role']==2){ ?>
                document.write('<button onclick="deletefile(' + i + ')" >supprimer</button>');
                <?php } ?>
                document.write('</div>');
            }
            document.write('</div>');
        }
       

        /**
         * Fonction permettant de supprimer une image de la page et du serveur
         * @param {int} i - L'index de l'image à supprimer dans le tableau données
         */
        function deletefile(i) {
            // On envoie une requête AJAX avec les données de l'image à supprimer
            $.ajax({
                type: "POST",
                url: "#",
                data: {
                    value: donnees[i]
                },
                success: function(data) {}
            });
            // On supprime l'image de la base de données
            <?php
            deleteImage($db, $_POST['value']);
            ?>
            // On recharge la page après 500ms
            setTimeout(() => {window.location.replace("biologie.php"); }, 500);
        }
    </script>

    <!-- Formulaire permettant d'ajouter une nouvelle image ou de créer un fichier manuellement -->
    <form class="ajout_doc" method="POST" enctype="multipart/form-data">
        <input class="bouton" type="file" id="fichier" name="fichier" />
        <input class="bouton" type="submit" name="submit" value="Valider">
        <br><br>
        <input class="bouton" type="button" onclick="window.open('patient-formulaireBiologie.php')" value="Créer un fichier manuellement">
    </form>

    <?php
    // Si le formulaire a été soumis
    if (isset($_POST['submit'])) {
        submit($donnees, "biologie.php", $db);
    }
    ?>

<?php
        
        // Si l'utilisateur est un enseignant et qu'il est sur la page de correction, affiche un textarea pour qu'il puisse renseigner un commentaire sur le travail de l'étudiant 
        if($_SESSION['role'] == 2 && $_SESSION['correct'] == 'on')
        { 
          //récupère le commentaire
          $com = selectWhere("com_biologie", "commentaire_correction", "id_scenario = ?", array($_SESSION['idScenario']), false, $db);
          ?>
          <!-- Textarea pour le commentaire -->
          <div class="div_commentaire">
          <h2>Entrez un commentaire concernant cette page :</h2>
            <form method="post">
                <textarea rows="6" cols="50" name="commentaire" placeholder="Entrez votre commentaire ..."  class="commentaire"></textarea><br>
                <input type="submit" name="valider_com" value="Valider commentaire" class="bouton">
            </form>
          </div>
        <?php 
        
  
        // si il appuie sur valider, alors le commentaire est enregistré dans la table de l'étudiant 
        if(isset($_POST['valider_com']))
        {
          $update = $db->prepare("UPDATE commentaire_correction SET com_biologie = ?  WHERE id_scenario = ? && id_patient = ?");
          $update->execute(array($_POST['commentaire'], $_SESSION['idScenario'], $_SESSION['ipp']));
          //updateWhere("commentaire_correction", "com_prescription = ?", "id_scenario = ? && id_user = ?" , array($_POST['commentaire'], $_SESSION['idScenario'], $_SESSION['userId']), $db);
        }
  
        }
  
        
          // si l'utilisateur est un étudiant, alors le commentaire est affiché 
          if($_SESSION['role'] == 1 && $_SESSION['visu'] == 'on')
          {
            //$com = selectWhere("*", "commentaire_correction", "id_scenario = ? AND id_patient", array($_SESSION['idScenario'], $_SESSION['ipp']), false, $db);
            $select = $db->prepare("SELECT * FROM commentaire_correction WHERE id_scenario = ? && id_patient = ?");
            $select->execute(array($_SESSION['idScenario'], $_SESSION['ipp']));
            $com = $select->fetch();
  
            echo "<div class='div_commentaire'>";
              echo "<h2>" . "Commentaire de votre enseignant :" . "</h2>";
              echo "<p>" . nl2br($com['com_observation_medicales']) . "</p>";
            echo "</div>";
          }

    ?>
</body>

</html>