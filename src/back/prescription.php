

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prescription</title>
</head>
    <link rel="stylesheet" href="../visu/prescription.css">
<body>
    <?php 
        include('../visu/BanniereDPI.html');
        require('../fonctions/connexion_DB.php');
        require('../fonctions/functions.php'); 
      
        //récupère les valeurs dans les 3 tables avec les valeurs entrées de base par l'enseignant
        $selectPrescription = $db->prepare("SELECT * FROM prescription WHERE ipp = ? AND idScenario = ?");
	      $selectPrescription->execute(array($_SESSION['ipp'], $_SESSION['idScenario']));
	      $prescription = $selectPrescription->fetchAll();

        $selectValeurMedicament = $db->prepare("SELECT * from valeur_medicament WHERE ipp = ? AND idScenario = ?");
        $selectValeurMedicament->execute(array($_SESSION['ipp'], $_SESSION['idScenario']));
        $valeurMedicament = $selectValeurMedicament->fetchAll();

        $selectJoursPrescription = $db->prepare("SELECT * FROM jours_prescriptions WHERE ipp = ? AND idScenario = ?");
        $selectJoursPrescription->execute(array($_SESSION['ipp'], $_SESSION['idScenario']));
        $joursPrescription =$selectJoursPrescription->fetchAll();


        //Ajout dans la table prescription de l'étudiant
        if($_SESSION['role'] == 1) {
	      foreach($prescription as $p) {
          $query = $db->prepare("SELECT * FROM prescription_simu WHERE ipp = ? AND idScenario = ? AND idUtilisateur = ?");
          $query->execute(array($_SESSION['ipp'], $_SESSION['idScenario'], $_SESSION['idUtil']));
          $res = $query->fetch();
          if($res == null) {
            foreach($prescription as $p) {
              insertDPI("prescription_simu(idScenario, idUtilisateur, ipp, medicament)", "(?,?,?,?)", array($p['idScenario'], $_SESSION['idUtil'], $p['ipp'], $p['medicament']), $db);
            }
          }
        }

        //Ajout dans la table valeur_medicament de l'étudiant
        foreach($valeurMedicament as $v) {
          $query2 = $db->prepare("SELECT * FROM valeur_medicament_simu WHERE idScenario = ? AND idUtilisateur = ? AND ipp = ? ");
          $query2->execute(array($_SESSION['idScenario'], $_SESSION['idUtil'], $v['ipp']));
          $res2 = $query2->fetch();
          if($res2 == null) {
            foreach($valeurMedicament as $v) {
              insertDPI("valeur_medicament_simu(idScenario, idUtilisateur, ipp, valeur1)", "(?,?,?,?)", array($v['idScenario'], $_SESSION['idUtil'], $v['ipp'], $v['valeur1']), $db);
            }
          }
        }

        //Ajout dans la table jours_prescription de l'étudiant
        foreach($joursPrescription as $j) {
          $query3 = $db->prepare("SELECT * FROM jours_prescriptions_simu WHERE idScenario = ? AND idUtilisateur = ? AND ipp = ? ");
          $query3->execute(array($_SESSION['idScenario'], $_SESSION['idUtil'], $j['ipp']));
          $res3 = $query3->fetch();
          if($res3 == null) {
            foreach($joursPrescription as $j) {
              insertDPI("jours_prescriptions_simu(idScenario, idUtilisateur, date, ipp, heure1, heure2, heure3)", "(?,?,?,?,?,?,?)", array($j['idScenario'], $_SESSION['idUtil'], $j['date'], $j['ipp'], $j['heure1'], $j['heure2'], $j['heure3']), $db);
            }
          }
        }



        //récupère les valeurs dans les 3 tables de l'étudiant 
        $selectPrescription2 = $db->prepare("SELECT * FROM prescription_simu WHERE ipp = ? AND idScenario = ? AND idUtilisateur = ?");
	      $selectPrescription2->execute(array($_SESSION['ipp'], $_SESSION['idScenario'], $_SESSION['idUtil']));
	      $prescription2 = $selectPrescription2->fetchAll();

        $selectValeurMedicament2 = $db->prepare("SELECT * FROM valeur_medicament_simu WHERE ipp = ? AND idScenario = ? AND idUtilisateur = ?");
	      $selectValeurMedicament2->execute(array($_SESSION['ipp'], $_SESSION['idScenario'], $_SESSION['idUtil']));
	      $valeurMedicament2 = $selectValeurMedicament2->fetchAll();

        $selectJoursPrescription2 = $db->prepare("SELECT * FROM jours_prescriptions_simu WHERE ipp = ? AND idScenario = ? AND idUtilisateur = ?");
	      $selectJoursPrescription2->execute(array($_SESSION['ipp'], $_SESSION['idScenario'], $_SESSION['idUtil']));
	      $joursPrescription2 = $selectJoursPrescription2->fetchAll();
        }



        //récupère les lignes de la table prescription (nombre de lignes du tableau) 
        $prescription= $db->prepare("SELECT * FROM prescription");
        $prescription->execute();
        $prescriptions =$prescription->fetchAll();

        $prescription1= $db->prepare("SELECT * FROM prescription_simu");
        $prescription1->execute();
        $prescriptions1 =$prescription1->fetchAll();

        //récupère les lignes de la table jours_prescriptions (colonnes du tableau)
        $horaires= $db->prepare("SELECT * FROM jours_prescriptions");
        $horaires->execute();
        $heures= $horaires->fetchAll();

        //récupère chaques valeurs rentrées par l'utilisateur dans le tableau
        $valeur = $db->prepare("SELECT * FROM valeur_medicament");
        $valeur->execute();
        $valeurs = $valeur->fetchAll();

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
            $insert = $db->prepare("INSERT INTO jours_prescriptions(`date`, idScenario, ipp, heure1, heure2, heure3) VALUES(?, ?, ?, ?, ?, ?)");
            $insert->execute(array($date, $_SESSION['idScenario'], $ipp, $h1, $h2, $h3));

            header("Location: prescription.php");    
        }


        $i = 1;
        while($i < $joursInt){
            //permet d'incrémenter la date saisie par l'utilisateur et de l'insert dans la base de données
            $date = strtotime("1 day", strtotime($date));
            $newDate = date("Y-m-d", $date);
            $date = $newDate;
            $insert = $db->prepare("INSERT INTO jours_prescriptions(`date`, idScenario, ipp, heure1, heure2, heure3) VALUES(?, ?, ?, ?, ?, ?)");
            $insert->execute(array($date, $_SESSION['idScenario'], $ipp, $h1, $h2, $h3));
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
              $update_val = $db->prepare("UPDATE valeur_medicament SET valeur1 = ? WHERE idScenario = ? && ipp = ? && id = ?");
              $update_val->execute(array($t, $_SESSION['idScenario'], $_SESSION['ipp'], $valeurMedicament[$k][0]));
            $k+=1;              
            header("Location: prescription.php");    
          }

          

          //permet d'insert des données pour la colonne médicament (valeurs null de base donc requête update)
          $p = 0;
          foreach($_POST['medicament'] as $m) {
            echo $prescriptions[$p][0];
            $update_medicament = $db->prepare("UPDATE prescription SET medicament = ? WHERE idMedicament = ? && ipp = ?");
            $update_medicament->execute(array($m, $prescriptions[$p][0], $_SESSION['ipp']));
            $p+=1;
          }
          header("Location: prescription.php");    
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
          <?php } ?>
            <!-- Bouton qui permet à l'utilisateur de réinitialiser la page et les données saisies -->
            <input class="bouton" type="submit" name="supprimer" value="Réinitialiser la page" onclick="confirmerReinitialisation()">
        </form>
    </div>

    <?php

    
    //permet d'ajouter une ligne au tableau
      if(isset($_POST['ajout'])){
          //insert une ligne vide dans la table prescription
          insertDPI("prescription(idScenario, ipp, medicament)","(?,?,?)",array($_SESSION['idScenario'], $_SESSION['ipp'], null),$db);
          foreach ($heures as $h) {
            insertDPI("valeur_medicament(idScenario, ipp, valeur1)","(?,?,?)",array($_SESSION['idScenario'], $_SESSION['ipp'], null),$db);
            insertDPI("valeur_medicament(idScenario, ipp, valeur1)","(?,?,?)",array($_SESSION['idScenario'], $_SESSION['ipp'], null),$db);
            insertDPI("valeur_medicament(idScenario, ipp, valeur1)","(?,?,?)",array($_SESSION['idScenario'], $_SESSION['ipp'], null),$db);
          }
          header("Location: prescription.php");    
        }

      if(isset($_POST['supprimer'])){

        //supprime la table valeur_medicament
        $delete_valeurMedicament = $db->prepare("DELETE FROM valeur_medicament");
        $delete_valeurMedicament->execute();

        //supprime la table prescription
        $delete_prescription = $db->prepare("DELETE FROM prescription");
        $delete_prescription->execute();

        //supprime la table jours_prescriptions
        $delete_joursPrescriptions = $db->prepare("DELETE FROM jours_prescriptions");
        $delete_joursPrescriptions->execute();
        header("Location: prescription.php");    
      }
      
    ?>

      <form class="gestion_tab" method="POST">
        <input class="bouton" type="submit" name="afficher" value="Afficher le tableau">
      </form> 

      <?php
        if(isset($_POST['afficher'])){
          header("Location: tab_prescription.php");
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
                $update_valeurs = $db->prepare("UPDATE valeur_medicament SET valeur1 = ? WHERE id = ? && ipp = ? && idScenario = ?");
                $update_valeurs->execute(array($t, $valeurs[$v][0], $_SESSION['ipp'], $_SESSION['idScenario']));
                $v+=1;
              }
          
              //permet de mettre à jour les données dans la colonne médicament
              foreach($_POST['medicament'] as $m) {
                  $update_medicament2 = $db->prepare("UPDATE prescription SET medicament = ? WHERE idMedicament = ? && ipp = ? && idScenario = ?");
                  $update_medicament2->execute(array($m, $prescriptions[$v1][0], $_SESSION['ipp'], $_SESSION['idScenario']));
                  $v1+=1;
              }
            }
            header("Location: prescription.php");
          }

            //récupère les données dans la table valeur_medicament de l'étudiant demandé
            $val_medic = $db->prepare("SELECT * FROM valeur_medicament_simu WHERE idScenario = ? AND idUtilisateur = ? AND ipp = ? ");
            $val_medic->execute(array($_SESSION['idScenario'], $_SESSION['idUtil'], $_SESSION['ipp']));
            $val_m = $val_medic->fetchAll();
            


          $v11=0;
          //permet de mettre à jour les données dans la table valeur_medicament de l'étudiant
          if(isset($_POST['update'])) {
            if($_SESSION['role'] == 1) {
              foreach($_POST['test'] as $t) {
                $update_val2 = $db->prepare("UPDATE valeur_medicament_simu SET valeur1 = ? WHERE idScenario = ? AND ipp = ? AND id = ? AND idUtilisateur = ?");
                $update_val2->execute(array($t, $_SESSION['idScenario'], $_SESSION['ipp'], $val_m[$v11][0], $_SESSION['idUtil']));
                $v11+=1;
          }
        }
        header("Location: prescription.php");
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