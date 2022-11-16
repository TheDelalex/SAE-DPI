<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prescription</title>
</head>
    <link rel="stylesheet" href="prescription.css">
<body>
<?php 
    require('connexion_DB.php');
    require('functions.php');

    $prescription= $db->prepare("SELECT * FROM prescription");
    $prescription->execute();
    $prescriptions =$prescription->fetchAll();

    $horaires= $db->prepare("SELECT * FROM jours_prescriptions");
    $horaires->execute();
    $heures= $horaires->fetchAll();

?>
    <form method="POST">
      <label for="jours">Combien de jours voulez vous dans le tableau ? </label>
      <input type="text" name="jours" placeholder="nombre jours">
      <br><br>

      <label for="date">Entrez la date du premier jour :</label>
      <input type="date" name="date">
      <br><br>

      <label for="heures">Entrez les horaires :</label>
      <input type="text" name="heure1" placeholder="horaire 1">
      <input type="text" name="heure2" placeholder="horaire 2">
      <input type="text" name="heure3" placeholder="horaire 3">
      <br><br>


      <input type="submit" name="valider" value="Valider" >

      </form>

    <?php


          if(isset($_POST['valider'])){
          $jours = $_POST['jours'];
          $joursInt = intval($jours);
          $date = $_POST['date']; 
        
  
          $h1 = $_POST['heure1'];
          
          $h2 = $_POST['heure2'];
          $h3 = $_POST['heure3'];

          $insert = $db->prepare("INSERT INTO jours_prescriptions(`date`, heure1, heure2, heure3) VALUES(?, ?, ?, ?)");
          $insert->execute(array($date, $h1, $h2, $h3));


        $i = 1;
        while($i < $joursInt){
          $date = strtotime("1 day", strtotime($date));
          $newDate = date("Y-m-d", $date);
          $date = $newDate;
          $insert = $db->prepare("INSERT INTO jours_prescriptions(`date`, heure1, heure2, heure3) VALUES(?, ?, ?, ?)");
          $insert->execute(array($date, $h1, $h2, $h3));
          $i+=1;
        }    
  }
    
    ?>

    
    
    <table width="100%" class="table" id="_addFiveTable">
    <thead>
      <tr>
        <th>Médicaments</th>

    <?php    

    foreach ($heures as $h):
     ?>
    		<th><b><?php echo $h['heure1'];?></b></th>
    		<th><b><?php echo $h['heure2'];?></b></th>
    		<th><b><?php echo $h['heure3'];?></b></th>
<?php  endforeach; ?>      
      </tr>
    </thead>

    

    <tbody>
      <?php 
      
      foreach ($prescriptions as $p): ?> 
        <tr> 
          <td><input type="text" name="medicament"></td>    
          <?php

          $v1="0";
          $v2="10000";
          $v3="20000";
          $ipp = selectPatient($db);
            
            foreach ($heures as $h):

             ?>
              <form method="POST">
                <td>
                  <form method="POST">
                    <input type="text" name="<?php echo $v1; ?>">
                  </form>
                </td>
                <td>
                  <form method="POST">
                    <input type="text" name=<?php echo $v2; ?>>
                  </form>
                </td>
                <td>
                  <form method="POST">
                    <input type="text" name=<?php echo $v3; ?>>
                  </form>
                </td>
              </form>
            <?php 

    
              

              //if(isset($_POST['valider2'])){
                //echo $v1;
                //insertDPI("valeur_medicament(id, valeur1, valeur2, valeur3)","(?,?,?,?)", array(null, $valeur1, $valeur2,$valeur3), $db);
              //} 

              
            $v1 = $v1+1;
            $v2 = $v2+1;
            $v3 = $v3+1;
            
          endforeach; ?>      
            </tr>
        <?php endforeach; 
        ?>


        <form method="POST">
          <input type="submit" name="ajout_bdd" value="valider le tableau">
        </form>
          

        <?php 
        
        //foreach ($heures as $h):
          //foreach ($prescriptions as $p):
              

            $v1="0";
          $v2="10000";
          $v3="20000";

           
            
            if(isset($_POST['ajout_bdd'])){
              echo $v1;
              $a =   htmlspecialchars($_POST[$v1]); 
              echo $a;
              if (empty($a)) {
                echo "<p>String is Empty</p>";
              }
            }


            $v1 = $v1+1;
            $v2 = $v2+1;
            $v3 = $v3+1;

          //endforeach;
        //endforeach;
        ?>

  
      </tbody>
    </table>
    <form method="POST">
      <input type="submit" name="ajout" value="Ajouter prescriptions">
    </form>

    <?php
      if(isset($_POST['ajout'])){
          insertDPI("prescription(idMedicament, ipp, medicament, valeur1, valeur2, valeur3, plan_administration, voie_administration)","(?,?,?,?,?,?,?,?)",array($null, $ipp, null, null, null, null, null, null),$db);
        }
    ?>


</body>
</html>