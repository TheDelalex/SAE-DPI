<!DOCTYPE html>
<html>
<head>
	<meta charset="UTF-8">
	<title>Diagramme de soins</title>
</head>
<body>

<?php include('banniere.html');
require('functions.php');
error_reporting(E_ALL);
ini_set("display_errors", 1);
?>

<form method="POST">
	<input type="text" placeholder=<?php echo $_SESSION['heure']; ?> name="heure"><br>
	<input type="text" placeholder="TA" name="TA" /><br>
	<input type="text" placeholder="Pls" name="Pls" /><br>
	<input type="text" placeholder="ECG" name="ECG" /><br>
	<input type="text" placeholder="SaO2" name="SaO2" /><br>
	<input type="text" placeholder="FR" name="FR" /><br>
	<input type="text" placeholder="O2" name="O2" /><br>
	<input type="text" placeholder="T°C" name="TC" /><br>
	<input type="text" placeholder="Glasgow" name="Glasgow" /><br>
	<input type="text" placeholder="EVA" name="EVA" /><br>
	<input type="text" placeholder="Algoplus" name="Algoplus" /><br>
	<input type="text" placeholder="Cathéter veineux périphérique" name="CVP" /><br>
	<input type="text" placeholder="Surveillance perfusion" name="SP" /><br>
	<input type="text" placeholder="Pansement" name="Pansement" /><br>
	<input type="text" placeholder="Sondage urinaire" name="SU" /><br>
	<input type="text" placeholder="Surveillance glycémique (en g/l)" name="SG" /><br>
	<input type="text" placeholder="Bas de contention" name="BDC" /><br>
	<input type="text" placeholder="Autre" name="Autre" /><br>
	<input type="text" placeholder="Selles" name="Selles" /><br>
	<input type="text" placeholder="Gaz" name="Gaz" /><br>
	<input type="text" placeholder="Urines" name="Urines" /><br>
	<input type="text" placeholder="Toilette lavabo/lit - partielle/complète" name="TLL" /><br>
	<input type="text" placeholder="Douche" name="Douche" /><br>
	<input type="text" placeholder="Bain" name="Bain" /><br>
	<input type="text" placeholder="Refection de lit partielle/complète" name="RL" /><br>
	<input type="text" placeholder="Change partiel/complet" name="Change" /><br>
	<input type="text" placeholder="Soin de bouche" name="SB" /><br>
	<input type="text" placeholder="Prévention d'escarre" name="PE" /><br>
	<input type="text" placeholder="Changement de position" name="CP" /><br>
	<input type="text" placeholder="Matelas à air" name="Matelas" /><br>
	<input type="text" placeholder="A jeun" name="AJ" /><br>
	<input type="text" placeholder="Surveillance hydratation" name="SH" /><br>
	<input type="text" placeholder="Surveillance alimentation" name="SA" /><br>
	<input type="text" placeholder="Régime" name="Régime" /><br>
	<input type="text" placeholder="Aide au repas partielle/complète" name="AR" /><br>
	<input type="text" placeholder="Aide à la marche partielle/complète" name="AM" /><br>
	<input type="text" placeholder="Aide au lever" name="AL" /><br>
	<input type="text" placeholder="Aide au coucher" name="AC" /><br>
	<input type="text" placeholder="Mise au fauteuil" name="MF" /><br>
	<input type="text" placeholder="Barrière de lit prescrite partielle/totale" name="BLP" /><br>
	<input type="text" placeholder="Barrière de lit de confort" name="BLC" /><br>
	<input type="text" placeholder="Surveillance contention" name="SC" /><br>
	<input type="text" placeholder="Accueil / Information" name="AI" /><br>
	<input type="text" placeholder="Entretien infirmier" name="EI" /><br>
	<input type="text" placeholder="Toucher massage" name="TM" /><br>
	<input type="text" placeholder="INITIALES" name="INITIALES" /><br>
	<input type="submit" name="submit" value="Enregistrer valeurs" />
</form>

<?php if(isset($_POST['submit'])){
	if($_POST['heure'] == null) {
		insertDPI("diagrammesoins(ipp, idScenario, date, heure, TA, Pls, ECG, SaO2, FR, O2, T_C, Glasgow, EVA, Algoplus, CatheterVeineuxPeriph, SurveillancePerfusion, Pansement, SondageUrinaire, SurveillanceGlycemique, BasDeContention, Autre, Selles, Gaz, Urines, ToiletteLavaboLit_P_C, Douche, Bain, RefectionLit_P_C, Change_P_C, SoinBouche, PreventionEscarre, ChangementPosition, Matelas, AJeun, SurveillanceHydratation, SurveillanceAlimentation, Regime, AideRepas, AideMarche, AideLever, AideCoucher, MiseAuFeuteuil, BarriereLit_P_T, BarriereLitConfort, SurveillanceContention, AccueilInformation, EntretienInfirmier, ToucherMassage, Initiales)", "(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)", array($_SESSION['ipp'], $_SESSION['idScenario'], $_SESSION['dde'], $_SESSION['heure'], $_POST['TA'], $_POST['Pls'], $_POST['ECG'], $_POST['SaO2'], $_POST['FR'], $_POST['O2'], $_POST['TC'], $_POST['Glasgow'], $_POST['EVA'], $_POST['Algoplus'], $_POST['CVP'], $_POST['SP'], $_POST['Pansement'], $_POST['SU'], $_POST['SG'], $_POST['BDC'], $_POST['Autre'], $_POST['Selles'], $_POST['Gaz'], $_POST['Urines'], $_POST['TLL'], $_POST['Douche'], $_POST['Bain'], $_POST['RL'], $_POST['Change'], $_POST['SB'], $_POST['PE'], $_POST['CP'], $_POST['Matelas'], $_POST['AJ'], $_POST['SH'], $_POST['SA'], $_POST['Régime'], $_POST['AR'], $_POST['AM'], $_POST['AL'], $_POST['AC'], $_POST['MF'], $_POST['BLP'], $_POST['BLC'], $_POST['SC'], $_POST['AI'], $_POST['EI'], $_POST['TM'], $_POST['INITIALES']), $db);
		if($_SESSION['heure'] == "20:00") {
			header('Location: diagrammeSoins.php');
		} else if($_SESSION['heure'] == "08:00") {
			$_SESSION['heure'] = "12:00";
			header('Location: addCol.php');
		} else {
			$_SESSION['heure'] = "20:00";
			header('Location: addCol.php');
		}
	} else {
		$_SESSION['heure'] = $_POST['heure'];
		insertDPI("diagrammesoins(ipp, idScenario, date, heure, TA, Pls, ECG, SaO2, FR, O2, T_C, Glasgow, EVA, Algoplus, CatheterVeineuxPeriph, SurveillancePerfusion, Pansement, SondageUrinaire, SurveillanceGlycemique, BasDeContention, Autre, Selles, Gaz, Urines, ToiletteLavaboLit_P_C, Douche, Bain, RefectionLit_P_C, Change_P_C, SoinBouche, PreventionEscarre, ChangementPosition, Matelas, AJeun, SurveillanceHydratation, SurveillanceAlimentation, Regime, AideRepas, AideMarche, AideLever, AideCoucher, MiseAuFeuteuil, BarriereLit_P_T, BarriereLitConfort, SurveillanceContention, AccueilInformation, EntretienInfirmier, ToucherMassage, Initiales)", "(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)", array($_SESSION['ipp'], $_SESSION['idScenario'], $_SESSION['dde'], $_SESSION['heure'], $_POST['TA'], $_POST['Pls'], $_POST['ECG'], $_POST['SaO2'], $_POST['FR'], $_POST['O2'], $_POST['TC'], $_POST['Glasgow'], $_POST['EVA'], $_POST['Algoplus'], $_POST['CVP'], $_POST['SP'], $_POST['Pansement'], $_POST['SU'], $_POST['SG'], $_POST['BDC'], $_POST['Autre'], $_POST['Selles'], $_POST['Gaz'], $_POST['Urines'], $_POST['TLL'], $_POST['Douche'], $_POST['Bain'], $_POST['RL'], $_POST['Change'], $_POST['SB'], $_POST['PE'], $_POST['CP'], $_POST['Matelas'], $_POST['AJ'], $_POST['SH'], $_POST['SA'], $_POST['Régime'], $_POST['AR'], $_POST['AM'], $_POST['AL'], $_POST['AC'], $_POST['MF'], $_POST['BLP'], $_POST['BLC'], $_POST['SC'], $_POST['AI'], $_POST['EI'], $_POST['TM'], $_POST['INITIALES']), $db);
		$heures = array("08:00", "12:00", "20:00", $_SESSION['heure']);
		sort($heures);
		if($heures[0] == $_SESSION['heure'] || $heures[1] == $_SESSION['heure']) {
			$_SESSION['heure'] = '12:00';
			header('Location: addCol.php');
		} else if($heures[2] == $_SESSION['heure']) {
			$_SESSION['heure'] = '20:00';
			header('Location: addCol.php');
		} else {
			header('Location: diagrammeSoins.php');
		}
	}
}
?>

</body>
</html>