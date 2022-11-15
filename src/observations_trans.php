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
    <script src="functions.js"></script>
</head>
<body>

    <form method="POST">
        <input type="text" name="observationeMedic" placeholder="Observations médicales">
        <div class="head">
                <b>Dates</b>
                <b>initiales</b>
                <b>Cibles</b>
                <b>Donnees</b>
                <b>Actions</b>
                <b>Resultat</b>
        </div>
        <div>
                <input type="date" name="date">
                <input type="text" name="initiales">
                <input type="text" name="cibles">
                <input type="text" name="donnees">
                <input type="text" name="action">
                <input type="text" name="resultat">
        </div>
        <div id="idk">

        </div>
        <input type="button" value="Ajouter une action" name="addAction" onclick="addLigneObserv()">
        <input type="submit" name="valider" value="Valider">
    </form>    

</body>

<?php
if(isset($_POST['valider'])){
$ipp=selectPatient($db);
$idscenario=selectMaxIdscenar($db);
insertDPI("observetrans(ipp,idScenario,observationmedic,`date`,initiales,cible,donnees,`action`,resultat)",("?,?,?,?,?,?,?,?,?,?"),
    array($ipp,$idscenario,$_POST['observationeMedic'],$_POST['$date'],$_POST['initiales'],$_POST['cibles'],$_POST['donnees'],$_POST['action'],$_POST['resultat'],$db));
echo("2");
$ok = true;
 $j=0;
    while ($ok) {
        echo("3");
        $date=$_POST["date".$j];
        $initiales=$_POST["initiales".$j];
        $cibles=$_POST["cibles".$j];
        $donnees=$_POST["donnees".$j];
        $action=$_POST["action".$j];
        $resultat=$_POST["resultat".$j];
        echo("4");
        if($date != NULL){
            echo("5");
            insertDPI("observetrans(ipp,idScenario,observationmedic,`date`,initiales,cible,donnees,`action`,resultat)",("?,?,?,?,?,?,?,?,?,?"),
            array($ipp,$idscenario,$_POST['observationeMedic'],$date,$initiales,$cibles,$donnees,$action,$resultat,$db));
               $j=$j+1;
            }
        else {
            $ok = false;
        }
        
    }
//header("Location: observation_medicales.php");
}
?>
</html>