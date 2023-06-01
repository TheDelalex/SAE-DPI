<?php

/**
 * Permet aux utilisateurs de se connecter à leur compte
 * 
 * PHP version 8
 * 
 * @version 1.1
 * @author Thomas Sandra <thomas.sandra@uphf.fr>
 * @author Alexandre Delloue <alexandre.delloue@uphf.fr>
 */

// Inclure les fonctions
require_once("../Model/connexion_DB.php");
require_once("../Model/fonction.php");
require_once("../Model/observations_trans.php");
require_once("../Controler/observations_trans.php");

ob_start();

?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../View/CSS/observations_trans.css">
    <link rel="stylesheet" href="../View/CSS/historique.css">
    <title>Observations</title>
    <script src="../Controler/functions.js"></script>
</head>
<body>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <?php include("../View/BanniereDPI.html");?>
    <h1>Observation transmission</h1>
    <?php 
        //On récupère les données de la table observtrans rempli par le professeur
        $soins = selectFetchAll("historiquesoins", "*", "ipp = ? AND idScenario = ?", array($_SESSION['ipp'], $_SESSION['idScenario']), $db);

        //On récupère les données de la table observtrans rempli par le professeur
        $data = selectFetchAll("observetrans", "*", "ipp=? AND idScenario=?", array($_SESSION['ipp'],$_SESSION['idScenario']), $db);

        //On regarde les données dans la table de l'étudiant : 
        $value = selectFetchAll("observtrans_simu", "*", "ipp=? AND idScenario= ? AND idUtilisateur = ?", array($_SESSION['ipp'],$_SESSION['idScenario'],$_SESSION['idUtil']), $db);




    $_POST['newg'] = 0;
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
        <?php if($_SESSION['role'] == 2): ?>
            <form method="POST">
                <tr>
                    <td><input class="bouton" type="submit" name="addHisto" value="Ajouter un historique" /></td>
                </tr>
            </form>
        <?php endif; ?>
        </table>
    </div>


    <form method="POST">
    <div class="observation block">
        <textarea placeholder="Observation médicale" rows='5' clos='80' type='text' name='observationmedic'><?php echo $data[0]['observationmedic'] == null ? "" : $data[0]['observationmedic']; ?></textarea>
    </div>
    
    <div style="overflow-x: auto;" class="scrollbar">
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
                    //On regarde si la personne est un étudiant ou un professeur, si la personne est un étudiant mais n'a rien dans sa table
                    //On affiche les données du professeur
                    if($_SESSION['role']==2 || ($_SESSION['role']==1 && $value==null)){
                        $g=0;
                        //Pour chaque donnée dans la table observtrans, on affiche les données dans le tableau
                        foreach ($data as $observ_t):
                            echo("<tr>");
                            if($observ_t['date']!=NULL){
                                echo("<td><input type='date' name='date".$g."' value='".$observ_t['date']."'></td>");
                            }else{
                                echo("<td><input type='date' name= 'date".$g."' value='date".$observ_t['date']."'></td>");
                            }
                            if($observ_t['initiales']!=NULL){
                                echo("<td><input type='text' name='initiales".$g."' value='".$observ_t['initiales']."'></td>");
                            }else{
                                echo("<td><input type='text' name='initiales".$g."'></td>");
                            }
                            if($observ_t['cible']!=NULL){
                                echo("<td><input type='text' name='cibles".$g."' value='".$observ_t['cible']."'></td>");
                            }else{
                                echo("<td><input type='text' name='cibles".$g."'></td>");
                            }
                            if($observ_t['donnees']!=NULL){
                                echo("<td><input type='text' name='donnees".$g."' value='".$observ_t['donnees']."'></td>");
                            }else{
                                echo("<td><input type='text' name='donnees".$g."'></td>");
                            }
                            if($observ_t['action']!=NULL){
                                echo("<td><input type='text' name='actions".$g."' value='".$observ_t['action']."'></td>");
                            }else{
                                echo("<td><input type='text' name='actions".$g."'></td>");
                            }
                            if($observ_t['resultat']!=NULL){
                                echo("<td><input type='text' name='resultats".$g."' value='".$observ_t['resultat']."'></td>");
                            }else{
                                echo("<td><input type='text' name='resultats".$g."'></td>");
                            }
                            echo("</tr>");
                            $g++;
                        endforeach;
                    }
                    else if($_SESSION['role']==1 && $value!=null){
                        //On affiche les données de l'étudiant dans le tableau
                        $j=0;
                        foreach($value as $observ_t):
                            echo("<tr>");
                            if($observ_t['date']!=NULL){
                                echo("<td><input type='date' name='date".$j."' value='".$observ_t['date']."'></td>");
                            }else{
                                echo("<td><input type='date' name='date".$j."' value='date".$observ_t['date']."'></td>");
                            }
                            if($observ_t['initiales']!=NULL){
                                echo("<td><input type='text' name='initiales".$j."' value='".$observ_t['initiales']."'></td>");
                            }else{
                                echo("<td><input type='text' name='initiales".$j."'></td>");
                            }
                            if($observ_t['cibles']!=NULL){
                                echo("<td><input type='text' name='cibles".$j."' value='".$observ_t['cibles']."'></td>");
                            }else{
                                echo("<td><input type='text' name='cibles".$j."'></td>");
                            }
                            if($observ_t['donnees']!=NULL){
                                echo("<td><input type='text' name='donnees".$j."' value='".$observ_t['donnees']."'></td>");
                            }else{
                                echo("<td><input type='text' name='donnees".$j."'></td>");
                            }
                            if($observ_t['action']!=NULL){
                                echo("<td><input type='text' name='actions".$j."' value='".$observ_t['action']."'></td>");
                            }else{
                                echo("<td><input type='text' name='actions".$j."'></td>");
                            }
                            if($observ_t['resultat']!=NULL){
                                echo("<td><input type='text' name='resultats".$j."' value='".$observ_t['resultat']."'></td>");
                            }else{
                                echo("<td><input type='text' name='resultats".$j."'></td>");
                            }
                            echo("</tr>");
                            $j++;
                        endforeach;
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php 

    $selectIdCreateur = selectFetchAll("patientsimu", "*", "ipp = ? AND idUtilisateur = ?", array($_SESSION['ipp'], $_SESSION['idUtil']), $db);
    
    if ($_SESSION['role'] == 2 || $_SESSION['role'] == 1 && $selectIdCreateur[0]['idUtilisateur']): ?>
        <div class="block_bouton">
            <input class="bouton" type="button" value="Ajouter une action" name="addAction" onclick="test()">
        </div>
    <?php endif;?>
    <div class="page_suivante">
            <input class="bouton" type="submit" name="valider" value="Page suivante">
        </div>
    </form>    

<script>
    let g = <?php echo json_encode($g)?>; //On encode 
    function test(){
        addLigneObserv(g);
        g++; //On incrémente pour les prochains appel de la fonction
    }
</script>

<?php
if(isset($_POST['valider'])){
    //On associe les valeurs ipp et idScenario à des variables
    $ipp=$_SESSION['ipp'];
    $idscenario=$_SESSION['idScenario'];

    $ok = true;
    $i=0;
    if($_SESSION['role']==2){

        //Si le prof est connecté, on supprime les données de la table observetrans
        deleteObservetrans($ipp, $idscenario, $db);

        while ($ok) {
            if(isset($_POST['date'.$i])){
                echo("session prof + si date");
                $date=$_POST["date".$i];
                $initiales=$_POST["initiales".$i];
                $cibles=$_POST["cibles".$i];
                $donnees=$_POST["donnees".$i];
                $action=$_POST["actions".$i];
                $resultat=$_POST["resultats".$i];
                //On insère les données dans la table observetrans
                echo("observation medicale : ". $_POST['observationmedic']);
                insertDPI("observetrans(ipp,idScenario,observationmedic,`date`,initiales,cible,donnees,`action`,resultat)","(?,?,?,?,?,?,?,?,?)",
                array($ipp,$idscenario,$_POST['observationmedic'],$date,$initiales,$cibles,$donnees,$action,$resultat),$db); 
                $i=$i+1;
                }
            else {
                $ok = false;
            }
        
    }
header("Location: intervenants.php");
    }
    if($_SESSION['role']==1){
        //Si l'élève est connecté, on supprime les données de la table observetrans_simu
        $j=0;
        $requete = $db->prepare("DELETE FROM observtrans_simu WHERE ipp=? AND idScenario=?");
        $requete->execute(array($ipp, $idscenario));
        while ($ok) {
            if(isset($_POST['date'.$j])){
                echo("boucle if eleve");
                $date=$_POST["date".$j];
                $initiales=$_POST["initiales".$j];
                $cibles=$_POST["cibles".$j];
                $donnees=$_POST["donnees".$j];
                $action=$_POST["actions".$j];
                $resultat=$_POST["resultats".$j];
                //On insère les données dans la table observetrans_simu
                insertDPI("observtrans_simu(ipp,idScenario,idUtilisateur,observationmedic,`date`,initiales,cibles,donnees,`action`,resultat)","(?,?,?,?,?,?,?,?,?,?)",
                array($ipp,$idscenario,$_SESSION['idUtil'],$_POST['observationmedic'],$date,$initiales,$cibles,$donnees,$action,$resultat),$db);
                $j=$j+1;
                }
            else {
                $ok = false;
            }
        
    }
header("Location: intervenants.php");
    }
}
?>
</html>
