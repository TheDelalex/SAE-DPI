<?php
/**
 * Banniere affichant les informations du patient lors du DPI
 *
 * PHP version 8
 *
 * @author Theo Vesque <theo.vesque@uphf.fr>
 * @version 1.0
 */

// Inclusion du fichier HTML contenant la bannière
include('../visu/BanniereDPI.html');

// Inclusion des fonctions nécessaires
require('../fonctions/functions.php');

// Récupération des informations du patient à partir de leur IPP
$patient= $db->prepare("SELECT * FROM patient WHERE ipp = ?");
$patient->execute(array($_SESSION['ipp']));
$infos_patient =$patient->fetch();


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

        <div class="div1">
            <!-- Affichage du nom, prénom et date de naissance du patient -->
            <p> <?php echo $infos_patient[2]. " ". $infos_patient[3]. " DDN ". $infos_patient[4]?></p>
            <!-- Affichage de l'âge du patient -->
            <p>Age : <?php echo $infos_patient[6]. " ans" ?></p>
            <!-- Affichage du poids du patient -->
            <p>Poids : <?php echo $infos_patient[5] ?></p>
            <!-- Affichage de la taille du patient -->
            <p>Taille : <?php echo $infos_patient[7] ?></p>
        </div>
        <div class="div2">
            <!-- Affichage de l'IEP du patient -->
            <p>IEP : <?php echo $infos_patient[8] ?></p>
            <!-- Affichage de l'IPP du patient -->
            <p>IPP : <?php echo $infos_patient[0] ?></p>
            <!-- Affichage de l'hôpital du patient -->
            <p>Hôpital : <?php echo $infos_patient[11] ?></p>
            <!-- Affichage de la date d'admission du patient -->
            <p>Date d'admission : <?php echo $infos_patient[9]. " et date de sortie : ". $infos_patient[10] ?></p>
        </div>
</body>
</html>