<?php
/**
 * Enfant de diagrammeSoins.php, permet de modifier une colonne du tableau
 * 
 * PHP version 8
 * 
 * @author Thomas Sandra <thomas.sandra@uphf.fr>
 * @author Alexandre Delloue <alexandre.delloue@uphf.fr>
 * @version 1.1
 */
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="UTF-8">
	<title>Diagramme de soins</title>
	<link rel="stylesheet" href="../visu/diagrammeSoins.css">
</head>
<body>

<?php include('visu/Banniere.html');
require('functions.php');
error_reporting(E_ALL);
ini_set("display_errors", 1);
if($_SESSION['role'] == 2) {
	$selectSoins = $db->prepare("SELECT * FROM diagrammesoins WHERE id = ?");
} else {
	$selectSoins = $db->prepare("SELECT * FROM diagrammesimu WHERE id = ?");
}
$selectSoins->execute(array($_SESSION['idSoins']));
$soins = $selectSoins->fetch();
?>
<div class="modif_col">
	<form class="modif_form" method="POST">
		<input type="text" placeholder="TA" name="TA" <?php echo $soins['TA'] == null ? "" : "value = ".$soins['TA']; ?> /><br>
		<input type="text" placeholder="Pls" name="Pls" <?php echo $soins['Pls'] == null ? "" : "value = ".$soins['Pls']; ?> /><br>
		<input type="text" placeholder="ECG" name="ECG" <?php echo $soins['ECG'] == null ? "" : "value = ".$soins['ECG']; ?> /><br>
		<input type="text" placeholder="SaO2" name="SaO2" <?php echo $soins['SaO2'] == null ? "" : "value = ".$soins['SaO2']; ?> /><br>
		<input type="text" placeholder="FR" name="FR" <?php echo $soins['FR'] == null ? "" : "value = ".$soins['FR']; ?> /><br>
		<input type="text" placeholder="O2" name="O2" <?php echo $soins['O2'] == null ? "" : "value = ".$soins['O2']; ?> /><br>
		<input type="text" placeholder="T°C" name="TC" <?php echo $soins['T_C'] == null ? "" : "value = ".$soins['T_C']; ?> /><br>
		<input type="text" placeholder="Glasgow" name="Glasgow" <?php echo $soins['Glasgow'] == null ? "" : "value = ".$soins['Glasgow']; ?> /><br>
		<input type="text" placeholder="EVA" name="EVA" <?php echo $soins['EVA'] == null ? "" : "value = ".$soins['EVA']; ?> /><br>
		<input type="text" placeholder="Algoplus" name="Algoplus" <?php echo $soins['Algoplus'] == null ? "" : "value = ".$soins['Algoplus']; ?> /><br>
		<input type="text" placeholder="Cathéter veineux périphérique" name="CVP" <?php echo $soins['CatheterVeineuxPeriph'] == null ? "" : "value = ".$soins['CatheterVeineuxPeriph']; ?> /><br>
		<input type="text" placeholder="Surveillance perfusion" name="SP" <?php echo $soins['SurveillancePerfusion'] == null ? "" : "value = ".$soins['SurveillancePerfusion']; ?> /><br>
		<input type="text" placeholder="Pansement" name="Pansement" <?php echo $soins['Pansement'] == null ? "" : "value = ".$soins['Pansement']; ?> /><br>
		<input type="text" placeholder="Sondage urinaire" name="SU" <?php echo $soins['SondageUrinaire'] == null ? "" : "value = ".$soins['SondageUrinaire']; ?> /><br>
		<input type="text" placeholder="Surveillance glycémique (en g/l)" name="SG" <?php echo $soins['SurveillanceGlycemique'] == null ? "" : "value = ".$soins['SurveillanceGlycemique']; ?> /><br>
		<input type="text" placeholder="Bas de contention" name="BDC" <?php echo $soins['BasDeContention'] == null ? "" : "value = ".$soins['BasDeContention']; ?> /><br>
		<input type="text" placeholder="Autre" name="Autre" <?php echo $soins['Autre'] == null ? "" : "value = ".$soins['Autre']; ?> /><br>
		<input type="text" placeholder="Selles" name="Selles" <?php echo $soins['Selles'] == null ? "" : "value = ".$soins['Selles']; ?> /><br>
		<input type="text" placeholder="Gaz" name="Gaz" <?php echo $soins['Gaz'] == null ? "" : "value = ".$soins['Gaz']; ?> /><br>
		<input type="text" placeholder="Urines" name="Urines" <?php echo $soins['Urines'] == null ? "" : "value = ".$soins['Urines']; ?> /><br>
		<input type="text" placeholder="Toilette lavabo/lit - partielle/complète" name="TLL" <?php echo $soins['ToiletteLavaboLit_P_C'] == null ? "" : "value = ".$soins['ToiletteLavaboLit_P_C']; ?> /><br>
		<input type="text" placeholder="Douche" name="Douche" <?php echo $soins['Douche'] == null ? "" : "value = ".$soins['Douche']; ?> /><br>
		<input type="text" placeholder="Bain" name="Bain" <?php echo $soins['Bain'] == null ? "" : "value = ".$soins['Bain']; ?> /><br>
		<input type="text" placeholder="Refection de lit partielle/complète" name="RL" <?php echo $soins['RefectionLit_P_C'] == null ? "" : "value = ".$soins['RefectionLit_P_C']; ?> /><br>
		<input type="text" placeholder="Change partiel/complet" name="Change" <?php echo $soins['Change_P_C'] == null ? "" : "value = ".$soins['Change_P_C']; ?> /><br>
		<input type="text" placeholder="Soin de bouche" name="SB" <?php echo $soins['SoinBouche'] == null ? "" : "value = ".$soins['SoinBouche']; ?> /><br>
		<input type="text" placeholder="Prévention d'escarre" name="PE" <?php echo $soins['PreventionEscarre'] == null ? "" : "value = ".$soins['PreventionEscarre']; ?> /><br>
		<input type="text" placeholder="Changement de position" name="CP" <?php echo $soins['ChangementPosition'] == null ? "" : "value = ".$soins['ChangementPosition']; ?> /><br>
		<input type="text" placeholder="Matelas à air" name="Matelas" <?php echo $soins['Matelas'] == null ? "" : "value = ".$soins['Matelas']; ?> /><br>
		<input type="text" placeholder="A jeun" name="AJ" <?php echo $soins['AJeun'] == null ? "" : "value = ".$soins['AJeun']; ?> /><br>
		<input type="text" placeholder="Surveillance hydratation" name="SH" <?php echo $soins['SurveillanceHydratation'] == null ? "" : "value = ".$soins['SurveillanceHydratation']; ?> /><br>
		<input type="text" placeholder="Surveillance alimentation" name="SA" <?php echo $soins['SurveillanceAlimentation'] == null ? "" : "value = ".$soins['SurveillanceAlimentation']; ?> /><br>
		<input type="text" placeholder="Régime" name="Régime" <?php echo $soins['Regime'] == null ? "" : "value = ".$soins['Regime']; ?> /><br>
		<input type="text" placeholder="Aide au repas partielle/complète" name="AR" <?php echo $soins['AideRepas'] == null ? "" : "value = ".$soins['AideRepas']; ?> /><br>
		<input type="text" placeholder="Aide à la marche partielle/complète" name="AM" <?php echo $soins['AideMarche'] == null ? "" : "value = ".$soins['AideMarche']; ?> /><br>
		<input type="text" placeholder="Aide au lever" name="AL" <?php echo $soins['AideLever'] == null ? "" : "value = ".$soins['AideLever']; ?> /><br>
		<input type="text" placeholder="Aide au coucher" name="AC" <?php echo $soins['AideCoucher'] == null ? "" : "value = ".$soins['AideCoucher']; ?> /><br>
		<input type="text" placeholder="Mise au fauteuil" name="MF" <?php echo $soins['MiseAuFeuteuil'] == null ? "" : "value = ".$soins['MiseAuFeuteuil']; ?> /><br>
		<input type="text" placeholder="Barrière de lit prescrite partielle/totale" name="BLP" <?php echo $soins['BarriereLit_P_T'] == null ? "" : "value = ".$soins['BarriereLit_P_T']; ?> /><br>
		<input type="text" placeholder="Barrière de lit de confort" name="BLC" <?php echo $soins['BarriereLitConfort'] == null ? "" : "value = ".$soins['BarriereLitConfort']; ?> /><br>
		<input type="text" placeholder="Surveillance contention" name="SC" <?php echo $soins['SurveillanceContention'] == null ? "" : "value = ".$soins['SurveillanceContention']; ?> /><br>
		<input type="text" placeholder="Accueil / Information" name="AI" <?php echo $soins['AccueilInformation'] == null ? "" : "value = ".$soins['AccueilInformation']; ?> /><br>
		<input type="text" placeholder="Entretien infirmier" name="EI" <?php echo $soins['EntretienInfirmier'] == null ? "" : "value = ".$soins['EntretienInfirmier']; ?> /><br>
		<input type="text" placeholder="Toucher massage" name="TM" <?php echo $soins['ToucherMassage'] == null ? "" : "value = ".$soins['ToucherMassage']; ?> /><br>
		<input type="text" placeholder="INITIALES" name="INITIALES" <?php echo $soins['Initiales'] == null ? "" : "value = ".$soins['Initiales']; ?> /><br>
		<input class="bouton"type="submit" name="submit" value="Enregistrer valeurs" />
	</form>
</div>

<?php if(isset($_POST['submit'])) {
	/* insertion des données dans la base de données en fonctions de si elles sont déjà dedans ou pas */
	if($_SESSION['role'] == 2) {
		$updateValues = $db->prepare("UPDATE diagrammesoins SET TA = ?, Pls = ?, ECG = ?, SaO2 = ?, FR = ?, O2 = ?, T_C = ?, Glasgow = ?, EVA = ?, Algoplus = ?, CatheterVeineuxPeriph = ?, SurveillancePerfusion = ?, Pansement = ?, SondageUrinaire = ?, SurveillanceGlycemique = ?, BasDeContention = ?, Autre = ?, Selles = ?, Gaz = ?, Urines = ?, ToiletteLavaboLit_P_C = ?, Douche = ?, Bain = ?, RefectionLit_P_C = ?, Change_P_C = ?, SoinBouche = ?, PreventionEscarre = ?, ChangementPosition = ?, Matelas = ?, AJeun = ?, SurveillanceHydratation = ?, SurveillanceAlimentation = ?, Regime = ?, AideRepas = ?, AideMarche = ?, AideLever = ?, AideCoucher = ?, MiseAuFeuteuil = ?, BarriereLit_P_T = ?, BarriereLitConfort = ?, SurveillanceContention = ?, AccueilInformation = ?, EntretienInfirmier = ?, ToucherMassage = ?, Initiales = ? WHERE id = ?");
		$updateValues->execute(array($_POST['TA'], $_POST['Pls'], $_POST['ECG'], $_POST['SaO2'], $_POST['FR'], $_POST['O2'], $_POST['TC'], $_POST['Glasgow'], $_POST['EVA'], $_POST['Algoplus'], $_POST['CVP'], $_POST['SP'], $_POST['Pansement'], $_POST['SU'], $_POST['SG'], $_POST['BDC'], $_POST['Autre'], $_POST['Selles'], $_POST['Gaz'], $_POST['Urines'], $_POST['TLL'], $_POST['Douche'], $_POST['Bain'], $_POST['RL'], $_POST['Change'], $_POST['SB'], $_POST['PE'], $_POST['CP'], $_POST['Matelas'], $_POST['AJ'], $_POST['SH'], $_POST['SA'], $_POST['Régime'], $_POST['AR'], $_POST['AM'], $_POST['AL'], $_POST['AC'], $_POST['MF'], $_POST['BLP'], $_POST['BLC'], $_POST['SC'], $_POST['AI'], $_POST['EI'], $_POST['TM'], $_POST['INITIALES'], $_SESSION['idSoins']));
	} else {
		$updateValues = $db->prepare("UPDATE diagrammesimu SET TA = ?, Pls = ?, ECG = ?, SaO2 = ?, FR = ?, O2 = ?, T_C = ?, Glasgow = ?, EVA = ?, Algoplus = ?, CatheterVeineuxPeriph = ?, SurveillancePerfusion = ?, Pansement = ?, SondageUrinaire = ?, SurveillanceGlycemique = ?, BasDeContention = ?, Autre = ?, Selles = ?, Gaz = ?, Urines = ?, ToiletteLavaboLit_P_C = ?, Douche = ?, Bain = ?, RefectionLit_P_C = ?, Change_P_C = ?, SoinBouche = ?, PreventionEscarre = ?, ChangementPosition = ?, Matelas = ?, AJeun = ?, SurveillanceHydratation = ?, SurveillanceAlimentation = ?, Regime = ?, AideRepas = ?, AideMarche = ?, AideLever = ?, AideCoucher = ?, MiseAuFeuteuil = ?, BarriereLit_P_T = ?, BarriereLitConfort = ?, SurveillanceContention = ?, AccueilInformation = ?, EntretienInfirmier = ?, ToucherMassage = ?, Initiales = ? WHERE id = ? AND idUtilisateur = ?");
		$updateValues->execute(array($_POST['TA'], $_POST['Pls'], $_POST['ECG'], $_POST['SaO2'], $_POST['FR'], $_POST['O2'], $_POST['TC'], $_POST['Glasgow'], $_POST['EVA'], $_POST['Algoplus'], $_POST['CVP'], $_POST['SP'], $_POST['Pansement'], $_POST['SU'], $_POST['SG'], $_POST['BDC'], $_POST['Autre'], $_POST['Selles'], $_POST['Gaz'], $_POST['Urines'], $_POST['TLL'], $_POST['Douche'], $_POST['Bain'], $_POST['RL'], $_POST['Change'], $_POST['SB'], $_POST['PE'], $_POST['CP'], $_POST['Matelas'], $_POST['AJ'], $_POST['SH'], $_POST['SA'], $_POST['Régime'], $_POST['AR'], $_POST['AM'], $_POST['AL'], $_POST['AC'], $_POST['MF'], $_POST['BLP'], $_POST['BLC'], $_POST['SC'], $_POST['AI'], $_POST['EI'], $_POST['TM'], $_POST['INITIALES'], $_SESSION['idSoins'], $_SESSION['idUtil']));
	}
	header('Location: diagrammeSoins.php');
}
?>

</body>
</html>