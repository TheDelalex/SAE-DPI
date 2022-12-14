<?php
require('../fonctions/functions.php');
/**
 * Page pour les intervenants
 * 
 * 
 *PHP version 8
 * 
 * @version 1.1
 * @author Theo Vesque
 * @author Anthony Williame <anthony.williame@uphf.fr>
 * @author Alexandre Delloue <alexandre.delloue@uphf.fr>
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
    <script src="../fonctions/functions.js"></script>
    <link rel="stylesheet" href="../visu/intervenants.css">
    <title>Intervenants</title>
</head>
<body>
    
    <!--Démarrage de la page non visu-->
    <?php 
    include("../visu/BanniereDPI.html");
    if ($_SESSION['visu'] == 'off'):
        $sql = $db->prepare("SELECT * FROM intervenant WHERE ipp = ? AND idScenario = ?");
        $sql->execute(array($_SESSION['ipp'], $_SESSION['idScenario']));
        $data = $sql->fetchAll();

        //On regarde si il y a quelque chose dans la table de l'étudiant
        $requete=$db->prepare("SELECT * FROM intervenant_simu WHERE ipp=? AND idScenario= ? AND idUtilisateur = ?");
        $requete->execute(array($_SESSION['ipp'],$_SESSION['idScenario'],$_SESSION['idUtil']));
        $value= $requete->fetchAll();

        //On ajoute dans la table de l'étudiant les valeurs du prof

        /*insertDPI("intervenant_simu(ipp,idScenario,idUtilisateur,`date`,professionnel,compterendu)","(?,?,?,?,?,?)", 
        array($ipp,$idscenario,$_SESSION['idutil'],$data['date'],$data['profession'],$data['compteRendu']), $db);*/
    ?>

    <div class="table_histo">
        <table class="histo">
            <tr>
                <th><b>Historique</b></th>
            </tr>
            <?php foreach ($soins as $soin): ?>
            <tr>
                <td>
                    <?php echo "-->  " . $soin['soin']; ?>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if ($_SESSION['visu'] == 'off' && $_SESSION['role'] == 2): ?>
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
                        <th>Profession</th>
                        </th>
                        <th>Compte-rendu</th>
                    </tr>
                </thead>
    
                <tbody>
                    <?php
                    if($_SESSION['role']==2 ||($_SESSION['role']==1 && $value==null)){
                    $j=0; 
                    foreach ($data as $row) {
                        echo "<tr>";
                        if ($row['date'] != NULL) {
                            echo ("<td><input type='date' name='date" .$j . "' value='" . $row['date'] . "'></td>");
                        } 
                        else {
                            echo ("<td><input type='date' value='date" . $row['date'] . "'></td>");
                               }
                        if ($row['professionnel'] != NULL) {
                            echo ("<td><input type='text' name='profession" .$j . "' value='" . $row['professionnel'] . "'></td>");
                        } 
                        else {
                            echo ("<td><input type='text' value='profession" . $row['professionnel'] . "'></td>");
                        }
                        if ($row['compterendu'] != NULL) {
                            echo ("<td><input type='text' name='compte_rendu" .$j . "' value='" . $row['compterendu'] . "'></td>");
                        } 
                        else {
                            echo ("<td><input type='text' value='compte_rendu" . $row['compte_rendu'] . "'></td>");
                        }
                        $j++;
                    }
                    echo "</tr>";}
                    else if ($_SESSION['role']==1 && $value!=null){
                        $j=0; 
                        foreach ($value as $row) {
                            echo "<tr>";
                            if ($row['date'] != NULL) {
                                echo ("<td><input type='date' name='date" .$j . "' value='" . $row['date'] . "'></td>");
                            } 
                            else {
                                echo ("<td><input type='date' value='date" . $row['date'] . "'></td>");
                                   }
                            if ($row['professionnel'] != NULL) {
                                echo ("<td><input type='text' name='profession" .$j . "' value='" . $row['professionnel'] . "'></td>");
                            } 
                            else {
                                echo ("<td><input type='text' value='profession" . $row['professionnel'] . "'></td>");
                            }
                            if ($row['compterendu'] != NULL) {
                                echo ("<td><input type='text' name='compte_rendu" .$j . "' value='" . $row['compterendu'] . "'></td>");
                            } 
                            else {
                                echo ("<td><input type='text' value='compte_rendu" . $row['compte_rendu'] . "'></td>");
                            }
                            $j++;
                        }
                        echo "</tr>";}
                    ?>
                </tbody>
            </table>
        </div>
        <?php if ($_SESSION['visu'] == 'off' && $_SESSION['role'] == 2): ?>
        <div class="block_bouton">
            <input class="bouton" type="button" value="Ajouter un intervenant" name="addAction"
                onclick="addLigneIntervants()">
        </div>
        <?php endif; ?>
        <div class="block_bouton">
            <input class="bouton" type="submit" name="valider" value="Valider">
        </div>
        
    </form>


    <?php 
    if(isset($_POST['valider'])){
        $ipp=$_SESSION['ipp'];
        $idscenario=$_SESSION['idScenario'];
        $ok=true;
        $j=0;
        if($_SESSION['role']==2){
        while ($ok) {
            if(isset($_POST["date".$j])){
                $date=$_POST["date".$j];
                $profession=$_POST["profession".$j];
                $compteRendu=$_POST["compte_rendu".$j];
                if($data==null){
                    insertDPI("intervenant(ipp,idScenario,`date`,professionnel,compterendu)","(?,?,?,?,?)", 
                    array($ipp,$idscenario,$date,$profession,$compteRendu), $db);
                }
                else{
                    $sql=$db->prepare("UPDATE intervenant SET `date`=?,professionnel=?,compterendu=? WHERE ipp=? AND idScenario=?");
                    $sql->execute(array($date,$profession,$compteRendu,$ipp,$idscenario));
                }
                $j=$j+1;
                echo $j;
            }
            else {
            $ok = false;
            }    
        }
        header("Location: prescription.php");
    }

        if($_SESSION['role']==1){
            while ($ok) {
                if(isset($_POST["date".$j])){
                    $date=$_POST["date".$j];
                    $profession=$_POST["profession".$j];
                    $compteRendu=$_POST["compte_rendu".$j];
                    if($value==null){
                        echo("On est dans le si");
                        insertDPI("intervenant_simu(ipp,idScenario,idUtilisateur,`date`,professionnel,compterendu)","(?,?,?,?,?,?)", 
                        array($ipp,$idscenario,$_SESSION['idUtil'],$date,$profession,$compteRendu), $db);
                    }
                    else{
                        $sql=$db->prepare("UPDATE intervenant_simu SET `date`=?,professionnel=?,compterendu=? WHERE ipp=? AND idScenario=? AND idUtilisateur=?");
                        $sql->execute(array($date,$profession,$compteRendu,$ipp,$idscenario,$_SESSION['idUtil']));
                    }
                    $j=$j+1;
                    echo $j;
                }
                else {
                $ok = false;
                }    
            }
            header("Location: prescription.php");
            
    }
    }
    
    ?>

    <!--Démarrage de la page visu-->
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
