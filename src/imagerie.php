<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient-Imagerie</title>
    
</head>
<body>
<?php include ('Banniere.html'); ?>
<h1>Imagerie</h1>
<form method="POST" enctype="multipart/form-data">
    <input type="file" id="fichier" name="fichier" />
    <input type="submit" name="submit" value="valider">
    <button onclick=deleteImage(1,$db,$donnees)>supprimer</button>
</form>
    <?php
    require('functions.php');
    require('connexion_DB.php');
    ?>

<script>
        <?php $donnees=showRadio($db);
        $idIma=$donnees[0][1]+1;
        ?>
        console.log(<?php echo json_encode($idIma)?>)
        let donnees=<?php echo json_encode($donnees)?>;
        for (let i=0;i<donnees.length;i++){
            document.write('<img src="' + donnees[i][0] + '" alt="img_not_found" />');
            document.write('<button onclick=deleteImage('+ i +',$db,$donnees)>supprimer</button>');
        }
    </script>

    <?php

    
    if(isset($_POST['submit'])){
        echo ($idIma);
        if(is_uploaded_file($_FILES['fichier']['tmp_name'])) {
            $fichier = $_FILES['fichier']['tmp_name'];
            $nom = basename($_FILES['fichier']['name']);
            $nomDestination = "Fichiers/".$nom;
            
            if (file_exists($nomDestination)==false){
                
                $insert=$db->prepare("INSERT INTO imagerie(idPatient,idImage,`chemin`) VALUES (?,?,?)");
                $insert->execute(array(1,$idIma,$nomDestination));
                move_uploaded_file($fichier, $nomDestination);
                header("imagerie.php");
            }
            header("Imagerie.php");
        }
    }
    ?>
    
<?php

    function deleteImage($i,$db,$donnees){

        $delete=$db->prepare("DELETE FROM imagerie WHERE idImage=? AND chemin=?");
        $delete->execute(array($donnees[$i][1],$donnees[$i][0]));
        
    }
?>  
</body>
</html>