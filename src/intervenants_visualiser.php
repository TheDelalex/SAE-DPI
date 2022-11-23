<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Intervenants</title>
</head>
<body>
    <?php
        include('BanniereDPI.html'); 
        require('connexion_DB.php');
        require('functions.php');


        $intervenant= $db->prepare("SELECT * FROM  intervenant");
        $intervenant->execute();
        $inter= $intervenant->fetchAll();

        $lignes = 0;
        $colonnes = 0;
        foreach($inter as $intervenants):
            echo "<br>" . "ipp patient : ". $intervenants["ipp"];
            echo " date : ". $intervenants["date"]. "<br>";
            echo " professionnel : ". $intervenants["professionnel"];
            echo " compte rendu : ". $intervenants["compterendu"];   
        endforeach;
    ?>
</body>
</html>