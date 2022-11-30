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

    //récupère les lignes de la table prescription (nombre de lignes du tableau)
    $prescription= $db->prepare("SELECT * FROM prescription");
    $prescription->execute();
    $prescriptions =$prescription->fetchAll();

    //récupère les lignes de la table jours_prescriptions (colonnes du tableau)
    $horaires= $db->prepare("SELECT * FROM jours_prescriptions");
    $horaires->execute();
    $heures= $horaires->fetchAll();

    //récupère les lignes de la table valeur_medicament (les valeurs saisies par l'utilisateur)
    $valeurs= $db->prepare("SELECT valeur1 FROM valeur_medicament");
    $valeurs->execute();
    $v= $valeurs->fetchAll();

    $nb_jours = 0;
    foreach($heures as $heure):
      $nb_jours += 1;
    endforeach;
?>

<table width="100%" class="table" id="_addFiveTable">
    <thead>
      <tr>
        <td></td>
        <?php  
        $j=0;
        foreach($heures as $he): ?>
            <td colspan="3"><?php echo $heures[$j][1]; ?></td>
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
      $a = 0;
      foreach ($prescriptions as $p):

      ?>
        <tr> 
          <td onclick="changeColor(this)">
          <?php echo $prescriptions[$a][2]; ?>
        </td>    
          <?php
            foreach ($heures as $h):
             ?>
              <form method="POST">
                <td onclick="changeColor(this)"><?php echo $v[$i][0];?>
                </td>
                <td onclick="changeColor(this)"><?php echo $v[$i+1][0];?>
                </td>
                <td onclick="changeColor(this)"><?php echo $v[$i+2][0];?>
                </td>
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

    <div class="tab_bouton">
    <form method="POST">
      <?php if($_SESSION['visu'] == "off"): ?>
        <input class="bouton" type="submit" name="retour" value="Retour">
        <?php endif; ?>
        <input class="bouton" type="submit" name="suivant" value="Page suivante">
    </form> 
    </div>

      <?php
        if(isset($_POST['retour'])){
          header("Location: prescription.php");
        }
        if(isset($_POST['suivant'])) {
          header("Location: diagrammeSoins.php");
        }
      ?>


    <script>

    //fonction qui permet de changer la couleur de la cellule du tableau quand on clique dessus (un 2ème clique permet de la remettre à la couleur initiale) 
    function changeColor(elm){
      //var el = elm.style;
      //content = window.prompt("Input the Cell color");  
      //elm.style.backgroundColor = content;

      const stylesheet = document.styleSheets[0];
      console.log(stylesheet);
      let elementRules;

      // looping through all its rules and getting your rule
      for(let i = 0; i < stylesheet.cssRules.length; i++) {
        if(stylesheet.cssRules[i].selectorText === '.element') {
          elementRules = stylesheet.cssRules[i];
        }
      }

      // modifying the rule in the stylesheet
      elementRules.style.setProperty('backgroundColor', 'blue');
          
    }
  </script>

    
</body>
</html>