<?php
require('../fonctions/functions.php');
/**
 * 
 * Page macrocible du DPI
 * 
 * PHP version 8
 * 
 * @version 1.0
 * @author Anthony WILLIAME <anthony.williame@uphf.fr
 * @author Alexandre DELLOUE <alexandre.delloue@uphf.fr>
 */
error_reporting(E_ALL);
ini_set("display_errors", 1);
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<title>Macrocible</title>
	<link rel="stylesheet" href="../visu/macrocible.css">
</head>
<body>

<?php
		include('../visu/Banniere_anglais.html');
	?>

	<div class="drapeau">
		<ul>
			<li><a href="../back/Page_messagerie_anglais.php" title="Mail"><img src="../visu/uk.png" alt="Flag United Kingdom"></a></li>
			<li><a href="../back/Page_messagerie.php" title="Messagerie"><img src="../visu/fr.png" alt="Drapeau Francais"></a></li>
		</ul>
	</div>

<h1>IPR creation</h1>
<?php if( $_SESSION['visu'] == "off"): ?>
<form class="formulaire" method="POST">
    <div class="donnee perso">
        <h2>Personal Data</h2>
        <input type="text" name="nom" placeholder="name">
        <input type="text" name="prenom" placeholder="first name">
        <input type="text" name="age" placeholder="age">
        <input type="text" name="poids" placeholder="weight">
        <input type="text" name="taille" placeholder="Waist">
        <input type="text" name="ipp" placeholder="ipp">
        <input type="text" name="iep" placeholder="iep">
        <input type="text" name="lieuHP" placeholder="Location of the hospital">
        <p>Date of entry</p><input type="date" name="dde" placeholder="Date of entry">
        <p>Release date</p><input type="date" name="dds" placeholder="Release date">
        <p>Date of birth </p><input type="date" name="ddn" placeholder="Date of birth">
    </div>

    <div class="donnee sociale">
        <h2>Social Data</h2>
        <input type="text" name="mesure_protection" placeholder="protection measure">
        <p>Social worker follow-up : </p><input type="text" name="suivi_assistant_sociale">
        <p>Lifestyle : </p><input type="text" name="mode_vie">
    </div>

    <div class="donnee physique">
        <h2>Physical and Psychological Data</h2>
        <input type="text" name="infos" placeholder="information">
    </div>

    <div class="donnee medicale">
        <h2>Medical Information</h2>
        <input type="text" name="medecintraitent" placeholder="attending doctor">
        <input type="text" name="adresse" placeholder="address">
        <input type="text" name="medecinSpe" placeholder="Specialized doctor">
        <input type="text" name="medecinReferent" placeholder="Referring doctor">
    </div>

    <div class="donnee medicale2">
        <h2>Medical Data</h2>
        <input type="text" name="allergies" placeholder="allergy">
        <input type="text" name="antecedents" placeholder="Background">
        <input type="text" name="obstericaux" placeholder="obstericals">
        <input type="text" name="medicaux" placeholder="Medical">
        <input type="text" name="chirugicaux" placeholder="Surgical">
    </div>

    <div class="donnee domicile">
        <h2>Home treatments</h2>
        <input type="text" name="traitement" placeholder="Treatment">
    </div>

    <div class="donnee dentree">
        <h2>Input information</h2>
        <input type="text" name="syntheseentree" placeholder="Synthesis">
        <input type="text" name="hygienecorpo" placeholder="Personal hygiene">
        <input type="text" name="habillage" placeholder="Cover">
        <input type="text" name="toilette" placeholder="Toilet">
        <input type="text" name="locomotion" placeholder="Locomotion">
        <input type="text" name="continence" placeholder="Continence">
        <input type="text" name="repas" placeholder="meal">
    </div>

    <div class="donnee admin">
        <h2>Administrative data</h2>
        <input type="text" name="adresse" placeholder="adress">
        <input type="text" name="tel_perso" placeholder="personal phone">
        <input type="text" name="tel_pro" placeholder="Business phone">
        <input type="text" name="pap" placeholder="Person to notify">
        <p>Phone number of the person to be notified : </p> <input type="text" name="pap_tel" placeholder="Phone number">
        <p>Person to notify : </p> <input type="text" name="pc" placeholder="Name, First name">
        <p>Family relationship : </p><input type="text" name="lien_p" placeholder="Family relationship">
        <p>Signed form : </p><input type="boolean" name="formulaire_signe" placeholder="signed form">
    </div>

    
    <input type="submit" name="valider" value="Validate" class="donnee bouton">
</form>
<?php
if(isset($_POST['valider'])){
    $idscenario=selectMaxIdscenar($db);
    //valeur pour insérer dans la table patient
    $ipp=$_POST['ipp'];
    $_SESSION['ipp']=$ipp;
    $nom=$_POST['nom'];
    $prenom=$_POST['prenom'];
    $ddn=$_POST['ddn'];
    $poids=$_POST['poids'];
    $age=$_POST['age'];
    $taille=$_POST['taille'];
    $iep=$_POST['iep'];
    $dde=$_POST['dde'];
    $dds=$_POST['dds'];
    $lieuHP=$_POST['lieuHP'];

    insertDPI("patient(ipp,idScenario,nom,prenom,ddn,poids,age,taille,iep,dde,dds,lieuHP)","(?,?,?,?,?,?,?,?,?,?,?,?)",array($ipp,$idscenario,$nom,$prenom,$ddn,$poids,$age,$taille,$iep,$dde,$dds,$lieuHP),$db);

    //valeur pour insérer dans la table donnée administrative
    $adresse=$_POST['adresse'];
    $tel_perso=$_POST['tel_perso'];
    $tel_pro=$_POST['tel_pro'];
    $pap=$_POST['pap'];
    $pap_tel=$_POST['pap_tel'];
    $pc=$_POST['pc'];
    $lien_p=$_POST['lien_p'];
    $formulaire_signe=$_POST['formulaire_signe'];
    
    //Insère les valeurs dans la table donnees administrative
    insertDPI("donneesadministratives (ipp,idScenario,adresse,tel_perso,tel_pro,pap,pap_tel,pc,lien_p,formulaire_signe)","(?,?,?,?,?,?,?,?,?,?)",array($ipp,$idscenario,$adresse,$tel_perso,$tel_pro,$pap,$pap_tel,$pc,$lien_p,$formulaire_signe),$db);

    //Sinère les valeurs dans la table donnees sociales
    insertDPI("donnees_sociales(ipp,idScenario,mesure_protection,suivi_assistant_sociale,mode_vie)","(?,?,?,?,?)",array($ipp,$idscenario,$_POST['mesure_protection'],$_POST['suivi_assistant_sociale'],$_POST['mode_vie']),$db);

    //Insère les valeurs dans la table donnees physiques et psychologiques
    insertDPI("donneesphysiquespsychologiques(ipp,idScenario,infos)","(?,?,?)",array($ipp,$idscenario,$_POST['infos']),$db);

    //Insère les valeurs dans la table information medicales
    insertDPI("informationsmedicale(ipp,idScenario,medecin_traitant,adresse,medecin_spe,medecin_referent)","(?,?,?,?,?,?)",array($ipp,$idscenario,$_POST['medecintraitent'],$_POST['adresse'],$_POST['medecinSpe'],$_POST['medecinReferent']),$db);

    //Insère les valeurs dans la table donnees medicales
    insertDPI("donneesmedicales(ipp,idScenario,allergies,antecedents,obstetricaux,medicaux,chirurgicaux)","(?,?,?,?,?,?,?)",array($ipp,$idscenario,$_POST['allergies'],$_POST['antecedents'],$_POST['obstericaux'],$_POST['medicaux'],$_POST['chirugicaux']),$db);

    //Insère les valeurs dans la table traitement domicile
    insertDPI("traitementdomicile(traitement,ipp,idScenario)","(?,?,?)",array($_POST['traitement'],$ipp,$idscenario),$db);

    //Insére les valeurs dans la table macricible d'entree
    insertDPI("macrocibleentree(ipp,idScenario,syntheseentree,hygienecorpo,habillage,toilette,locomotion,continence,repas)","(?,?,?,?,?,?,?,?,?)",array($ipp,$idscenario,$_POST['syntheseentree'],$_POST['hygienecorpo'],$_POST['habillage'],$_POST['toilette'],$_POST['locomotion'],$_POST['continence'],$_POST['repas']),$db);

    //Ajout de l'ipp dans le scenario

    echo("Fin des requêtes");

    header("Location: observation_medicales.php");
    
}?>
<?php else: ?>
<?php 
    $sql=$db->prepare("SELECT * FROM patient WHERE ipp=?");
    $sql->execute(array($_SESSION['ipp']));
    $patient = $sql->fetch();

    $sql1=$db->prepare("SELECT * FROM donneesadministratives WHERE ipp=?");
    $sql1->execute(array($_SESSION['ipp']));
    $donneesadministratives = $sql1->fetch();

    $sql2=$db->prepare("SELECT * FROM donnees_sociales WHERE ipp=?");
    $sql2->execute(array($_SESSION['ipp']));
    $donnees_sociales = $sql2->fetch();

    $sql3=$db->prepare("SELECT * FROM donneesphysiquespsychologiques WHERE ipp=?");
    $sql3->execute(array($_SESSION['ipp']));
    $donneesphysiquespsychologiques = $sql3->fetch();

    $sql4=$db->prepare("SELECT * FROM informationsmedicale WHERE ipp=?");
    $sql4->execute(array($_SESSION['ipp']));
    $informationsmedicale = $sql4->fetch();

    $sql5=$db->prepare("SELECT * FROM donneesmedicales WHERE ipp=?");
    $sql5->execute(array($_SESSION['ipp']));
    $donneesmedicales = $sql5->fetch();

    $sql6=$db->prepare("SELECT * FROM traitementdomicile WHERE ipp=?");
    $sql6->execute(array($_SESSION['ipp']));
    $traitementdomicile = $sql6->fetch();

    $sql7=$db->prepare("SELECT * FROM macrocibleentree WHERE ipp=?");
    $sql7->execute(array($_SESSION['ipp']));
    $macrocibleentree = $sql7->fetch();
?>
<form class="formulaire" method="POST">
    <div class="donnee perso">

        <h2>Personal Data</h2>
        <?php echo ("<p>Name : ". $patient['nom']."</p>"); ?>
        <?php echo ("<p> First Name : ". $patient['prenom']."</p>"); ?>
        <?php echo ("<p> Age : " .$patient['age']."</p>"); ?>
        <?php echo ("<p> Weight : " . $patient['poids']."</p>"); ?>
        <?php echo ("<p> Waist : " . $patient['taille']."</p>"); ?>
        <?php echo ("<p> Ipp : ". $patient['ipp']."</p>"); ?>
        <?php echo ("<p> Iep : ". $patient['iep']."</p>"); ?>
        <?php echo ("<p> Location of the Hospital : ".$patient['lieuHP']."<p>"); ?>
        <?php echo ("<p>Date of entry : ".$patient['dde']."</p>");?>
        <?php echo("<p>Release date : ".$patient['dds']."</p>");?>
        <?php echo("<p>Date of birth : ".$patient['ddn']."</p>");?>
    </div>

    <div class="donnee admin">
        <h2>Administrative data</h2>
        <?php echo ("<p>Adress : ". $donneesadministratives['adresse']."</p>"); ?>
        <?php echo ("<p> Personal phone : ". $donneesadministratives['tel_perso']."</p>"); ?>
        <?php echo ("<p> Professional person : ". $donneesadministratives['tel_pro']."</p>"); ?>
        <?php echo ("<p> Phone to notify : ". $donneesadministratives['pap']."</p>"); ?>
        <?php echo ("<p> Phone of the person to be notified : ". $donneesadministratives['pap_tel']."</p>"); ?>
        <?php echo ("<p> Trusted person : ". $donneesadministratives['pc']."</p>"); ?>
        <?php echo("<p> Family relationship : ".$donneesadministratives['lien_p']."</p>");?>
        <?php echo("<p> Signed form : ".$donneesadministratives['formulaire_signe']."</p>");?>
    </div>

    <div class="donnee sociale">
        <h2>Social data</h2>
        <?php echo ("<p> Protective measure : ". $donnees_sociales['mesure_protection']."</p>"); ?>
        <?php echo ("<p> Follow-up of the social worker : ". $donnees_sociales['suivi_assistant_sociale']."</p>"); ?>
        <?php echo("<p> Lifestyle : ".$donnees_sociales['mode_vie']."</p>");?>
    </div>

    <div class="donnee physique">
        <h2>Physical and Psychological Data</h2>
        <?php echo ("<p> Informations : ". $donneesphysiquespsychologiques['infos']."</p>"); ?>
    </div>

    <div class="donnee medicale">
        <h2>Medical Information</h2>
        <?php echo ("<p> Attending physician : ". $informationsmedicale['medecin_traitant']."</p>"); ?>
        <?php echo ("<p> Adress : " .$informationsmedicale['adresse']."</p>"); ?>
        <?php echo ("<p> Specialized physician : ". $informationsmedicale['medecin_spe']."</p>"); ?>
        <?php echo ("<p> Referring physician : ". $informationsmedicale['medecin_referent']."</p>"); ?>
    </div>

    <div class="donnee medicale2">
        <h2>Medical Data</h2>
        <?php echo ("<p> Allergy : ". $donneesmedicales['allergies']."</p>"); ?>
        <?php echo ("<p> Background : ". $donneesmedicales['antecedents']."</p>"); ?>
        <?php echo ("<p> Obstericals : ". $donneesmedicales['obstetricaux']."</p>"); ?>
        <?php echo ("<p> Medical : ". $donneesmedicales['medicaux']."</p>"); ?>
        <?php echo ("<p> Surgical : ". $donneesmedicales['chirurgicaux']."</p>"); ?>
    </div>

    <div class="donnee domicile">
        <h2>Home treatments</h2>
        <?php echo ("<p> Treatment : ". $traitementdomicile['traitement']."</p>"); ?>
    </div>

    <div class="donnee dentree">
        <h2>Input information</h2>
        <?php echo ("<p> Synthesis : ". $macrocibleentree['syntheseentree']."</p>"); ?>
        <?php echo ("<p> Personal hygiene : ". $macrocibleentree['hygienecorpo']."</p>"); ?>
        <?php echo ("<p> Dressing : ". $macrocibleentree['habillage']."</p>"); ?>
        <?php echo ("<p> Toilet : ". $macrocibleentree['toilette']."</p>"); ?>
        <?php echo ("<p> Locomotion : ". $macrocibleentree['locomotion']."</p>"); ?>
        <?php echo ("<p> Continence : ". $macrocibleentree['continence']."</p>"); ?>
        <?php echo ("<p> Meal : ". $macrocibleentree['repas']."</p>"); ?>
    </div>
    <input type="submit" name="valider" value="Valider" class="donnee bouton"> 
</form>
<?php
if(isset($_POST['valider'])){

    header("Location: observation_medicales.php");
    
} endif;
?>
</body>
</html>