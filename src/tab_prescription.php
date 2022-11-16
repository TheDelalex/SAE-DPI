<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<?php 
    require('connexion_DB.php');
    require('functions.php');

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
?>

<table width="100%" class="table" id="_addFiveTable">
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
    
      foreach ($prescriptions as $p): ?> 
        <tr> 
          <td onclick="changeColor(this)">
        </td>    
          <?php
            foreach ($heures as $h):

             ?>
              <form method="POST">
                <td onclick="changeColor(this)"><?php echo $v[0]; ?>
                </td>
                <td onclick="changeColor(this)"><?php echo $v; ?>
                </td>
                <td onclick="changeColor(this)"><?php echo $v; ?>
                </td>
            <?php 

          endforeach; ?>      
            </tr>
        <?php endforeach; 
        
        

        ?>



        </form>
          

       
      </tbody>
    </table>


    <script>

    //fonction qui permet de changer la couleur de la cellule du tableau quand on clique dessus (un 2ème clique permet de la remettre à la couleur initiale) 
    function changeColor(elm){
      var el = elm.style;
      if(el.backgroundColor == '' || el.backgroundColor == '#ffffff')
      {
        el.backgroundColor = '#ff0000';
      }else{
        el.backgroundColor = '#ffffff';
      }
    }

  </script>

    
</body>
</html>