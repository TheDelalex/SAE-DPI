<?php

// Inclure les fonctions
require_once("../Model/connexion_DB.php");
require_once("../Model/macrocible.php");
require_once("../Controler/macrocible.php");

ob_start();

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <title>Macrocible</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../View/CSS/macrocible.css">
    <script defer src="../View/macrocible.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.0/jquery.min.js"></script>
</head>
<body>


<?php include("../View/Banniere.html") ?>
<div class="drapeau">
		<ul>
			<li><a href="../Controler/macrocible_anglais.php" title="Mail"><img src="../View/uk.png" alt="Flag United Kingdom"></a></li>
			<li><a href="../Controler/macrocible.php" title="Messagerie"><img src="../View/fr.png" alt="Drapeau Francais"></a></li>
		</ul>
	</div>
<h1>Création de DPI</h1>
<?php if( $_SESSION['visu'] == "off"): ?>
    <div class="container">
<form class="formulaire" method="POST">
    <div class="donnee perso">
        <h2>Données Personnelles</h2>
        <p>Nom de famille du patient : <br><input type="text" name="nom" id="nom"></p>
        <p>Prénom(s) du patient : <br><input type="text" name="prenom" id="prenom"></p>
        <p>Age du patient :<br> <input type="text" name="age" id="age"></p>
        <p>Poids du patient :<br> <input type="text" name="poids" id="poids"></p>
        <p>Taille du patient :<br> <input type="text" name="taille" id="taille"></p>
        <p>IPP du patient :<br> <input type="text" name="ipp" id="ipp"></p>
        <p>IEP du patient :<br> <input type="text" name="iep" id="iep"></p>
        <p>Hopital où réside le patient : <br><input type="text" name="lieuHP" id="lieuHP"></p>
        <p>Date d'entrée : <br><input placeholder="Date d'entrée" type="date" name="dde" id="dde"></p>
        <p>Date de sortie : <br><input type="date" name="dds" id="dds"></p>
        <p>Date de naissance : <br><input type="date" name="ddn" id="ddn"></p>
    </div>

    <div class="donnee admin">
        <h2>Données Administratives</h2>
        <p>Adresse du patient : <br><input type="text" name="adresse" id="adresse"></p>
        <p>Téléphone portable du patient : <br><input type="text" name="tel_perso" id="tel_perso"></p>
        <p>Téléphone professionnel du patient (sinon non) : <br><input type="text" name="tel_pro" id="tel_pro"></p>
        <p>Personne à prévenir en cas d'urgence lié au patient : <br><input type="text" name="pap" id="pap"></p>
        <p>Numéro de téléphone de la personne a prévenir : <br><input type="text" name="pap_tel" id="pap_tel"></p>
        <p>Personne a prévenir : <br><input type="text" name="pc" id="pc"></p>
        <p>Lien de parenté : <br><input type="text" name="lien_p" id="lien_p"></p>
        <p>Formulaire signé : <br><input type="boolean" name="formulaire_signe" id="formulaire_signe"></p>
    </div>

    <div class="donnee dentree">
        <h2>Informations d'entrées</h2>
        <p>Synthèse associé au patient : <br><input type="text" name="syntheseentree" id="syntheseentree"></p>
        <p>Hygiène corporelle du patient : <br><input type="text" name="hygienecorpo" id="hygienecorpo"></p>
        <p>Habillage du patient : <br><input type="text" name="habillage" id="habillage"></p>
        <p>Toilette du patient : <br><input type="text" name="toilette" id="toilette"></p>
        <p>Moyen de transport du patient : <br><input type="text" name="locomotion" id="locomotion"></p>
        <p>Continence du patient : <br><input type="text" name="continence" id="continence"></p>
        <p>Repas du patient : <br><input type="text" name="repas" id="repas"></p>
    </div>

    <div class="donnee medicale2">
        <h2>Données Médicale</h2>
        <p>Allergies du patient : <br><input type="text" name="allergies" id="allergies"></p>
        <p>Antécédents du patient : <br><input type="text" name="antecedents" id="antecedents"></p>
        <p>Soins obstericaux du patient : <br><input type="text" name="obstericaux" id="obstericaux"></p>
        <p>Informations médicaux du patient : <br><input type="text" name="medicaux" id="medicaux"></p>
        <p>Information chirugicaux du patient : <br><input type="text" name="chirugicaux" id="chirurgicaux"></p>
    </div>

    <div class="donnee medicale">
        <h2>Informations Médicales</h2>
        <p>Medecin traitant du patient : <br><input type="text" name="medecintraitent" id="medecintraitent"></p>
        <p>Adresse du médecin traitant : <br><input type="text" name="adresse" id="adresse2"></p>
        <p>Médecin spécialisé du patient : <br><input type="text" name="medecinSpe" id="medecinSpe"></p>
        <p>Médecin référent du patient : <br><input type="text" name="medecinReferent" id="medecinReferent"></p>
    </div>

    <div class="donnee sociale">
        <h2>Données Sociales</h2>
        <p>Mesure de protection : <br><input type="text" name="mesure_protection" id="mesure_protection"></p>
        <p>Suivi assistant sociale : <br><input type="text" name="suivi_assistant_sociale" id="suivi_assistant_sociale"></p>
        <p>Mode de vie : <br><input type="text" name="mode_vie" id="mode_vie"></p>
    </div>

    <div class="donnee physique">
        <h2>Données Physique et Psychologique</h2>
        <p>Information du patient : <br><input type="text" name="infos" id="infos"></p>
    </div>

    <div class="donnee domicile">
        <h2>Traitements à domicile</h2>
        <p>Traitement à domicile du patient : <br><input type="text" name="traitement" id="traitement"></p>
    </div>
    </div>

    <input type="submit" name="valider" value="Créer le DPI" class="donnee bouton">
</form>
<?php
$idscenario=$_SESSION['idScenario'];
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
} endif ;
?>


</body>
</html>
