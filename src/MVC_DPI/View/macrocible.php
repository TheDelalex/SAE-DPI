<?php
/**
 * Permet aux utilisateurs de se connecter à leur compte
 * 
 * PHP version 8
 * 
 * @version 1.0
 * @author Thomas Sandra <thomas.sandra@uphf.fr>
 * @author Alexandre Delloue <alexandre.delloue@uphf.fr>
 */

// Inclure les fonctions
require_once("../Model/connexion_DB.php");
require_once("../Model/macrocible.php");
require_once("../Controler/macrocible.php");

ob_start();

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <title>Page de connexion</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../View/CSS/macrocible.css">

</head>
<body>


<?php include("../View/Banniere.html") ?>
<div class="drapeau">
		<ul>
			<li><a href="../back/macrocible_anglais.php" title="Mail"><img src="../View/uk.png" alt="Flag United Kingdom"></a></li>
			<li><a href="../back/macrocible.php" title="Messagerie"><img src="../View/fr.png" alt="Drapeau Francais"></a></li>
		</ul>
	</div>
<h1>Création de DPI</h1>
<?php if( $_SESSION['visu'] == "off"): ?>
    <div class="container">
<form class="formulaire" method="POST">
    <div class="donnee perso">
        <h2>Données Personnelles</h2>
        <p>Nom de famille du patient : <input type="text" name="nom"></p>
        <p>Prénom(s) du patient : <input type="text" name="prenom"></p>
        <p>Age du patient : <input type="text" name="age"></p>
        <p>Poids du patient : <input type="text" name="poids"></p>
        <p>Taille du patient : <input type="text" name="taille"></p>
        <p>IPP du patient : <input type="text" name="ipp"></p>
        <p>IEP du patient : <input type="text" name="iep"></p>
        <p>Hopital où réside le patient : <input type="text" name="lieuHP"></p>
        <p>Date d'entrée : <input placeholder="Date d'entrée" type="date" name="dde"></p>
        <p>Date de sortie : <input type="date" name="dds"></p>
        <p>Date de naissance : <input type="date" name="ddn"></p>
    </div>

    <div class="donnee admin">
        <h2>Données Administratives</h2>
        <p>Adresse du patient : <input type="text" name="adresse"></p>
        <p>Téléphone portable du patient : <input type="text" name="tel_perso"></p>
        <p>Téléphone professionnel du patient (sinon non) : <input type="text" name="tel_pro"></p>
        <p>Personne à prévenir en cas d'urgence lié au patient : <input type="text" name="pap"></p>
        <p>Numéro de téléphone de la personne a prévenir : <input type="text" name="pap_tel"></p>
        <p>Personne a prévenir : <input type="text" name="pc"></p>
        <p>Lien de parenté : <input type="text" name="lien_p"></p>
        <p>Formulaire signé : <input type="boolean" name="formulaire_signe"></p>
    </div>

    <div class="donnee dentree">
        <h2>Informations d'entrées</h2>
        <p>Synthèse associé au patient : <input type="text" name="syntheseentree"></p>
        <p>Hygiène corporelle du patient : <input type="text" name="hygienecorpo"></p>
        <p>Habillage du patient : <input type="text" name="habillage"></p>
        <p>Toilette du patient : <input type="text" name="toilette"></p>
        <p>Moyen de transport du patient : <input type="text" name="locomotion"></p>
        <p>Continence du patient : <input type="text" name="continence"></p>
        <p>Repas du patient : <input type="text" name="repas"></p>
    </div>

    <div class="donnee medicale2">
        <h2>Données Médicale</h2>
        <p>Allergies du patient : <input type="text" name="allergies"></p>
        <p>Antécédents du patient : <input type="text" name="antecedents"></p>
        <p>Soins obstericaux du patient : <input type="text" name="obstericaux"></p>
        <p>Informations médicaux du patient : <input type="text" name="medicaux"></p>
        <p>Information chirugicaux du patient : <input type="text" name="chirugicaux"></p>
    </div>

    <div class="donnee medicale">
        <h2>Informations Médicales</h2>
        <p>Medecin traitant du patient : <input type="text" name="medecintraitent"></p>
        <p>Adresse du médecin traitant : <input type="text" name="adresse"></p>
        <p>Médecin spécialisé du patient : <input type="text" name="medecinSpe"></p>
        <p>Médecin référent du patient : <input type="text" name="medecinReferent"></p>
    </div>

    <div class="donnee sociale">
        <h2>Données Sociales</h2>
        <p>Mesure de protection : <input type="text" name="mesure_protection"></p>
        <p>Suivi assistant sociale : <input type="text" name="suivi_assistant_sociale"></p>
        <p>Mode de vie : <input type="text" name="mode_vie"></p>
    </div>

    <div class="donnee physique">
        <h2>Données Physique et Psychologique</h2>
        <p>Information du patient : <input type="text" name="infos"></p>
    </div>

    <div class="donnee domicile">
        <h2>Traitements à domicile</h2>
        <p>Traitement à domicile du patient : <input type="text" name="traitement"></p>
    </div>
    </div>

    <input type="submit" name="valider" value="Créer le DPI" class="donnee bouton">
</form>
<?php
$idscenario=$_SESSION['idScenario'];
echo $_SESSION['idScenario'];
if(isset($_POST['valider'])){
    //insert les données dans la table patient 
    insertDPIMacrocible($_POST['ipp'], $_POST['nom'], $_POST['prenom'], $_POST['ddn'], $_POST['poids'], $_POST['age'], $_POST['taille'], $_POST['iep'], $_POST['dde'], $_POST['dds'], $_POST['lieuHP'], $db);


    //insert dans la table log lors de la création du DPI
    insertLogMacrocible($db);

    //insert les données dans la table donneesadministratives
    insertDPIDonneesAdministratives($_SESSION['idScenario'], $_SESSION['ipp'], $_POST['adresse'], $_POST['tel_perso'], $_POST['tel_pro'], $_POST['pap'], $_POST['pap_tel'], $_POST['pc'], $_POST['lien_p'], $_POST['formulaire_signe'], $db);

    //Sinère les valeurs dans la table donnees_sociales
    insertDPIDonnees_sociales($_SESSION['idScenario'], $_SESSION['ipp'], $_POST['mesure_protection'],$_POST['suivi_assistant_sociale'],$_POST['mode_vie'], $db);


    //Insère les valeurs dans la table donnees physiques et psychologiques
    insertDPI("donneesphysiquespsychologiques(ipp,idScenario,infos)","(?,?,?)",array($_SESSION['ipp'],$_SESSION['idScenario'],$_POST['infos']),$db);

    //Insère les valeurs dans la table information medicales
    insertDPI("informationsmedicale(ipp,idScenario,medecin_traitant,adresse,medecin_spe,medecin_referent)","(?,?,?,?,?,?)",array($_SESSION['ipp'],$_SESSION['idScenario'],$_POST['medecintraitent'],$_POST['adresse'],$_POST['medecinSpe'],$_POST['medecinReferent']),$db);

    //Insère les valeurs dans la table donnees medicales
    insertDPI("donneesmedicales(ipp,idScenario,allergies,antecedents,obstetricaux,medicaux,chirurgicaux)","(?,?,?,?,?,?,?)",array($_SESSION['ipp'],$_SESSION['idScenario'],$_POST['allergies'],$_POST['antecedents'],$_POST['obstericaux'],$_POST['medicaux'],$_POST['chirugicaux']),$db);

    //Insère les valeurs dans la table traitement domicile
    insertDPI("traitementdomicile(traitement,ipp,idScenario)","(?,?,?)",array($_POST['traitement'],$_SESSION['ipp'],$_SESSION['idScenario']),$db);

    //Insére les valeurs dans la table macricible d'entree
    insertDPI("macrocibleentree(ipp,idScenario,syntheseentree,hygienecorpo,habillage,toilette,locomotion,continence,repas)","(?,?,?,?,?,?,?,?,?)",array($_SESSION['ipp'],$_SESSION['idScenario'],$_POST['syntheseentree'],$_POST['hygienecorpo'],$_POST['habillage'],$_POST['toilette'],$_POST['locomotion'],$_POST['continence'],$_POST['repas']),$db);

    //Ajout de l'ipp dans le scenario

    echo("Fin des requêtes");

    header("Location: observation_medicales.php");
    
}?>
<?php else: ?>
<?php 
    $patient = selectDPIPatientMacrocible($db);

    $donneesadministratives = selectDPIDonneesadministrativesMacrocible($db);

    $donnees_sociales = selectDPIdonnees_socialesMacrocible($db);

    $donneesphysiquespsychologiques = selectDPIdonneesphysiquespsychologiquesMacrocible($db);

    $informationsmedicale = selectDPIinformationsmedicaleMacroible($db);

    $donneesmedicales = selectDPIdonneesmedicalesMacroible($db);

    $traitementdomicile = selectDPItraitementdomicileMacroible($db);

    $macrocibleentree = selectDPImacrocibleentreeMacrocible($db);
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
