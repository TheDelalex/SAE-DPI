<?php
require('../fonctions/functions.php');
/**
 * Page pour les intervenants
 * 
 * 
 *PHP version 8
 * 
 * @version 1.0
 * @author Theo Vesque
 * @author Anthony Williame <anthony.williame@uphf.fr>
 * @author Thomas Sandra <Thomas.Sandra@uphf.fr>
 */
$selectHistorique = $db->prepare("SELECT * FROM historiquesoins WHERE ipp = ? AND idScenario = ?");
    $selectHistorique->execute(array($_SESSION['ipp'], $_SESSION['idScenario']));
    $soins = $selectHistorique->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../visu/observations_trans.css">
    <link rel="stylesheet" href="../visu/Patient_Images.css">
    <title>Observations</title>
    <script src="../fonctions/functions.js"></script>
    <link rel="stylesheet" href="../visu/observations_trans.css">
</head>
<body>
    <?php include("../visu/BanniereDPI.html");?>
    <?php if($_SESSION['visu']=='off'):?>
    <?php 
        $sql=$db->prepare("SELECT * FROM observetrans WHERE ipp=? AND idScenario=?");
        $sql->execute(array($_SESSION['ipp'],$_SESSION['idScenario']));
        $data=$sql->fetchAll();
    ?>
    <form method="POST">
    <div class="observation block">
        <textarea rows='5' clos='80' type='text' name='observationmedic'><?php echo $data[0]['observationmedic'] == null ? "" : $data[0]['observationmedic']; ?></textarea>
    </div>
    
    <?php 


    $ipp=$_SESSION['ipp'];
    $observation_trans= $db->prepare("SELECT * FROM  observetrans WHERE ipp=?");
    $observation_trans->execute(array($ipp));
    $observ= $observation_trans->fetchAll();
    ?>
    <div class="table_histo">
        <table class="histo">
            <tr>
                <th><b>Historique</b></th>
            </tr>
            <?php foreach($soins as $soin): ?>
                <tr>
                    <td><?php echo "-->  " . $soin['soin']; ?></td>
                </tr>
            <?php endforeach; ?>
        <?php if($_SESSION['visu'] == 'off' && $_SESSION['role'] == 2): ?>
            <form method="POST">
                <tr>
                    <td><input class="bouton" type="submit" name="addHisto" value="Ajouter un historique" /></td>
                </tr>
            </form>
        <?php endif; ?>
        </table>
</div>
    <form method="POST">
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

                <?php 
                    foreach($observ as $observ_t):
                        echo("<tr>");
                        if($observ_t['date']!=NULL){
                            echo("<td><input type='date' name='date".$observ_t['date']."' value='".$observ_t['date']."'></td>");
                        }else{
                            echo("<td><input type='date' name='date".$observ_t['date']."'></td>");
                        }
                        if($observ_t['initiales']!=NULL){
                            echo("<td><input type='text' name='initiales".$observ_t['initiales']."' value='".$observ_t['initiales']."'></td>");
                        }else{
                            echo("<td><input type='text' name='initiales".$observ_t['initiales']."'></td>");
                        }
                        if($observ_t['cible']!=NULL){
                            echo("<td><input type='text' name='cibles".$observ_t['cible']."' value='".$observ_t['cible']."'></td>");
                        }else{
                            echo("<td><input type='text' name='cibles".$observ_t['cible']."'></td>");
                        }
                        if($observ_t['donnees']!=NULL){
                            echo("<td><input type='text' name='donnees".$observ_t['donnees']."' value='".$observ_t['donnees']."'></td>");
                        }else{
                            echo("<td><input type='text' name='donnees".$observ_t['donnees']."'></td>");
                        }
                        if($observ_t['action']!=NULL){
                            echo("<td><input type='text' name='actions".$observ_t['action']."' value='".$observ_t['action']."'></td>");
                        }else{
                            echo("<td><input type='text' name='actions".$observ_t['action']."'></td>");
                        }
                        if($observ_t['resultat']!=NULL){
                            echo("<td><input type='text' name='resultats".$observ_t['resultat']."' value='".$observ_t['resultat']."'></td>");
                        }else{
                            echo("<td><input type='text' name='resultats".$observ_t['resultat']."'></td>");
                        }
                        echo("</tr>");
                    endforeach;
                ?>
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
    $ipp=$_SESSION['ipp'];
    $idscenario=$_SESSION['idScenario'];
    $ok = true;
    $j=0;
        while ($ok) {
            echo("ok");
            echo("j=".$j);
            if(isset($_POST['date'.$j])){
                $date=$_POST["date".$j];
                $initiales=$_POST["initiales".$j];
                echo("Initiales : ".$initiales);
                $cibles=$_POST["cibles".$j];
                echo("Cibles : ".$cibles);
                $donnees=$_POST["donnees".$j];
                echo("Donnees : ".$donnees);
                $action=$_POST["actions".$j];
                echo("Action : ".$action);
                $resultat=$_POST["resultats".$j];
                echo("Resultat : ".$resultat);
                if($data==null){
                    echo("ok2");
                insertDPI("observetrans(ipp,idScenario,observationmedic,`date`,initiales,cible,donnees,`action`,resultat)","(?,?,?,?,?,?,?,?,?)",
                array($ipp,$idscenario,$_POST['observationmedic'],$date,$initiales,$cibles,$donnees,$action,$resultat),$db);
                }else{
                    $sql=$db->prepare("UPDATE observetrans SET observationmedic=?,`date`=?,initiales=?,cible=?,donnees=?,`action`=?,resultat=? WHERE ipp=? AND idScenario=?");
                    $sql->execute(array($_POST['observationmedic'],$date,$initiales,$cibles,$donnees,$action,$resultat,$ipp,$idscenario));
                }
                $j=$j+1;
                }
            else {
                $ok = false;
            }
        
    }
header("Location: intervenants.php");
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
header("Location: intervenants.php");
}
?>

<?php endif; ?>
</html>
