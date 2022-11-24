<?php 
/**
 * Fichier permettant d'inserer les images attendu dans imagerie
 * 
 * PHP version 8
 * 
 * @author Nathan Lermigeaux <nathan.lermigeaux@uphf.fr>
 * @author Alexandre Delloue <alexandre.delloue@uphf.fr>
 * @version 1.0
 */
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="Patient_Images.css">
    <title>Patient-Imagerie</title>

</head>

<body>

    <?php include_once('BanniereDPi.html'); ?>
    <h1>Imagerie</h1>
    <?php
    require('functions.php');
    require('connexion_DB.php');
    ?>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script>
        <?php $donnees = showImagerie($db,(double)$_SESSION['ipp']); ?>
        let donnees = <?php echo json_encode($donnees) ?>;
        if (donnees.length != 0) {
            document.write('<div class="doc">');
            for (let i = 0; i < donnees.length; i++) {
                document.write('<div class="doc_child">');
                document.write('<img class="img" src="' + donnees[i][0] + '" alt="img_not_found"/>');
                if ($_SESSION['visu']=="off"){
                    document.write('<button onclick="deleteImg(' + i + ')" >supprimer</button>');
                }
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
            setTimeout(() => {window.location.replace("imagerie.php"); }, 500);
        }
    </script>
    
    <?php if ($_SESSION['visu']=="off"){?>
    <form class="ajout_doc" method="POST" enctype="multipart/form-data">
        <input class="bouton" type="file" id="fichier" name="fichier" />
        <input class="bouton" type="submit" name="submit" value="Valider">
    </form>
    <?php } ?>
    <form action="diagramme_soin.php">
        <input class="bouton" type="submit" value="Page Suivante">
    </form>

    <?php
    if (isset($_POST['submit'])) {
        if (is_uploaded_file($_FILES['fichier']['tmp_name'])) {
            $fichier = $_FILES['fichier']['tmp_name'];
            $nom = basename($_FILES['fichier']['name']);
            $nomDir = "Fichiers/".$_SESSION['ipp']."/"."Imagerie/";
            $nomDestination = $nomDir.$nom;
            if (!file_exists($nomDestination)) {
                $idIma = $donnees[0][1] + 1;
                if (!is_dir($nomDir)){
                    mkdir($nomDir,0750,true);
                }
                $insert = $db->prepare("INSERT INTO imagerie(idPatient,idImage,`chemin`) VALUES (?,?,?)");
                $insert->execute(array((double)$_SESSION['ipp'], $idIma, $nomDestination));
                move_uploaded_file($fichier, $nomDestination);
                $_FILES['fichier'] = null;
                header("location:imagerie.php");
            }
        }
    }

    function deleteImage($db, $donnees)
    {
        $delete = $db->prepare("DELETE FROM imagerie WHERE idImage=? AND chemin=?");
        $delete->execute(array($donnees[1], $donnees[0]));
        unlink($donnees[0]);
    }
    ?>
</body>

</html>