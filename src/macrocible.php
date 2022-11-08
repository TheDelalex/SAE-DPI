<?php
require('functions.php');
/**
 * 
 * Page macrocible du DPI
 * 
 * PHP version 8
 * 
 * @version 1.0
 * @author Anthony WILLIAME <anthony.williame@uphf.fr
 * 
 */
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<title>Macrocible</title>
	<link rel="stylesheet" href="message.css">
</head>
<body>
<form method="POST">
    <input type="text" name="nom" placeholder="nom">
    <input type="text" name="prenom" placeholder="prenom">
    <input type="text" name="age" placeholder="age">
    <input type="text" name="poids" placeholder="poids">
    <input type="text" name="taille" placeholder="taille">
    <input type="date" name="ddn" placeholder="date de naissance">
    <input type="text" name="ipp" placeholder="ipp">
    <input type="text" name="iep" placeholder="iep">
    <input type="date" name="dde" placeholder="date d'entrer">
    <input type="date" name="dds" placeholder="date de sortie">
    <input type="text" name="lieuHP" placeholder="Lieu Hopital">

    <div class="donnee admin">
        <input type="text" name="adresse" placeholder="adresse">
        <input type="text" name="tel_perso" placeholder="téléphone personnel">
        <input type="text" name="tel_pro" placeholder="téléphone professionnel">
        <input type="text" name="pap" placeholder="Personne à prévenir">
        Numéro de téléphone de la personne a prévenir : <input type="text" name="pap_tel" placeholder="Numéro de téléphone">
        Personne a prévenir : <input type="text" name="pc" placeholder="nom prénom">
        Lien de parenté : <input type="text" name="lien_p" placeholder="Lien de parenté">
        Formulaire signé : <input type="boolean" name="formulaire_signe" placeholder="formulaire signé">
    </div>

    <div class="donnee sociale">
        <input type="text" name="mesure_protection" placeholder="mesure de protection">
        Suivi assistant sociale : <input type="text" name="suivi_assistant_sociale">
        Mode de vie : <input type="text" name="mode_vie">
    </div>

    <div class="donne physique et psycho">
        <input type="text" name="infos" placeholder="informations">
    </div>
    <input type="submit" name="valider" value="Valider">
</form>


</body>

<?php
if(isset($_POST['valider'])){
    $requete=$db->prepare("INSERT INTO patient (ipp,nom,prenom,ddn,poids,age,taille,iep,dde,dds,lieuHP)
    VALUES (?,?,?,?,?,?,?,?,?,?,?)");
    $requete->execute(array($_POST['ipp'],$_POST['nom'],$_POST['prenom'],$_POST['ddn'],$_POST['poids'],
    $_POST['age'],$_POST['taille'],$_POST['iep'],$_POST['dde'],$_POST['dds'],$_POST['lieuHP']));

}


?>

</html>