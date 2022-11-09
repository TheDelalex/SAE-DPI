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
?>
    <table width="100%" class="table" id="_addFiveTable">
    <thead>
      <tr>
        <th>Médicaments</th>

    <?php    
    foreach ($prescriptions as $pr):
    { ?>
    		<th><b><?php echo $pr['heure1'];?></b></th>
    		<th><b><?php echo $pr['heure2'];?></b></th>
    		<th><b><?php echo $pr['heure3'];?></b></th>
<?php } endforeach; ?>      
      </tr>
    </thead>

    <tbody> 
    <tr> 
      <?php    
      foreach ($prescriptions as $pr):
      { ?>
          <td contenteditable="true"></td>
          <td contenteditable="true"> </td>
          <td contenteditable="true"> </td>
          <td contenteditable="true"> </td>

        <?php } endforeach; ?>      
        </tr>
      </tbody>
    </table>

    <button id="edit_content">Edit</button>



<!-- Modifier la BDD pour créer une table jours au lieu de prescriptions -->





<script>
   // Load content onload if it exists in localStorage
window.onload = function() {
	if(localStorage.getItem('table')) {
		document.querySelector('.table').innerHTML = localStorage.getItem('table');
  }
}

let editBtn = document.querySelector('#edit_content');
let table = document.querySelector('.table');

editBtn.addEventListener('click', () => {
  // Toggle contentEditable on button click
  table.contentEditable = !table.isContentEditable;
  
  // If disabled, save text
  if(table.contentEditable === 'false') {
  	localStorage.setItem('table', table.innerHTML);
  }
});
</script>
</body>
</html>