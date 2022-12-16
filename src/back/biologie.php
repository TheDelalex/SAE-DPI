<?php 
/**
 * Fichier permettant d'inserer les images attendu dans biologie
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
    <link rel="stylesheet" href="../visu/Patient_Images.css">
    <title>Patient-Biologie</title>

</head>

<body>

    <?php include_once('../visu/BanniereDPI.html'); ?>
    <h1>Biologie</h1>
    <?php
    require('../fonctions/functions.php');
    require('../fonctions/connexion_DB.php');
    ?>

    <div class="page_suivante">
        <form action="selectionDPI.php">
            <input class="bouton" type="submit" value="Quitter et Sauvegarder">
        </form>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script>
        <?php $donnees = showBiologie($db,$_SESSION['ipp']); ?>
        let donnees = <?php echo json_encode($donnees) ?>;
        if (donnees.length != 0) {
            document.write('<div class="doc">');
            for (let i = 0; i < donnees.length; i++) {
                document.write('<div class="doc_child">');
                document.write('<img class="img" src="' + donnees[i][0] + '" alt="img_not_found"/>');
                <?php if ($_SESSION['visu']=="off"){ ?>
                    document.write('<button onclick="deleteImg(' + i + ')" >supprimer</button>');
                <?php } ?>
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
            setTimeout(() => {window.location.replace("biologie.php"); }, 500);
        }
    </script>

    <?php if ($_SESSION['visu']=="off"){?>
    <form class="ajout_doc" method="POST" enctype="multipart/form-data">
        <input class="bouton" type="file" id="fichier" name="fichier" />
        <input class="bouton" type="submit" name="submit" value="Valider">
        <br><br>
        <input class="bouton" type="button" onclick="window.open('patient-formulaireBiologie.php')" value="Créer un fichier manuellement">
    </form>
    <?php } ?>

    <?php
    if (isset($_POST['submit'])) {
        if (is_uploaded_file($_FILES['fichier']['tmp_name'])) {
            $fichier = $_FILES['fichier']['tmp_name'];
            $nom = basename($_FILES['fichier']['name']);
            $nomDir = "../Fichiers/".$_SESSION['ipp']."/"."Biologie/";
            $nomDestination = $nomDir.$nom;
            if (!file_exists($nomDestination)) {
                $idIma = $donnees[0][1] + 1;
                if (!is_dir($nomDir)){
                    mkdir($nomDir,0750,true);
                }
                $insert = $db->prepare("INSERT INTO biologie(idPatient,idImage,`chemin`) VALUES (?,?,?)");
                $insert->execute(array($_SESSION['ipp'], $idIma, $nomDestination));
                move_uploaded_file($fichier, $nomDestination);
                $_FILES['fichier'] = null;
                header("location:biologie.php");
            }
        }
    }

    function deleteImage($db, $donnees)
    {
        $delete = $db->prepare("DELETE FROM biologie WHERE idImage=? AND chemin=?");
        $delete->execute(array($donnees[1], $donnees[0]));
        unlink($donnees[0]);
    }
    ?>
</body>

</html>