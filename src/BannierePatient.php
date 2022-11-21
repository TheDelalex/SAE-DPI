<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="BannierePatient.css">
</head>
<body>
    <?php
        include('BanniereDPI.html'); 
        require('connexion_DB.php');
        require('functions.php');
    
        $patient= $db->prepare("SELECT * FROM patient WHERE ipp = ?");
        $patient->execute(array("1"));
        $infos_patient =$patient->fetch();
        
        echo $infos_patient[0][0];
        ?>
</body>
</html>