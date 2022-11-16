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
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Intervenants</title>
</head>
<body>
    <form method="POST">
        <input type="date" name="date">
        <input type="text" name="professionnel" placeholder="Professionnel">
        <input type="text" name="compteRendu" placeholder="Compte rendu">

        <input type="submit" name="Valider" value="valider">
    </form>
</body>

<?php

$ipp=selectPatient($db);
$idscenario=selectMaxIdscenar();
if(isset($_POST["Valider"])){

insertDPI("intervenant(ipp,idScenario,`date`,professionnel,compterendu)","(?,?,?,?)",array($ipp,$idscenario,$_POST['date'],$_POST['professionnel'],$_POST['compterendu']));
}
?>
</html>