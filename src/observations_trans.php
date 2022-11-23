<?php
require('functions.php');
/**
 * Page pour les intervenants
 * 
 * 
 *PHP version 8
 * 
 * @version 1.0
 * @author Theo Vesque
 * @author Anthony Williame <anthony.williame@uphf.fr>
 */
error_reporting(E_ALL);
ini_set("display_errors", 1);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="observations_trans.css">
    <link rel="stylesheet" href="Patient_Images.css">
    <title>Observations</title>
    <script src="functions.js"></script>
    <link rel="stylesheet" href="observations_trans.css">
</head>
<body>
    <?php include("BanniereDPI.html");?>
    <form method="POST">
    <div class="observation block">
        <textarea rows="5" cols="80" type="text" name="observationMedic" placeholder="Observations transport" oninput="AgrandirTailleTextarea(this);"></textarea>
    </div>
    <div class="table block">
        <table id="tableau">
            <thead>
                <tr>
                    <th>Dates</th>
                    <th>Initiales</th>
                    <th>Cibles</th>
                    <th>Donnees</th>
                    <th>Actions</th>
                    <th>Resultats</th>
                </tr>
            </thead>
            
            <tbody>
                <tr>
                    <td><input type="date" name="date0" placeholder="Date"></td>
                    <td><input type="text" name="initiales0" placeholder="Initiales"></td>
                    <td><input type="text" name="cibles0" placeholder="Cibles"></td>
                    <td><input type="text" name="donnees0" placeholder="Données"></td>
                    <td><input type="text" name="actions0" placeholder="Actions"></td>
                    <td><input type="text" name="resultats0" placeholder="Resultats"></td>
                </tr>
            </tbody>
        </table>
    </div>
    <div class="block_bouton">
        <input class="bouton" type="button" value="Ajouter une action" name="addAction" onclick="addLigneObserv()">
        <input class="bouton" type="submit" name="valider" value="Valider">
    </div>
    </form>    

</body>

<?php
if(isset($_POST['valider'])){
    $ipp=selectPatient($db);
    $idscenario=selectMaxIdscenar($db);
    $ok = true;
    $j=0;
        while ($ok) {
            if(isset($_POST['date'.$j])){
                $date=$_POST["date".$j];
                $initiales=$_POST["initiales".$j];
                $cibles=$_POST["cibles".$j];
                $donnees=$_POST["donnees".$j];
                $action=$_POST["actions".$j];
                $resultat=$_POST["resultats".$j];
                insertDPI("observetrans(ipp,idScenario,observationmedic,`date`,initiales,cible,donnees,`action`,resultat)","(?,?,?,?,?,?,?,?,?)",
                array($ipp,$idscenario,$_POST['observationMedic'],$date,$initiales,$cibles,$donnees,$action,$resultat),$db);
                $j=$j+1;
                }
            else {
                $ok = false;
            }
        
    }
header("Location: observation_medicales.php");
}
?>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script>
        <?php $donnees = showCourriers($db,(double)$_SESSION['ipp']); ?>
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
            setTimeout(() => {window.location.replace("observations_trans.php"); }, 500);
        }
    </script>

    <?php if ($_SESSION['visu']=="off"){?>
    <form class="ajout_doc" method="POST" enctype="multipart/form-data">
        <input class="bouton" type="file" id="fichier" name="fichier" />
        <input class="bouton" type="submit" name="submit" value="Valider">
    </form>
    <?php } ?>

    <?php
    if (isset($_POST['submit'])) {
        if (is_uploaded_file($_FILES['fichier']['tmp_name'])) {
            $fichier = $_FILES['fichier']['tmp_name'];
            $nom = basename($_FILES['fichier']['name']);
            $nomDir = "Fichiers/".$_SESSION['ipp']."/"."observations_trans/";
            $nomDestination = $nomDir.$nom;
            if (!file_exists($nomDestination)) {
                $idIma = $donnees[0][1] + 1;
                if (!is_dir($nomDir)){
                    mkdir($nomDir,0750,true);
                }
                $insert = $db->prepare("INSERT INTO obserTransImg(idPatient,idImage,`chemin`) VALUES (?,?,?)");
                $insert->execute(array((double)$_SESSION['ipp'], $idIma, $nomDestination));
                move_uploaded_file($fichier, $nomDestination);
                $_FILES['fichier'] = null;
                header("location:observations_trans.php");
            }
        }
    }

    function deleteImage($db, $donnees)
    {
        $delete = $db->prepare("DELETE FROM obserTransImg WHERE idImage=? AND chemin=?");
        $delete->execute(array($donnees[1], $donnees[0]));
        unlink($donnees[0]);
    }
    ?>

</html>