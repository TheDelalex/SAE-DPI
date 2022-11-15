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
    <title>Observations</title>
</head>
<body>
    <form method="POST">
        <input type="text" name="observationeMedic" placeholder="Observations médicales">
        <input type="date" name="date">
        <div class="idk">
        <input type="text" name="initiales" placeholder="Initiales">
        <input type="text" name="cibles" placeholder="Cibles">
        <input type="text" name="donnees" placeholder="Données">
        <input type="text" name="action" placeholder="Action">
        <input type="text" name="resultat" placeholder="Résultat">
        </div>
        <input type="submit" name="valider" value="Valider">
    </form>    

</body>

<?php
if(isset($_POST['valider'])){
$ipp=selectPatient($db);
$idscenario=selectMaxIdscenar();
insertDPI("observetrans(ipp,idScenario,observationmedic,`date`,initiales,cible,donnees,`action`,resultat)","(?,?,?,?,?,?,?,?,?)",array($ipp,$idscenario,$observationmedic,$date,$initiales,$cible,$donnees,$action,$resultat));
header("Location: observation_medicales.php");
}
?>
</html>