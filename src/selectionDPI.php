<?php
require("functions.php");
/**
 * 
 * Page permettant le choix du DPI et d'en ajouter un a la smiluation
 * 
 * PHP version 8
 * 
 * @version 1.0
 * @author Anthony Williame <anthony.williame@uphf.fr>
 */
$_SESSION['ipp'] = null;
?>
<html>
<head>
<meta charset="UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sélection du DPI</title>

</head>
<body>

<?php
$sql=$db->prepare("SELECT * from patient");
$sql->execute();
$patient=$sql->fetchAll();
$_SESSION['visu'] = "off";
?>
<form method="POST">
    <input type="submit" value="Créer un DPI" name="creerDPI">
</form>
<table>
        <tr>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Date de naissance</th>
            <th>ipp</th>
        </tr>
    <?php foreach($patient as $patients): ?>
        <tr>
            <td><?php echo $patients['nom'] ?></td>
            <td><?php echo $patients['prenom'] ?></td>
            <td><?php echo $patients['dateNaissance'] ?></td>
            <td><?php echo $patients['ipp'] ?></td>
            <form method="POST" class="button">
                <input type="hidden" name="id" value=<?php echo $patients['ipp']; ?> />
                <td><input type="submit" value="Ajouter le DPI au scenario" name="addDPI"></td>
                <td><input type="submit" value="Visualiser le DPI" name="visuDPI"></td>
                <td><input type="submit" value="modifier le DPI" name="modifDPI"></td>
            </form>
        </tr>

    <?php endforeach; ?>
</table>

<?php

if(isset($_POST['creerDPI'])){
    header("Location: macrocible.php");
}
if(isset($_POST['visuDPI'])){
    $_SESSION['visu']="on";
    $_SESSION['ipp'] = $patients['ipp'];
    header("Location: macrocible.php");
}
?>
</body>
</html>