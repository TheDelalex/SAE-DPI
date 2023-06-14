<?php

//error_reporting(E_ALL);
//ini_set("display_errors", 1);   

ob_start();

?>



<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prescription</title>
</head>
    <link rel="stylesheet" href="../View/prescription.css">
<body>
    <?php 
        include("../View/BanniereDPI.html");


        //Ajout dans la table prescription de l'étudiant
        if($_SESSION['role'] == 1) {
	      foreach($prescription as $p) {

          //select dans la table prescription de l'étudiant
          $res = selectWhere("*", "prescription_simu", "ipp = ? AND idScenario = ? AND idUtilisateur = ?", array($_SESSION['ipp'], $_SESSION['idScenario'], $_SESSION['idUtil']), false, $db);

          if($res == null) {
            foreach($prescription as $p) {
              insertInto("prescription_simu(idScenario, idUtilisateur, ipp, medicament)", "(?,?,?,?)", array($p['idScenario'], $_SESSION['idUtil'], $p['ipp'], $p['medicament']), $db);
            }
          }
        }

        //Ajout dans la table valeur_medicament de l'étudiant
        foreach($valeurMedicament as $v) {

          //select dans la table valeur_medicament de l'étudiant
          $res2 = selectWhere("*", "valeur_medicament_simu", "idScenario = ? AND idUtilisateur = ? AND ipp = ?", array($_SESSION['idScenario'], $_SESSION['idUtil'], $ipp), false, $db);

          if($res2 == null) {
            foreach($valeurMedicament as $v) {
              insertInto("valeur_medicament_simu(idScenario, idUtilisateur, ipp, valeur1)", "(?,?,?,?)", array($v['idScenario'], $_SESSION['idUtil'], $v['ipp'], $v['valeur1']), $db);
            }
          }
        }

        //Ajout dans la table jours_prescription de l'étudiant
        foreach($joursPrescription as $j) {

          //select dans la table jours_prescription de l'étudiant
          $res3 = selectWhere("*", "jours_prescriptions_simu", "idScenario = ? AND idUtilisateur = ? AND ipp = ?", array($_SESSION['idScenario'], $_SESSION['idUtil'], $ipp), false, $db);

          if($res3 == null) {
            foreach($joursPrescription as $j) {
              insertInto("jours_prescriptions_simu(idScenario, idUtilisateur, date, ipp, heure1, heure2, heure3)", "(?,?,?,?,?,?,?)", array($j['idScenario'], $_SESSION['idUtil'], $j['date'], $j['ipp'], $j['heure1'], $j['heure2'], $j['heure3']), $db);
            }
          }
        }



        //récupère les valeurs dans les 3 tables de l'étudiant 
        $prescription2 = selectWhere("*", "prescription_simu", "ipp = ? AND idScenario = ? AND idUtilisateur = ?", array($_SESSION['ipp'], $_SESSION['idScenario'], $_SESSION['idUtil']), true, $db);

        $valeurMedicament2 = selectWhere("*", "valeur_medicament_simu", "ipp = ? AND idScenario = ? AND idUtilisateur = ?", array($_SESSION['ipp'], $_SESSION['idScenario'], $_SESSION['idUtil']), true, $db);

        $joursPrescription2 = selectWhere("*", "jours_prescriptions_simu", "ipp = ? AND idScenario = ? AND idUtilisateur = ?", array($_SESSION['ipp'], $_SESSION['idScenario'], $_SESSION['idUtil']), true, $db);

        }



        //récupère les lignes de la table prescription (nombre de lignes du tableau) 
        $prescription = select("*", "prescription", true, $db);
        $prescription1 = select("*", "prescription_simu", true, $db);

        //récupère les lignes de la table jours_prescriptions (colonnes du tableau)
        $heures = select("*", "jours_prescriptions", true, $db);
        //récupère chaques valeurs rentrées par l'utilisateur dans le tableau
        $valeurs = select("*", "valeur_medicament", true, $db);

        $ipp =  $_SESSION['ipp'];
        //permet de récupérer le nombre de jours
        $nb_jours = 0;
        foreach($heures as $heure):
            $nb_jours += 1;
        endforeach;         

    ?>

    <h1>Prescriptions</h1>
    <!-- Premier formulaire qui permet de donner le nombre de jours, la date du premier jour et les 3 horaires -->
    <?php if($_SESSION['role'] == 2 || $_SESSION['etu'] == "oui"): ?>
      <div class="entre_info">
          <h2>Ajout de champs d'information dans le tableau</h2>
          <form method="POST">
              <label for="jours">Combien de jours voulez vous dans le tableau ? </label>
              <p><input type="text" name="jours" placeholder="nombre jours"></p>

              <label for="date">Entrez la date du premier jour :</label>
              <p><input type="date" name="date"></p>

              <label for="heures">Entrez les horaires :</label>
              <p><input type="text" name="heure1" placeholder="horaire 1"></p>
              <p><input type="text" name="heure2" placeholder="horaire 2"></p>
              <p><input type="text" name="heure3" placeholder="horaire 3"></p>

              <input class="bouton" type="submit" name="valider" value="Valider" >
          </form>
      </div>
    <?php endif; ?>

    <?php
        if(isset($_POST['valider'])){
            $jours = $_POST['jours'];
            $joursInt = intval($jours);
            $date = $_POST['date']; 
            
    
            $h1 = $_POST['heure1'];
            $h2 = $_POST['heure2'];
            $h3 = $_POST['heure3'];

            // insert dans la table les données du premier formulaire
            insertInto("jours_prescriptions(`date`, idScenario, ipp, heure1, heure2, heure3)", "(?,?,?,?,?,?)", (array($date, $_SESSION['idScenario'], $ipp, $h1, $h2, $h3)), $db);
            $i+=1;

            page("prescription.php");    
        }


        $i = 1;
        while($i < $joursInt){
            //permet d'incrémenter la date saisie par l'utilisateur et de l'insert dans la base de données
            $date = strtotime("1 day", strtotime($date));
            $newDate = date("Y-m-d", $date);
            $date = $newDate;
            insertInto("jours_prescriptions(`date`, idScenario, ipp, heure1, heure2, heure3)", "(?,?,?,?,?,?)", (array($date, $_SESSION['idScenario'], $ipp, $h1, $h2, $h3)), $db);
            $i+=1;
        }
  
    ?>

    
    <div style="overflow-x: auto;" class="scrollbar">
    <table width="100%" class="table info">
      <!-- Head tu tableau qui se génère par rapport au nombre de jours et aux horaires saisies dans le premier formulaire -->
    <thead>
      <tr>
        <td></td>
        <?php  
        $j=0;
        foreach($heures as $he): ?>
            <!-- Colonne de 3 de largeur qui permet de donner la date -->
            <td colspan="3"><?php echo $heures[$j][2]; ?></td>
        <?php
        $j+=1;
        endforeach; ?>
      </tr>
    </thead>
    <thead>
      <tr>
        <th>Médicaments</th>

    <?php    

  //pour chaque jours ajoute le nombre de colonnes nécessaires dans le tableau
    foreach ($heures as $h):
     ?>
    		<th><b><?php echo $h['heure1'];?></b></th>
    		<th><b><?php echo $h['heure2'];?></b></th>
    		<th><b><?php echo $h['heure3'];?></b></th>
<?php  endforeach; ?>      
      </tr>
    </thead>

    
      <!-- Body du tableau-->
    <tbody>
      <?php 
      //ajoute le nombre de lignes par rapport aux données de la table prescription
      foreach ($prescriptions as $p): ?> 
        <tr> 
          <form method="POST">
            <?php if($_SESSION['role'] == 2) { ?>
              <td><input type="text" name="medicament[]" placeholder="Médicament ..."></td>  
            <?php } else {
              echo '<td>'.  $p['medicament']. '</td>'; } ?>
          <?php
            
            //ajoute le nombre de colonnes dans les lignes par rapport aux données dans la table jours_prescriptions
            foreach ($heures as $h):

             ?>
                <!-- Génère 3 input pour chaques jours (horaire 1 / horaire 2 / horairz 3 ) -->
                <td>
                  <input type="text" name="test[]" placeholder="...">
                </td>
                <td>
                  <input type="text" name="test[]" placeholder="...">
                </td>
                <td>
                  <input type="text" name="test[]" placeholder="...">
                </td>
            <?php 
            
          endforeach; ?>      
            </tr>
        <?php endforeach; 
        
        
        foreach($heures as $h)

        ?>
        <div class="valider_info_tab">
            <!-- Permet d'insert les données saisies dans chaques input dans la table valeur_medicament -->
            <?php 
              if($_SESSION['role'] == 2) { ?>
                <input class="bouton" type="submit" name="add" value="Valider les informations du tableau">
            <?php } ?>
            <!-- Permet d'update les données -->
            <input class="bouton" type="submit" name="update" value="Mettre à jour les informations du tableau">
        </div>
        </form>

          

        <?php 
          $k=0;
          //permet d'ajouter une ligne avec des données null au tableau
          if(isset($_POST['add'])){
            foreach($_POST['test'] as $t) {
              updateWhere("valeur_medicament", "valeur1 = ?", "idScenario = ? AND ipp = ? AND id = ?", array($t, $_SESSION['idScenario'], $_SESSION['ipp'], $valeurMedicament[$k][0]), $db);

            $k+=1;              
            page("prescription.php");    
          }

          

          //permet d'insert des données pour la colonne médicament (valeurs null de base donc requête update)
          $p = 0;
          foreach($_POST['medicament'] as $m) {
            echo $prescriptions[$p][0];
            updateWhere("prescription", "medicament = ?", "idMedicament = ? AND ipp = ?", array($m, $prescriptions[$p][0], $_SESSION['ipp']), $db);
            $p+=1;
          }
          page("prescription.php");    
        } 

        
        ?>

      <?php
      $date2 = $_POST['date'];
      

      $jours-=1;
      $date2 = strtotime($jours. " days", strtotime($date2));
      $newDate = date("Y-m-d", $date2);
      $date2 = $newDate;

      ?>
      </tbody>
    </table>
    </div>
    <div class="gestion_tab">
        <form method="POST">
          <?php if($_SESSION['role'] == 2) { ?>
            <input class="bouton" type="submit" name="ajout" value="Ajouter prescriptions">
          <?php ?>
            <!-- Bouton qui permet à l'utilisateur de réinitialiser la page et les données saisies -->
            <input class="bouton" type="submit" name="supprimer" value="Réinitialiser la page" onclick="confirmerReinitialisation()">
            <?php  } ?>
          </form>
    </div>

    <?php

    
    //permet d'ajouter une ligne au tableau
      if(isset($_POST['ajout'])){
          //insert une ligne vide dans la table prescription
          insertInto("prescription(idScenario, ipp, medicament)","(?,?,?)",array($_SESSION['idScenario'], $_SESSION['ipp'], null),$db);
          foreach ($heures as $h) {
            insertInto("valeur_medicament(idScenario, ipp, valeur1)","(?,?,?)",array($_SESSION['idScenario'], $_SESSION['ipp'], null),$db);
            insertInto("valeur_medicament(idScenario, ipp, valeur1)","(?,?,?)",array($_SESSION['idScenario'], $_SESSION['ipp'], null),$db);
            insertInto("valeur_medicament(idScenario, ipp, valeur1)","(?,?,?)",array($_SESSION['idScenario'], $_SESSION['ipp'], null),$db);
          }
          page("prescription.php");    
        }

      if(isset($_POST['supprimer'])){

        //supprime la table valeur_medicament
        deleteAll("valeur_medicament", $db);
        //supprime la table prescription
        deleteAll("prescription", $db);
        //supprime la table jours_prescriptions
        deleteAll("jours_prescriptions", $db);

        page("prescription.php");   
 
      }
      
    ?>

      <form class="gestion_tab" method="POST">
        <input class="bouton" type="submit" name="afficher" value="Afficher le tableau">
      </form> 

      <?php
        if(isset($_POST['afficher'])){
          page("tab_prescription.php");
        }
      ?>

        <?php 
            $v=0;
            $v1=0;
            //permet de mettre à jour les données dans la table valeur_medicament
            if(isset($_POST['update'])) {
              if($_SESSION['role'] == 2) {
                echo "1";
              foreach($_POST['test'] as $t) {
                updateWhere("valeur_medicament", "valeur1 = ? ", "id = ? && ipp = ? && idScenario = ?", array($t, $valeurs[$v][0], $_SESSION['ipp'], $_SESSION['idScenario']), $db);
                $v+=1;
              }
          
              //permet de mettre à jour les données dans la colonne médicament
              foreach($_POST['medicament'] as $m) {
                  updateWhere("prescription", "medicament = ? ", "idMedicament = ? && ipp = ? && idScenario = ?", array($m, $prescriptions[$v1][0], $_SESSION['ipp'], $_SESSION['idScenario']), $db);
                  $v1+=1;
              }
            }
            page("prescription.php");
          }

            //récupère les données dans la table valeur_medicament de l'étudiant demandé
            $val_m = selectWhere("*", "valeur_medicament_simu", "idScenario = ? AND idUtilisateur = ? AND ipp = ?", array($_SESSION['idScenario'], $_SESSION['idUtil'], $_SESSION['ipp']), true, $db);



          $v11=0;
          //permet de mettre à jour les données dans la table valeur_medicament de l'étudiant
          if(isset($_POST['update'])) {
            if($_SESSION['role'] == 1) {
              foreach($_POST['test'] as $t) {
                
                updateWhere("valeur_medicament_simu", "valeur1 = ? ", "idScenario = ? AND ipp = ? AND id = ? AND idUtilisateur = ?", array($t, $_SESSION['idScenario'], $_SESSION['ipp'], $val_m[$v11][0], $_SESSION['idUtil']), $db);
                $v11+=1;

          }
        }
        page("prescription.php");
      }
        
        ?>

<?php
        
        // Si l'utilisateur est un enseignant et qu'il est sur la page de correction, affiche un textarea pour qu'il puisse renseigner un commentaire sur le travail de l'étudiant 
        if($_SESSION['role'] == 2 && $_SESSION['correct'] == 'on')
        { 
          //récupère le commentaire
          $com = selectWhere("com_diagramme_soins", "commentaire_correction", "id_scenario = ?", array($_SESSION['idScenario']), false, $db);
          ?>
          <!-- Textarea pour le commentaire -->
          <div class="div_commentaire">
              <h2>Entrez un commentaire concernant cette page :</h2>
              <form method="post">
                  <textarea rows="6" cols="50" name="commentaire" placeholder="Entrez votre commentaire ..."  class="commentaire"></textarea><br>
                  <input type="submit" name="valider_com" value="Valider commentaire" class="bouton">
              </form>
            </div>
        <?php 
        
  
        // si il appuie sur valider, alors le commentaire est enregistré dans la table de l'étudiant 
        if(isset($_POST['valider_com']))
        {
          $update = $db->prepare("UPDATE commentaire_correction SET com_prescription = ?  WHERE id_scenario = ? && id_patient = ?");
          $update->execute(array($_POST['commentaire'], $_SESSION['idScenario'], $_SESSION['ipp']));
          //updateWhere("commentaire_correction", "com_prescription = ?", "id_scenario = ? && id_user = ?" , array($_POST['commentaire'], $_SESSION['idScenario'], $_SESSION['userId']), $db);
        }
  
        }
  
        
          // si l'utilisateur est un étudiant, alors le commentaire est affiché 
          if($_SESSION['role'] == 1 && $_SESSION['visu'] == 'on')
          {
            //$com = selectWhere("*", "commentaire_correction", "id_scenario = ? AND id_patient", array($_SESSION['idScenario'], $_SESSION['ipp']), false, $db);
            $select = $db->prepare("SELECT * FROM commentaire_correction WHERE id_scenario = ? && id_patient = ?");
            $select->execute(array($_SESSION['idScenario'], $_SESSION['ipp']));
            $com = $select->fetch();
  
            echo "<div class='div_commentaire'>";
                echo "<h2>" . "Commentaire de votre enseignant :" . "</h2>";
                echo "<p>" . nl2br($com['com_prescription']) . "</p>";
              echo "</div>";
          }
  
  
          if(isset($_POST['retour'])){
            page("prescription.php");
          }
          if(isset($_POST['suivant'])) {
            page("diagrammeSoins.php");
          }
        ?>


        <script>
          //fonction de réinialisation de la page
          function confirmerReinitialisation()
          {
            if(confirm("Souhaitez vous réinitialiser le tableau ?"))
            {
              formulaire.submit();
            }
          }
        </script>

</body>
</html>