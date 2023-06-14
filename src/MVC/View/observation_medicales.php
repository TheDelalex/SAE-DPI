<?php 
/**
 * Fichier permettant d'inserer les images attendu dans courriers
 * 
 * PHP version 8
 * @author Anthony Williame <anthony.williame@uphf.fr>
 * @author Nathan Lermigeaux <nathan.lermigeaux@uphf.fr>
 * @author Alexandre Delloue <alexandre.delloue@uphf.fr>
 * @author Theo Vesque <theo.vesque@uphf.fr>
 * @version 1.1
 */

ob_start();


error_reporting(E_ALL);
ini_set("display_errors", 1);

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../View/Patient_Images.css">
    <title>Patient-ObservMedic</title>

</head>

<body>

    <?php include('../View/BanniereDPI.html'); ?>
    <h1>Observations Medicales</h1>


<!--Affichage de toutes les images sauvegarder dans la base de données ainsi que dans le dossier du patient-->
    <div class="page_suivante">
        <form action="observations_trans.php">
            <input class="bouton" type="submit" value="Page Suivante">
        </form>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script>
        <?php $donnees = showCourriers($db,(double)$_SESSION['ipp']); ?>
        let donnees = <?php echo json_encode($donnees) ?>;
        if (donnees.length != 0) {
            document.write('<div class="doc">');
            for (let i = 0; i < donnees.length; i++) {
                document.write('<div class="doc_child">');
                document.write('<img class="img" src="' + donnees[i][0] + '" alt="img_not_found"/>');
                <?php if ($_SESSION['visu']=="off"): ?>
                    document.write('<button onclick="deleteImg(' + i + ')" >supprimer</button>');
                <?php endif; ?>
                document.write('</div>');
            }
            document.write('</div>');
        }

        function deleteImg(i) {
            $.ajax({
                type: "POST",
                url: "#",
                data: {
                    value: donnees[i]
                },
                success: function(data) {}
            });
            <?php
            deleteImage($db, $_POST['value']);
            ?>
            setTimeout(() => {window.location.replace("observation_medicales.php"); }, 500);
        }
    </script>
    
    
    <form class="ajout_doc" method="POST" enctype="multipart/form-data">
        <input class="bouton" type="file" id="fichier" name="fichier" />
        <input class="bouton" type="submit" name="submit" value="Valider">
    </form>
    
    

    <?php
    if (isset($_POST['submit'])) {
        if (is_uploaded_file($_FILES['fichier']['tmp_name'])) {
            $fichier = $_FILES['fichier']['tmp_name'];
            $nom = basename($_FILES['fichier']['name']);
            $nomDir = "Fichiers/".$_SESSION['ipp']."/"."Courriers/";
            $nomDestination = $nomDir.$nom;
            if (!file_exists($nomDestination)) {
                $idIma = $donnees[0][1] + 1;
                if (!is_dir($nomDir)){
                    mkdir($nomDir,0750,true);
                }
                insert((double)$_SESSION['ipp'], $idIma, $nomDestination, $db);
                move_uploaded_file($fichier, $nomDestination);
                $_FILES['fichier'] = null;
                page("observation_medicales.php");
            }
        }
    }

     /*Suppression d'une image de la base de données ainsi que du dossier du patient*/
     /*
     function deleteImage($db, $donnees)
     {
         $delete = $db->prepare("DELETE FROM courriers WHERE idImage=? AND chemin=?");
         $delete->execute(array($donnees[1], $donnees[0]));
         unlink($donnees[0]);
     }
     */
    ?>

<?php
        
        // Si l'utilisateur est un enseignant et qu'il est sur la page de correction, affiche un textarea pour qu'il puisse renseigner un commentaire sur le travail de l'étudiant 
        if($_SESSION['role'] == 2 && $_SESSION['correct'] == 'on')
        { 
          //récupère le commentaire
          $com = selectWhere("com_observation_medicales", "commentaire_correction", "id_scenario = ?", array($_SESSION['idScenario']), false, $db);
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
          $update = $db->prepare("UPDATE commentaire_correction SET com_observation_medicales = ?  WHERE id_scenario = ? && id_patient = ?");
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