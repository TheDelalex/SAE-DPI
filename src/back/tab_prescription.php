<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../visu/tab_prescription.css">
</head>
<body>

</style>


<?php 
    include('../visu/BanniereDPI.html');
    require('../fonctions/connexion_DB.php');
    require('../fonctions/functions.php');


    $_SESSION['userId'] = 21;

    //récupère les lignes de la table prescription (nombre de lignes du tableau)
    $prescription= $db->prepare("SELECT * FROM prescription");
    $prescription->execute();
    $prescriptions =$prescription->fetchAll();

    //récupère les lignes de la table jours_prescriptions (colonnes du tableau)
    $horaires= $db->prepare("SELECT * FROM jours_prescriptions");
    $horaires->execute();
    $heures= $horaires->fetchAll();

    //récupère les lignes de la table valeur_medicament (les valeurs saisies par l'utilisateur)
    $valeurs= $db->prepare("SELECT * FROM valeur_medicament WHERE idScenario = ? and ipp = ?");
    $valeurs->execute(array($_SESSION['idScenario'], $_SESSION['ipp']));
    $v= $valeurs->fetchAll();

    //récupère les lignes de la table valeur_medicament de létudiant 
    $valeurs2 = $db->prepare("SELECT * FROM valeur_medicament_simu WHERE idScenario = ? AND idUtilisateur = ? AND ipp = ? ");
    $valeurs2->execute(array($_SESSION['idScenario'], $_SESSION['idUtil'], $_SESSION['ipp']));
    $v2 = $valeurs2->fetchAll();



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
      if($_SESSION['role'] == 2 && $_SESSION['correction'] == 'on')
      { 
        //récupère le commentaire
        $commentaire = $db->prepare("SELECT commentaire FROM prescription_simu WHERE idScenario = ? AND idUtilisateur = ? AND ipp = ? ");
        $valeurs2->execute(array($_SESSION['idScenario'], $_SESSION['idUtil'], $_SESSION['ipp']));
        $com = $commentaire->fetch();
        
        ?>
        <!-- Textarea pour le commentaire -->
        <form method="post">
          <textarea rows="4" cols="50" name="commentaire" placeholder="Entrez votre commentaire ..." <?php echo $com == null ? "" : "value = ".$com; ?> class="commentaire"></textarea><br>
          <input type="submit" name="valider_com" value="Valider commentaire">
        </form>
      <?php 
      
      }


        // si il appuie sur valider, alors le commentaire est enregistré dans la table de l'étudiant 
        if(isset($_POST['valider_com']))
        {
          $insert_com = $db->prepare("UPDATE prescription_simu SET commentaire = ? WHERE idScenario = ? and idUtilisateur = ?");
          $insert_com->execute(array( $_POST['commentaire'], $_SESSION['idScenario'], $_SESSION['userId']));
        }

        // si l'utilisateur est un étudiant, alors le commentaire est affiché 
        if($_SESSION['role'] == 1 && $_SESSION['visu'] == 'on')
        {
          echo $com;
        }


        if(isset($_POST['retour'])){
          header("Location: prescription.php");
        }
        if(isset($_POST['suivant'])) {
          header("Location: diagrammeSoins.php");
        }
      ?>
    
</body>
</html>