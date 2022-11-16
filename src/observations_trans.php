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
    <link rel="stylesheet" href="observations_trans.css">
</head>
<body>
    <?php include("BanniereDPI.html");?>
    <form method="POST">
    <div class="observation block">
        <textarea rows="5" cols="80" type="text" name="observationeTrans" placeholder="Observations transport" oninput="AgrandirTailleTextarea(this);"></textarea>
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
                    <td><input type="date" name="date" placeholder="Date"></td>
                    <td><input type="text" name="initiales" placeholder="Initiales"></td>
                    <td><input type="text" name="cibles" placeholder="Cibles"></td>
                    <td><input type="text" name="donnees" placeholder="Données"></td>
                    <td><input type="text" name="actions" placeholder="Actions"></td>
                    <td><input type="text" name="resultats" placeholder="Resultats"></td>
                </tr>
            </tbody>
        </table>
    </div>
    <div class="block_bouton">
        <input class="bouton" type="button" value="Ajouter une action" name="addAction" onclick="addLigneObserv()">
        <input class="bouton" type="button" name="valider" value="Valider">
    </div>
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