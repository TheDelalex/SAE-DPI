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
        $update = $db->prepare("UPDATE commentaire_correction SET com_diagramme_soins = ?  WHERE id_scenario = ? && id_patient = ?");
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

          echo "<div>";
            echo $com['com_prescription'];
          echo "</div>";
        }


        if(isset($_POST['retour'])){
          page("prescription.php");
        }
        if(isset($_POST['suivant'])) {
          page("diagrammeSoins.php");
        }
      ?>
    
</body>
</html>