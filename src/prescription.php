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


    $prescription= $db->prepare("SELECT * FROM prescription");
    $prescription->execute();
    $prescriptions =$prescription->fetchAll();

    $horaires= $db->prepare("SELECT * FROM jours_prescriptions");
    $horaires->execute();
    $heures= $horaires->fetchAll();

?>
    <form>
      <label for="jours">Combien de jours voulez vous dans le tableau ? </label>
      <input type="text" name="jours" placeholder="nombre jours">
      <br><br>

      <label for="date">Entrez la date du premier jour :</label>
      <input type="date" name="date">
      <br><br>
    </form>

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
      $v1=0;
      $v2=10000;
      $v3=20000;
      foreach ($prescriptions as $p): ?> 
        <tr> 
          <td><input type="text" name="medicament"></td>    
          <?php
            
            foreach ($heures as $h):
             ?>
              <form method="POST">
                <td><input type="text" name=<?php echo $v1; ?>></td>
                <td><input type="text" name=<?php echo $v2; ?>></td>
                <td><input type="text" name=<?php echo $v3; ?>></td>
              </form>

            <?php 
            $v1 = $v1+1;
            $v2 = $v2+1;
            $v3 = $v3+1;
          endforeach; ?>      
            </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

    <button id="edit_content">Edit</button>









</body>
</html>