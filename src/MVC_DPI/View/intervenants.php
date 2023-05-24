<?php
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

//error_reporting(E_ALL);
//ini_set("display_errors", 1);   

// Inclure les fonctions
require_once("../Model/connexion_DB.php");
require_once("../Model/fonction.php");
require_once("../Model/intervenants.php");
require_once("../Controler/intervenants.php");

ob_start();

?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="../Controler/functions.js"></script>
    <link rel="stylesheet" href="../View/CSS/intervenants.css">
    <link rel="stylesheet" href="../view/CSS/historique.css">
    <title>Intervenants</title>
</head>
<body>
    
    <!--Démarrage de la page non visu-->
    <?php 
    include("../View/BanniereDPI.html");
        
        //select historique 
        $soins = selectFetchAll("historiquesoins", "*", "ipp = ? AND idScenario = ?", array($_SESSION['ipp'], $_SESSION['idScenario']), $db);

        //On récupère les données rentré dans la table intervenant.
        $data = selectFetchAll("intervenant", "*", "ipp = ? AND idScenario = ?", array($_SESSION['ipp'], $_SESSION['idScenario']), $db);

        //On regarde si il y a quelque chose dans la table de l'étudiants
        $value = selectFetchAll("intervenant_simu", "*", "ipp=? AND idScenario= ? AND idUtilisateur = ?", array($_SESSION['ipp'],$_SESSION['idScenario'],$_SESSION['idUtil']), $db);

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
            <?php if ($_SESSION['role'] == 2): ?>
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
                    if($_SESSION['role']==2 || ($_SESSION['role']==1 && $value==null)){
                        //On regarde si la personne connecté est un prof ou un étudiant
                        //Si la personne est un prof on affiche les données de la table intervenant
                        //Si la personne est un étudiant on affiche les données de la table intervenant si la table intervenant_simu est vide
                    $g=0; 
                    foreach ($data as $row) {
                        echo "<tr>";
                        if ($row['date'] != NULL) {
                            echo ("<td><input type='date' name='date" .$g . "' value='" . $row['date'] . "'></td>");
                        } 
                        else {
                            echo ("<td><input type='date' value='date" . $row['date'] . "'></td>");
                               }
                        if ($row['professionnel'] != NULL) {
                            echo ("<td><input type='text' name='profession" .$g . "' value='" . $row['professionnel'] . "'></td>");
                        } 
                        else {
                            echo ("<td><input type='text' name='profession" . $g . "'></td>");
                        }
                        if ($row['compterendu'] != NULL) {
                            echo ("<td><input type='text' name='compte-rendu" .$g . "' value='" . $row['compterendu'] . "'></td>");
                        } 
                        else {
                            echo ("<td><input type='text' name='compte-rendu" . $g . "'></td>");
                        }
                        $g++;
                    }
                    echo "</tr>";}
                    else if ($_SESSION['role']==1 && $value!=null){
                        //On affiche les données de la table intervenant_simu
                        $j=0; 
                        foreach ($value as $row) {
                            echo "<tr>";
                            if ($row['date'] != NULL) {
                                echo ("<td><input type='date' name='date" .$j . "' value='" . $row['date'] . "'></td>");
                            } 
                            else {
                                echo ("<td><input type='date' name='date" . $j . "'></td>");
                                   }
                            if ($row['professionnel'] != NULL) {
                                echo ("<td><input type='text' name='profession" .$j . "' value='" . $row['professionnel'] . "'></td>");
                            } 
                            else {
                                echo ("<td><input type='text' name='profession" . $j . "'></td>");
                            }
                            if ($row['compterendu'] != NULL) {
                                echo ("<td><input type='text' name='compte-rendu" .$j . "' value='" . $row['compterendu'] . "'></td>");
                            } 
                            else {
                                echo ("<td><input type='text' name='compte-rendu" . $j . "'></td>");
                            }
                            $j++;
                        }
                        echo "</tr>";}
                    ?>
                </tbody>
            </table>
        </div>
        <?php
        
        $selectIdCreateur = selectFetchAll("patientsimu", "*", "ipp = ? AND idUtilisateur = ?", array($_SESSION['ipp'], $_SESSION['idUtil']), $db);
        
        if ($_SESSION['role'] == 2 || $_SESSION['role'] == 1 && $selectIdCreateur[0]['idUtilisateur']): ?>
        <div class="block_bouton">
            <input class="bouton" type="button" value="Ajouter un intervenant" name="addAction"
                onclick="test()">
        </div>
        <?php endif; ?>
        <div class="block_bouton">
            <input class="bouton" type="submit" name="valider" value="Page suivante">
        </div>
        
    </form>

    <script>
    let g = <?php echo json_encode($g)?>; //On encode 
    function test(){
        addLigneIntervants(g);
        g++; //On incrémente pour les prochains appel de la fonction
    }
    </script>

    <?php 
    if(isset($_POST['valider'])){
        $ipp=$_SESSION['ipp'];
        $idscenario=$_SESSION['idScenario'];
        $ok=true;
        $j=0;
        if($_SESSION['role']==2){
            //On supprime les données de la table intervenant
            $requete = $db->prepare("DELETE FROM intervenant WHERE ipp=? AND idScenario=?");
            $requete->execute(array($ipp, $idscenario));
        while ($ok) {
            if(isset($_POST["date".$j])){
                $date=$_POST["date".$j];
                $profession=$_POST["profession".$j];
                $compteRendu=$_POST["compte-rendu".$j];
                //On insère les données dans la table intervenant
                insertDPI("intervenant(ipp,idScenario,`date`,professionnel,compterendu)","(?,?,?,?,?)", 
                array($ipp,$idscenario,$date,$profession,$compteRendu), $db);
                $j=$j+1;
            } 
            else {
                $ok = false;
            }  
        }
        header("Location: prescription.php");
    }

        if($_SESSION['role']==1){
            //On supprime les données de la table intervenant_simu
            deleteIntervenants_simu($ipp, $idscenario, $db);
            $j=0;
            while ($ok) {
                if(isset($_POST["date".$j])){
                    //On insère les données dans la table intervenant_simu
                    insertDPI("intervenant_simu(ipp,idScenario,idUtilisateur,`date`,professionnel,compterendu)","(?,?,?,?,?,?)", 
                    array($ipp,$idscenario,$_SESSION['idUtil'],$date,$profession,$compteRendu), $db);
                    $j=$j+1;
                } else {
                    $ok = false;
                }
            }
            header("Location: prescription.php");
            
    }
    }
    
    ?>
    <?php if($_SESSION['correction']=='on') :?>

        
        <!-- On affiche ce que l'étudiant a rentrer comme information afin que le prof puisse le corriger -->
        <!-- On récupère les donn"es de l'étudiant précisement afin que le prof puisse les voirs -->

        <?php
        $reponse = selectFetchAll("intervenant_simu", "*", "idUtilisateur=?", array($_SESSION['user_id']), $db);

        ?>
        <?php if($_SESSION['role']==2 && $_SESSION['visu']=="off"): ?>
            <?php 
            //Boucle afin d'afficher ce que l'étudiant a rentrer dans sa base de donnée 
            $j=0;
            echo "<tr>";
            foreach($reponse as $row){
                echo("<td>".$row['date']."</td>");
                echo("<td>".$row['professionnel']."</td>");
                echo("<td>".$row['compterendu']."</td>");
                $j++;
            }
            echo "</tr>";
            ?>
            
            <!-- Input permettant au prof de donner une correction -->

            <form method POST>
                <div class="block_bouton">
                    <input type="text" name="correction">
                </div>
            </form>
            

        <?php else: ?>

        <?php endif; ?>
    

<?php endif; ?>


</html>

