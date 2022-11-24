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
 * @author Alexandre Delloue <alexandre.delloue@uphf.fr>
 */
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Intervenants</title>
    <script src="functions.js"></script>
    <link rel="stylesheet" href="intervenants.css">
</head>
<body>
    <?php include("BanniereDPI.html");?>
    <?php if($_SESSION['visu']=='off'):?>
    <form method="POST">
    <div class="table block">
        <table id="tableau">
            <thead>
                <tr>
                    <th>Dates</th>
                    <th>Profession</th></th>
                    <th>Compte-rendu</th>
                </tr>
            </thead>
            
            <tbody>
                <tr>
                    <td><input type="date" name="date0" placeholder="Date"></td>
                    <td><input type="text" name="profession0" placeholder="Initiales"></td>
                    <td><textarea rows="5" cols="80" type="text" name="compte-rendu0" placeholder="Compte-rendu" oninput="AgrandirTailleTextarea(this);"></textarea></td>
                </tr>
            </tbody>
        </table>
    </div>
    <div class="block_bouton">
        <input class="bouton" type="button" value="Ajouter un intervenant" name="addAction" onclick="addLigneIntervants()">
        <input class="bouton" type="submit" name="valider" value="Valider">
    </div>
    </form>


    <?php 
    if(isset($_POST['valider'])){
    $ipp=selectPatient($db);
    $idscenario=selectMaxIdscenar($db);
    $ok=true;
    $j=0;
    while ($ok) {
        if(isset($_POST["date".$j])){
            $date=$_POST["date".$j];
            $profession=$_POST["profession".$j];
            $compteRendu=$_POST["compte-rendu".$j];
            insertDPI("intervenant(ipp,idScenario,`date`,professionnel,compterendu)","(?,?,?,?,?)", 
                array($ipp,$idscenario,$date,$profession,$compteRendu), $db);
            $j=$j+1;
            echo $j;
            }
        else {
            $ok = false;
        }
            
    }
    header("Location: prescription.php");
}
?>
    <?php else :?>
        <?php 
            $ipp=$_SESSION['ipp'];
            $intervenant= $db->prepare("SELECT * FROM  intervenant WHERE ipp=?");
            $intervenant->execute(array($ipp));
            $inter= $intervenant->fetchAll();
        ?>
        <div class="table block">
        <table id="tableau">
            <thead>
                <tr>
                    <th>Dates</th>
                    <th>Professionnel</th></th>
                    <th>Compte-rendu</th>
                </tr>
            </thead>
            
            <?php
        foreach($inter as $intervenants):
            echo("<tr>");
            echo ("<th>"  . $intervenants["date"]."</th>");
            echo ("<th>" . $intervenants["professionnel"]."</th>");
            echo ("<th>" . $intervenants["compterendu"]."</th>");
            echo("</tr>");
        endforeach;
    ?>
            </tbody>
        </table>
    </div>
    <form method="POST">
    <div class="block_bouton">
        <input class="bouton" type="submit" name="valider" value="Valider">
    </div>
    </form>
</body>

<?php

if(isset($_POST['valider'])){
    header("Location: prescription.php");
}
?>
<?php endif; ?>
</html>