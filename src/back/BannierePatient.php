<?php
/**
 * Banniere affichant les informations du patient lors du DPI
 *
 * PHP version 8
 *
 * @author Theo Vesque <theo.vesque@uphf.fr>
 * @version 1.0
 */
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../visu/BannierePatient.css">
    <title>Document</title>
</head>
<body>
    <?php
        include('../visu/BanniereDPI.html');
        require('../fonctions/connexion_DB.php');
        require('../fonctions/functions.php');
    
        $patient= $db->prepare("SELECT * FROM patient WHERE ipp = ?");
        $patient->execute(array($_SESSION['ipp']));
        $infos_patient =$patient->fetch();
        
        ?>

        <div class="div1">
            <p> <?php echo $infos_patient[2]. " ". $infos_patient[3]. " DDN ". $infos_patient[4]?></p>
            <p>Age : <?php echo $infos_patient[6]. " ans" ?></p>
            <p>Poids : <?php echo $infos_patient[5] ?></p>
            <p>Taille : <?php echo $infos_patient[7] ?></p>
        </div>
        <div class="div2">
            <p>IEP : <?php echo $infos_patient[8] ?></p>
            <p>IPP : <?php echo $infos_patient[0] ?></p>
            <p>Hôpital : <?php echo $infos_patient[11] ?></p>
            <p>Date d'admission : <?php echo $infos_patient[9]. " et date de sortie : ". $infos_patient[10] ?></p>
        </div>
</body>
</html>