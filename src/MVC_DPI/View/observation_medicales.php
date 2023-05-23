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

// Inclure les fonctions
require_once("../Model/connexion_DB.php");
require_once("../Model/observation_medicales.php");
require_once("../Controler/observation_medicales.php");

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
    <link rel="stylesheet" href="../View/CSS/Patient_Images.css">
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
                $insert = $db->prepare("INSERT INTO courriers(idPatient,idImage,`chemin`) VALUES (?,?,?)");
                $insert->execute(array((double)$_SESSION['ipp'], $idIma, $nomDestination));
                move_uploaded_file($fichier, $nomDestination);
                $_FILES['fichier'] = null;
                header("location:observation_medicales.php");
            }
        }
    }
    /*Suppression d'une image de la base de données ainsi que du dossier du patient*/
    function deleteImage($db, $donnees)
    {
        $delete = $db->prepare("DELETE FROM courriers WHERE idImage=? AND chemin=?");
        $delete->execute(array($donnees[1], $donnees[0]));
        unlink($donnees[0]);
    }
    ?>
</body>

</html>