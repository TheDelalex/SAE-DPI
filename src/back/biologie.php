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


// On récupère les fonctions depuis le fichier correspondant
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
    <?php
    include_once('../visu/BanniereDPI.html');
    require('../fonctions/functions.php');
    require('../fonctions/connexion_DB.php');
    ?>
    <h1>Biologie</h1>

    <!-- Bouton permettant de quitter et de sauvegarder -->
    <div class="page_suivante">
        <form action="selectionDPI.php">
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
        <?php
        // On récupère les données de la biologie du patient depuis la base de données
        $infos = showBiologietxt($db,$_SESSION['ipp']); ?>
        let infos = <?php echo json_encode($infos) ?>;
        // Si des données ont été récupérées
        if (infos.length != 0) {
            // On génère une div contenant chaque image et éventuellement un bouton de suppression
            document.write('<div class="doc">');
            for (let i = 0; i < infos.length; i++) {
                document.write('<div class="doc_child">');
                document.write('<img class="img" src="' + infos[i][0] + '" alt="img_not_found">');;
                // Si l'option de visualisation est désactivée, on affiche le bouton de suppression d'image
                document.write('<button onclick="deleteImg(' + i + ')" >visualiser</button>');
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
        // Si un fichier a été téléchargé
        if (is_uploaded_file($_FILES['fichier']['tmp_name'])) {
            // On récupère le nom et le chemin du fichier téléchargé
            $fichier = $_FILES['fichier']['tmp_name'];
            $nom = basename($_FILES['fichier']['name']);
            // On crée le chemin du dossier où stocker le fichier
            $nomDir = "../Fichiers/".$_SESSION['ipp']."/"."Biologie/";
            $nomDestination = $nomDir.$nom;
            // Si le dossier n'existe pas, on crée un dossier correspondant au $nomDir
            if (!file_exists($nomDestination)) {
                $idIma = $donnees[0][1] + 1;
                if (!is_dir($nomDir)){
                    mkdir($nomDir,0750,true);
                }
                $insert = $db->prepare("INSERT INTO biologie(idPatient,idImage,`chemin`) VALUES (?,?,?)");
                $insert->execute(array($_SESSION['ipp'], $idIma, $nomDestination));
                // On ajoute le fichier téléchargé au dossier correspondant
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