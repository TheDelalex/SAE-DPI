<?php

//error_reporting(E_ALL);
//ini_set("display_errors", 1);   

session_start();

ob_start();

error_reporting(E_ALL);
ini_set("display_errors", 0);
?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Affichage des prescriptions</title>
    <link rel="stylesheet" href="../View/tab_prescription.css">
</head>
<body>

</style>


<?php 
    include("../View/BanniereDPI.html");

    $nb_jours = 0;
    foreach($heures as $heure):
      $nb_jours += 1;
    endforeach;
?>

<!-- Affichage du tableau avec les valeurs -->
<div style="overflow-x: auto;" class="scrollbar">
<table width="100%" class="table info" id="_addFiveTable">
    <thead>
      <tr>
        <td></td>
        <?php  
        $j=0;
        foreach($heures as $he): ?>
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

    

    <tbody>
      <?php 
      $i=0;
      $i2=0;
      $a = 0;
      foreach ($prescriptions as $p):

      ?>
        <tr> 
          <td onclick="changeColor(this)">
          <?php echo $prescriptions[$a][3]; ?>
        </td>    
          <?php
            foreach ($heures as $h):
             ?>
              <form method="POST">
              <?php  if ($_SESSION['role'] == 2) { ?>  

                <td><?php echo $v[$i][3]; ?>
                </td>
                <td><?php echo $v[$i+1][3];?>
                </td>
                <td><?php echo $v[$i+2][3];?>
                </td>
                <?php } 
                else if($_SESSION['role'] == 1) { ?>

                <td><?php echo $v2[$i][4]; ?>
                </td>
                <td><?php echo $v2[$i+1][4];?>
                </td>
                <td><?php echo $v2[$i+2][4];?>
                </td>
                <?php } ?>
            <?php 
            $i+=3;
          endforeach;             
          $a+=1;
          ?>      
            </tr>
        <?php endforeach; 

        ?>
        </form>
          

       
      </tbody>
    </table>
</div>

    <div class="tab_bouton">
    <form method="POST">
      <?php if($_SESSION['visu'] == "off"): ?>
        <input class="bouton" type="submit" name="retour" value="Retour">
        <?php endif; ?>
        <input class="bouton" type="submit" name="suivant" value="Page suivante">
    </form> 
    </div>

      
    
</body>
</html>