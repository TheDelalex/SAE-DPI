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
	<link rel="stylesheet" href="macrocible.css">
</head>
<body>
<?php include("BanniereDPI.html")?>
<h1>Création de DPI</h1>
<form class="formulaire" method="POST">
    <div class="donnee perso">
        <h2>Données Personnel</h2>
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

    <div class="donnee admin">
        <h2>Données Administratif</h2>
        <input type="text" name="adresse" placeholder="adresse">
        <input type="text" name="tel_perso" placeholder="téléphone personnel">
        <input type="text" name="tel_pro" placeholder="téléphone professionnel">
        <input type="text" name="pap" placeholder="Personne à prévenir">
        <p>Numéro de téléphone de la personne a prévenir : </p> <input type="text" name="pap_tel" placeholder="Numéro de téléphone">
        <p>Personne a prévenir : </p> <input type="text" name="pc" placeholder="nom prénom">
        <p>Lien de parenté : </p><input type="text" name="lien_p" placeholder="Lien de parenté">
        <p>Formulaire signé : </p><input type="boolean" name="formulaire_signe" placeholder="formulaire signé">
    </div>

    <div class="donnee sociale">
        <h2>Données Sociale</h2>
        <input type="text" name="mesure_protection" placeholder="mesure de protection">
        <p>Suivi assistant sociale : </p><input type="text" name="suivi_assistant_sociale">
        <p>Mode de vie : </p><input type="text" name="mode_vie">
    </div>

    <div class="donnee physique">
        <h2>Données Physique et Psychologique</h2>
        <input type="text" name="infos" placeholder="informations">
    </div>

    <div class="donnee medicale">
        <h2>Information Médicale</h2>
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
        <h2>Traitement à domicile</h2>
        <input type="text" name="traitement" placeholder="Traitement">
    </div>

    <div class="donnee dentree">
        <h2>Information d'entrée</h2>
        <input type="text" name="syntheseentree" placeholder="Sythèse">
        <input type="text" name="hygienecorpo" placeholder="Hygiène corporelle">
        <input type="text" name="habillage" placeholder="habillage">
        <input type="text" name="toilette" placeholder="toilette">
        <input type="text" name="locomotion" placeholder="locomotion">
        <input type="text" name="continence" placeholder="continence">
        <input type="text" name="repas" placeholder="repas">
    </div>
    <input type="submit" name="valider" value="Valider" class="donnee bouton">
</form>


</body>

<?php
if(isset($_POST['valider'])){
    $idscenario=selectMaxIdscenar($db);
    //valeur pour insérer dans la table patient
    $ipp=$_POST['ipp'];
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

    $sql=$db->prepare("UPDATE simulation SET ipp=? WHERE idScenario=?");
    $sql->execute(array($ipp,$idscenario));

    header("Location: observation_medicales.php");
    
}
?>

</html>