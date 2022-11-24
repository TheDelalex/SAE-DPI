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
    <?php if($_SESSION['visu']=='off'):?>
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
<?php else:?>
<?php 

    $ipp=$_SESSION['ipp'];
    $observation_trans= $db->prepare("SELECT * FROM  observetrans WHERE ipp=?");
    $observation_trans->execute(array($ipp));
    $observ= $observation_trans->fetchAll();


    ?>
    <div class="table block">
    <table id="tableau">
        <thead>
            <tr>
                <th>Dates</th>
                <th>Initiales</th>
                <th>Cibles</th>
                <th>Données</th>
                <th>Actions</th>
                <th>Résultats</th>
            </tr>
        </thead>
        
        <?php
    foreach($observ as $observ_t):
        echo("<tr>");
        echo ("<th>" ."<p>". $observ_t["date"]."</p>"."</th>");
        echo ("<th>" ."<p>". $observ_t["initiales"]."</p>"."</th>");
        echo ("<th>" ."<p>". $observ_t["cible"]."</p>"."</th>");
        echo ("<th>" ."<p>". $observ_t["donnees"]."</p>"."</th>");
        echo ("<th>" ."<p>". $observ_t["action"]."</p>"."</th>");
        echo ("<th>" ."<p>". $observ_t["resultat"]."</p>"."</th>");
        echo("</tr>");
    endforeach;
?>
    <form method="POST">
    <div class="block_bouton">
    <input class="bouton" type="submit" name="valider" value="Page suivante">
</div>
</form> 
</body>
<?php 
if (isset($_POST['valider'])){
header("Location: observation_medicales.php");
}
?>

<?php endif; ?>
</html>