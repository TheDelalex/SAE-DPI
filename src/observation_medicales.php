<?php
require('functions.php');
/**
 * Page pour les intervenants
 * 
 * 
 *PHP version 8
 * 
 * @author Anthony Williame <anthony.williame@uphf.fr>
 */
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Observation Médicales</title>
</head>
<body>
    <form method="POST">

        <input type="submit" name="Valider" value="valider">
    </form>
</body>

<?php
$ipp=selectPatient($db);
if(isset($_POST["Valider"])){
header("Location: observations_trans.php");
}
?>
</html>