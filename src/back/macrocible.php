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
<?php include("../visu/Banniere.html") ?>
<div class="drapeau">
		<ul>
			<li><a href="../back/macrocible_anglais.php" title="Mail"><img src="../visu/uk.png" alt="Flag United Kingdom"></a></li>
			<li><a href="../back/macrocible.php" title="Messagerie"><img src="../visu/fr.png" alt="Drapeau Francais"></a></li>
		</ul>
	</div>
<h1>Création de DPI</h1>
<?php if( $_SESSION['visu'] == "off"): ?>
<form class="formulaire" method="POST">
    <div class="donnee perso">
        <h2>Données Personnelles</h2>
        <input type="text" name="nom" placeholder="nom">
        <input type="text" name="prenom" placeholder="prenom">
        <input type="text" name="age" placeholder="age">
        <input type="text" name="poids" placeholder="poids">
        <input type="text" name="taille" placeholder="taille">
        <input type="text" name="ipp" placeholder="ipp">
        <input type="text" name="iep" placeholder="iep">
        <input type="text" name="lieuHP" placeholder="Lieu Hopital">
        <p>Date d'entrée</p><input type="date" name="dde" placeholder="date d'entrer">
        <p>Date de sortie</p><input type="date" name="dds" placeholder="date de sortie">
        <p>Date de naissance</p><input type="date" name="ddn" placeholder="date de naissance">
    </div>

    <div class="donnee sociale">
        <h2>Données Sociales</h2>
        <input type="text" name="mesure_protection" placeholder="mesure de protection">
        <p>Suivi assistant sociale : </p><input type="text" name="suivi_assistant_sociale">
        <p>Mode de vie : </p><input type="text" name="mode_vie">
    </div>

    <div class="donnee physique">
        <h2>Données Physique et Psychologique</h2>
        <input type="text" name="infos" placeholder="informations">
    </div>

    <div class="donnee medicale">
        <h2>Informations Médicales</h2>
        <input type="text" name="medecintraitent" placeholder="medecin traitant">
        <input type="text" name="adresse" placeholder="adresse">
        <input type="text" name="medecinSpe" placeholder="Médecin spécialisé">
        <input type="text" name="medecinReferent" placeholder="Médecin référent">
    </div>

    <div class="donnee medicale2">
        <h2>Données Médicale</h2>
        <input type="text" name="allergies" placeholder="allergie">
        <input type="text" name="antecedents" placeholder="antecedents">
        <input type="text" name="obstericaux" placeholder="obstericaux">
        <input type="text" name="medicaux" placeholder="Médicaux">
        <input type="text" name="chirugicaux" placeholder="Chirugicaux">
    </div>

    <div class="donnee domicile">
        <h2>Traitements à domicile</h2>
        <input type="text" name="traitement" placeholder="Traitement">
    </div>

    <div class="donnee dentree">
        <h2>Informations d'entrées</h2>
        <input type="text" name="syntheseentree" placeholder="Synthèse">
        <input type="text" name="hygienecorpo" placeholder="Hygiène corporelle">
        <input type="text" name="habillage" placeholder="habillage">
        <input type="text" name="toilette" placeholder="toilette">
        <input type="text" name="locomotion" placeholder="locomotion">
        <input type="text" name="continence" placeholder="continence">
        <input type="text" name="repas" placeholder="repas">
    </div>

    <div class="donnee admin">
        <h2>Données Administratives</h2>
        <input type="text" name="adresse" placeholder="adresse">
        <input type="text" name="tel_perso" placeholder="téléphone personnel">
        <input type="text" name="tel_pro" placeholder="téléphone professionnel">
        <input type="text" name="pap" placeholder="Personne à prévenir">
        <p>Numéro de téléphone de la personne a prévenir : </p> <input type="text" name="pap_tel" placeholder="Numéro de téléphone">
        <p>Personne a prévenir : </p> <input type="text" name="pc" placeholder="nom prénom">
        <p>Lien de parenté : </p><input type="text" name="lien_p" placeholder="Lien de parenté">
        <p>Formulaire signé : </p><input type="boolean" name="formulaire_signe" placeholder="formulaire signé">
    </div>

    
    <input type="submit" name="valider" value="Valider" class="donnee bouton">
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

        <h2>Données Personnelles</h2>
        <?php echo ("<p>Nom : ". $patient['nom']."</p>"); ?>
        <?php echo ("<p> Prénom : ". $patient['prenom']."</p>"); ?>
        <?php echo ("<p> Age : " .$patient['age']."</p>"); ?>
        <?php echo ("<p> Poids : " . $patient['poids']."</p>"); ?>
        <?php echo ("<p> Taille : " . $patient['taille']."</p>"); ?>
        <?php echo ("<p> Ipp : ". $patient['ipp']."</p>"); ?>
        <?php echo ("<p> Iep : ". $patient['iep']."</p>"); ?>
        <?php echo ("<p> Lieu de l'Hopital : ".$patient['lieuHP']."<p>"); ?>
        <?php echo ("<p>Date dentrée : ".$patient['dde']."</p>");?>
        <?php echo("<p>Date de sortie : ".$patient['dds']."</p>");?>
        <?php echo("<p>Date de naissance : ".$patient['ddn']."</p>");?>
    </div>

    <div class="donnee admin">
        <h2>Données Administratives</h2>
        <?php echo ("<p>Adresse : ". $donneesadministratives['adresse']."</p>"); ?>
        <?php echo ("<p> Téléphone personnel : ". $donneesadministratives['tel_perso']."</p>"); ?>
        <?php echo ("<p> Personne professionnel : ". $donneesadministratives['tel_pro']."</p>"); ?>
        <?php echo ("<p> Téléphone à prévenir : ". $donneesadministratives['pap']."</p>"); ?>
        <?php echo ("<p> Téléphone de la personne à prévenir : ". $donneesadministratives['pap_tel']."</p>"); ?>
        <?php echo ("<p> Personne de confiance : ". $donneesadministratives['pc']."</p>"); ?>
        <?php echo("<p> Lien de parenté : ".$donneesadministratives['lien_p']."</p>");?>
        <?php echo("<p> Formulaire signé : ".$donneesadministratives['formulaire_signe']."</p>");?>
    </div>

    <div class="donnee sociale">
        <h2>Données Sociales</h2>
        <?php echo ("<p> Mesure de protection : ". $donnees_sociales['mesure_protection']."</p>"); ?>
        <?php echo ("<p> Suivi de l'assistante sociale : ". $donnees_sociales['suivi_assistant_sociale']."</p>"); ?>
        <?php echo("<p> Mode de vie : ".$donnees_sociales['mode_vie']."</p>");?>
    </div>

    <div class="donnee physique">
        <h2>Données Physique et Psychologique</h2>
        <?php echo ("<p> Informations : ". $donneesphysiquespsychologiques['infos']."</p>"); ?>
    </div>

    <div class="donnee medicale">
        <h2>Informations Médicales</h2>
        <?php echo ("<p> Médecin traitant : ". $informationsmedicale['medecin_traitant']."</p>"); ?>
        <?php echo ("<p> Adresse : " .$informationsmedicale['adresse']."</p>"); ?>
        <?php echo ("<p> Médecin spécialisé : ". $informationsmedicale['medecin_spe']."</p>"); ?>
        <?php echo ("<p> Médecin Référent : ". $informationsmedicale['medecin_referent']."</p>"); ?>
    </div>

    <div class="donnee medicale2">
        <h2>Données Médicales</h2>
        <?php echo ("<p> Allergies : ". $donneesmedicales['allergies']."</p>"); ?>
        <?php echo ("<p> Antécédents : ". $donneesmedicales['antecedents']."</p>"); ?>
        <?php echo ("<p> Obstétricaux : ". $donneesmedicales['obstetricaux']."</p>"); ?>
        <?php echo ("<p> Médicaux : ". $donneesmedicales['medicaux']."</p>"); ?>
        <?php echo ("<p> Chirurgicaux : ". $donneesmedicales['chirurgicaux']."</p>"); ?>
    </div>

    <div class="donnee domicile">
        <h2>Traitements à domicile</h2>
        <?php echo ("<p> Traitement : ". $traitementdomicile['traitement']."</p>"); ?>
    </div>

    <div class="donnee dentree">
        <h2>Informations d'entrées</h2>
        <?php echo ("<p> Synthèse : ". $macrocibleentree['syntheseentree']."</p>"); ?>
        <?php echo ("<p> Hygiène corporelle : ". $macrocibleentree['hygienecorpo']."</p>"); ?>
        <?php echo ("<p> Habillage : ". $macrocibleentree['habillage']."</p>"); ?>
        <?php echo ("<p> Toilette : ". $macrocibleentree['toilette']."</p>"); ?>
        <?php echo ("<p> Locomotion : ". $macrocibleentree['locomotion']."</p>"); ?>
        <?php echo ("<p> Continence : ". $macrocibleentree['continence']."</p>"); ?>
        <?php echo ("<p> Repas : ". $macrocibleentree['repas']."</p>"); ?>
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