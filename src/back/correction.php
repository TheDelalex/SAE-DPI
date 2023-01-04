<?php
/**
 * Page affichant les étudiants ayant répondu au scénario
 * 
 * PHP version 8
 * 
 * @version 1.0
 * @author Thomas Sandra <Thomas.Sandra@uphf.fr>
 */
?>


<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="website icon" href="../visu/UPHF_logo.png">
    <title>Correction</title>
</head>

<body>
    <?php
    include '../visu/Banniere.html';
    ?>
    <h1>Correction</h1>
    <?php
    require("../fonctions/functions.php");

    $select = $db->prepare("SELECT * FROM simuaccess WHERE idScenario = ? AND access = 1");
    $select->execute(array($_SESSION['idScenario']));
    $idsEtu = $select->fetchAll();

    $select = $db->prepare("SELECT * FROM utilisateur WHERE idUtil = ?");
    
    foreach($idsEtu as $idEtu):
        $select->execute(array($idEtu['idUtilisateur']));
        $etudiant = $select->fetch(); ?>

        
</body>
</html>