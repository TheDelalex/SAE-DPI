<?php
/**
 * Fichier permettant de visualiser le diagramme de soins du patient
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
	<link rel="stylesheet" href="../visu/historique.css">
</head>
<body>

<?php
	include('../visu/BanniereDPI.html');
	require('../fonctions/functions.php');
	error_reporting(E_ALL);
	ini_set("display_errors", 1);
	/* selection de l'historique de soins du patient */
	$selectHistorique = $db->prepare("SELECT * FROM historiquesoins WHERE ipp = ? AND idScenario = ?");
	$selectHistorique->execute(array($_SESSION['ipp'], $_SESSION['idScenario']));
	$soins = $selectHistorique->fetchAll();

	//copie des données de la table du professeur dnas la table des étudiants
	if($_SESSION['role'] == 1) {
		foreach($soins as $s) {
			$query = $db->prepare("SELECT * FROM historiquesimu WHERE ipp = ? AND idScenario = ? AND idUtilisateur = ?");
			$query->execute(array($s['ipp'], $_SESSION['idScenario'], $_SESSION['idUtil']));
			$res = $query->fetch();
			if($res == null) {
				foreach($soins as $s) {
            		insertDPI("patientsimu(soin, ipp, idScenario, idUtilisateur)", "(?,?,?,?)", array($s['soin'], $s['ipp'], $s['idScenario'], $_SESSION['idUtil']), $db);
            	}
        	}
    	}
    	//sélection de l'historique de soins du patient créé par l'étudiant
    	$selectHistorique = $db->prepare("SELECT * FROM historiquesimu WHERE ipp = ? AND idScenario = ? AND idUtilisateur = ?");
    	$selectHistorique->execute(array($_SESSION['ipp'], $_SESSION['idScenario'], $_SESSION['idUtil']));
    	$soins = $selectHistorique->fetchAll();
    }

	/* selection de chaque valeurs pour chaque heure de chaque date */
	$selectVal = $db->prepare("SELECT * FROM diagrammesoins WHERE ipp = ? AND idScenario = ? ORDER BY `date`");
	$selectVal->execute(array($_SESSION['ipp'], $_SESSION['idScenario']));
	$heures = $selectVal->fetchAll();

	if($_SESSION['role'] == 1) {
		foreach($heures as $h) {
			$query = $db->prepare("SELECT * FROM diagrammesimu WHERE ipp = ? AND idScenario = ? AND idUtilisateur = ?");
			$query->execute(array($h['ipp'], $_SESSION['idScenario'], $_SESSION['idUtil']));
			$res = $query->fetch();
			if($res == null) {
				foreach($heures as $h) {
					insertDPI("diagrammesimu(ipp,idScenario,idUtilisateur,date,heure,TA,Pls,ECG,SaO2,FR,O2,T_C,Glasgow,EVA,Algoplus,CatheterVeineuxPeriph,SurveillancePerfusion,Pansement,SondageUrinaire,SurveillanceGlycemique,BasDeContention,Autre,Selles,Gaz,Urines,ToiletteLavaboLit_P_C,Douche,Bain,RefectionLit_P_C,Change_P_C,SoinBouche,PreventionEscarre,ChangementPosition,Matelas,AJeun,SurveillanceHydratation,SurveillanceAlimentation,Regime,AideRepas,AideMarche,AideLever,AideCoucher,MiseAuFeuteuil,BarriereLit_P_T,BarriereLitConfort,SurveillanceContention,AccueilInformation,EntretienInfirmier,ToucherMassage,Initiales)","(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)",array($h['ipp'],$h['idScenario'],$_SESSION['idUtil'],$h['date'],$h['heure'],$h['TA'],$h['Pls'], $h['ECG'], $h['SaO2'], $h['FR'], $h['O2'], $h['T_C'], $h['Glasgow'], $h['EVA'], $h['Algoplus'], $h['CatheterVeineuxPeriph'], $h['SurveillancePerfusion'], $h['Pansement'], $h['SondageUrinaire'], $h['SurveillanceGlycemique'], $h['BasDeContention'], $h['Autre'], $h['Selles'], $h['Gaz'], $h['Urines'], $h['ToiletteLavaboLit_P_C'], $h['Douche'], $h['Bain'], $h['RefectionLit_P_C'], $h['Change_P_C'], $h['SoinBouche'], $h['PreventionEscarre'], $h['ChangementPosition'], $h['Matelas'], $h['AJeun'], $h['SurveillanceHydratation'], $h['SurveillanceAlimentation'], $h['Regime'], $h['AideRepas'], $h['AideMarche'], $h['AideLever'], $h['AideCoucher'], $h['MiseAuFeuteuil'], $h['BarriereLit_P_T'], $h['BarriereLitConfort'], $h['SurveillanceContention'], $h['AccueilInformation'], $h['EntretienInfirmier'], $h['ToucherMassage'], $h['Initiales']),$db);
				}
			}
		}

		$selectVal = $db->prepare("SELECT * FROM diagrammesimu WHERE ipp = ? AND idScenario = ? AND idUtilisateur = ? ORDER BY `date`");
		$selectVal->execute(array($_SESSION['ipp'], $_SESSION['idScenario'], $_SESSION['idUtil']));
		$heures = $selectVal->fetchAll();
	}

	/* selection du nombre de jours */
	if($_SESSION['role'] == 2) {
		$selectNbDates = $db->prepare("SELECT * FROM diagrammesoins WHERE ipp = ? AND idScenario = ? AND `date` = ?");
	} else {
		$selectNbDates = $db->prepare("SELECT * FROM diagrammesimu WHERE ipp = ? AND idScenario = ? AND `date` = ? AND idUtilisateur = ?");
	}

	/* selection de la date d'entrée et de sortie d'un patient afin d'avoir des colonnes de date correspondant à ceux-ci */
	if($_SESSION['role'] == 2) {
		$selectDate = $db->prepare("SELECT * FROM patient WHERE ipp = ?");
		$selectDate->execute(array($_SESSION['ipp']));
	} else {
		$selectDate = $db->prepare("SELECT * FROM patientsimu WHERE ipp = ? AND idUtilisateur = ?");
		$selectDate->execute(array($_SESSION['ipp'], $_SESSION['idUtil']));
	}
	$date = $selectDate->fetch();
	$_SESSION['dde'] = $date['dde'];
?>
<div class="page_suivante">
	<form method="POST" action="biologie.php">
			<input class="bouton" type="submit" value="Page suivante" />
	</form>
</div>

<div class="table_histo">
	<table class="histo">
		<tr>
			<th><b>Historique</b></th>
		</tr>
		<?php foreach($soins as $s): ?>
			<tr>
				<td><?php echo "-->  " . $s['soin']; ?></td>
			</tr>
		<?php endforeach; ?>
		<?php $val = $db->prepare("SELECT * FROM patient WHERE ipp = ?"); 
		$val->execute(array($_SESSION['ipp'])); 
		$v = $val->fetch(); ?>
	<?php if($_SESSION['visu'] == 'off' && ($_SESSION['role'] == 2 || ($_SESSION['role'] == 1 && $v == null))): ?>
		<form method="POST">
			<tr>
				<td><input class="bouton" type="submit" name="addHisto" value="Ajouter un historique" /></td>
			</tr>
		</form>
	<?php endif; ?>
	</table>
</div>

<div class="ajout_col">
	<?php if($_SESSION['visu'] == "off"): ?>
		<form method="POST">
			<input class="bouton" type="submit" name="addCol" value="Ajouter une date / colonne" />
		</form>
	<?php endif; ?>
</div>
<div class="table">
	<table class="info">
		<tr>
			<th rowspan = "2">SOINS ET SURVEILLANCES</th>
			<?php for($i = 0; $i < $selectVal->rowCount(); $i += 3): ?>
				<?php if($_SESSION['role'] == 2) {
					$selectNbDates->execute(array($_SESSION['ipp'], $_SESSION['idScenario'], $_SESSION['dde']));
				} else {
		            $selectNbDates->execute(array($_SESSION['ipp'], $_SESSION['idScenario'], $_SESSION['dde'], $_SESSION['idUtil']));
				} ?>
				<td colspan = <?php echo $selectNbDates->rowCount(); ?>><?php echo $heures[$i]['date']; ?></td>
				<?php $_SESSION['dde'] = date('Y-m-d', strtotime($_SESSION['dde']. ' + 1 day')); ?>
			<?php endfor; ?>
		</tr>
		<tr>
			<?php foreach($heures as $heure): ?>
				<td><?php echo $heure['heure']; ?></td>
			<?php endforeach; ?>
		</tr>
		<tr>
			<td>CARDIO</td>
		</tr>
		<tr>
			<td>TA</td>
			<?php foreach($heures as $heure): ?>
				<td><?php echo $heure['TA']; ?></td>
			<?php endforeach; ?>
		</tr>
		<tr>
			<td>Pls</td>
			<?php foreach($heures as $heure): ?>
				<td><?php echo $heure['Pls']; ?></td>
			<?php endforeach; ?>
		</tr>
		<tr>
			<td>ECG</td>
			<?php foreach($heures as $heure): ?>
				<td><?php echo $heure['ECG']; ?></td>
			<?php endforeach; ?>
		</tr>
		<tr>
			<td>RESPI</td>
		</tr>
		<tr>
			<td>SaO2</td>
			<?php foreach($heures as $heure): ?>
				<td><?php echo $heure['SaO2']; ?></td>
			<?php endforeach; ?>
		</tr>
		<tr>
			<td>FR</td>
			<?php foreach($heures as $heure): ?>
				<td><?php echo $heure['FR']; ?></td>
			<?php endforeach; ?>
		</tr>
		<tr>
			<td>O2</td>
			<?php foreach($heures as $heure): ?>
				<td><?php echo $heure['O2']; ?></td>
			<?php endforeach; ?>
		</tr>
		<tr>
			<td>NEURO</td>
		</tr>
		<tr>
			<td>T°C</td>
			<?php foreach($heures as $heure): ?>
				<td><?php echo $heure['T_C']; ?></td>
			<?php endforeach; ?>
		</tr>
		<tr>
			<td>Glasgow</td>
			<?php foreach($heures as $heure): ?>
				<td><?php echo $heure['Glasgow']; ?></td>
			<?php endforeach; ?>
		</tr>
		<tr>
			<td>EVA</td>
			<?php foreach($heures as $heure): ?>
				<td><?php echo $heure['EVA']; ?></td>
			<?php endforeach; ?>
		</tr>
		<tr>
			<td>Algoplus</td>
			<?php foreach($heures as $heure): ?>
				<td><?php echo $heure['Algoplus']; ?></td>
			<?php endforeach; ?>
		</tr>
		<tr>
			<td>SOINS</td>
		</tr>
		<tr>
			<td>Cathéter veineux périphérique</td>
			<?php foreach($heures as $heure): ?>
				<td><?php echo $heure['CatheterVeineuxPeriph']; ?></td>
			<?php endforeach; ?>
		</tr>
		<tr>
			<td>Surveillance perfusion</td>
			<?php foreach($heures as $heure): ?>
				<td><?php echo $heure['SurveillancePerfusion']; ?></td>
			<?php endforeach; ?>
		</tr>
		<tr>
			<td>Pansement</td>
			<?php foreach($heures as $heure): ?>
				<td><?php echo $heure['Pansement']; ?></td>
			<?php endforeach; ?>
		</tr>
		<tr>
			<td>Sondage urinaire</td>
			<?php foreach($heures as $heure): ?>
				<td><?php echo $heure['SondageUrinaire']; ?></td>
			<?php endforeach; ?>
		</tr>
		<tr>
			<td>Surveillance glycémique (en g/l)</td>
			<?php foreach($heures as $heure): ?>
				<td><?php echo $heure['SurveillanceGlycemique']; ?></td>
			<?php endforeach; ?>
		</tr>
		<tr>
			<td>Bas de contention</td>
			<?php foreach($heures as $heure): ?>
				<td><?php echo $heure['BasDeContention']; ?></td>
			<?php endforeach; ?>
		</tr>
		<tr>
			<td>Autre</td>
			<?php foreach($heures as $heure): ?>
				<td><?php echo $heure['Autre']; ?></td>
			<?php endforeach; ?>
		</tr>
		<tr>
			<td>ELIMINATION</td>
		</tr>
		<tr>
			<td>Selles</td>
			<?php foreach($heures as $heure): ?>
				<td><?php echo $heure['Selles']; ?></td>
			<?php endforeach; ?>
		</tr>
		<tr>
			<td>Gaz</td>
			<?php foreach($heures as $heure): ?>
				<td><?php echo $heure['Gaz']; ?></td>
			<?php endforeach; ?>
		</tr>
		<tr>
			<td>Urines</td>
			<?php foreach($heures as $heure): ?>
				<td><?php echo $heure['Urines']; ?></td>
			<?php endforeach; ?>
		</tr>
		<tr>
			<td>SOINS HYGIENE ET CONFORT</td>
		</tr>
		<tr>
			<td>Toilette lavabo/lit - partielle/complète</td>
			<?php foreach($heures as $heure): ?>
				<td><?php echo $heure['ToiletteLavaboLit_P_C']; ?></td>
			<?php endforeach; ?>
		</tr>
		<tr>
			<td>Douche</td>
			<?php foreach($heures as $heure): ?>
				<td><?php echo $heure['Douche']; ?></td>
			<?php endforeach; ?>
		</tr>
		<tr>
			<td>Bain</td>
			<?php foreach($heures as $heure): ?>
				<td><?php echo $heure['Bain']; ?></td>
			<?php endforeach; ?>
		</tr>
		<tr>
			<td>Refection de lit partielle/complète</td>
			<?php foreach($heures as $heure): ?>
				<td><?php echo $heure['RefectionLit_P_C']; ?></td>
			<?php endforeach; ?>
		</tr>
		<tr>
			<td>Change partiel/complet</td>
			<?php foreach($heures as $heure): ?>
				<td><?php echo $heure['Change_P_C']; ?></td>
			<?php endforeach; ?>
		</tr>
		<tr>
			<td>Soin de bouche</td>
			<?php foreach($heures as $heure): ?>
				<td><?php echo $heure['SoinBouche']; ?></td>
			<?php endforeach; ?>
		</tr>
		<tr>
			<td>Prévention d'escarre</td>
			<?php foreach($heures as $heure): ?>
				<td><?php echo $heure['PreventionEscarre']; ?></td>
			<?php endforeach; ?>
		</tr>
		<tr>
			<td>Changement de position</td>
			<?php foreach($heures as $heure): ?>
				<td><?php echo $heure['ChangementPosition']; ?></td>
			<?php endforeach; ?>
		</tr>
		<tr>
			<td>Matelas à air</td>
			<?php foreach($heures as $heure): ?>
				<td><?php echo $heure['Matelas']; ?></td>
			<?php endforeach; ?>
		</tr>
		<tr>
			<td>ALIMENTATION</td>
		</tr>
		<tr>
			<td>A jeun</td>
			<?php foreach($heures as $heure): ?>
				<td><?php echo $heure['AJeun']; ?></td>
			<?php endforeach; ?>
		</tr>
		<tr>
			<td>Surveillance hydratation</td>
			<?php foreach($heures as $heure): ?>
				<td><?php echo $heure['SurveillanceHydratation']; ?></td>
			<?php endforeach; ?>
		</tr>
		<tr>
			<td>Surveillance alimentation</td>
			<?php foreach($heures as $heure): ?>
				<td><?php echo $heure['SurveillanceAlimentation']; ?></td>
			<?php endforeach; ?>
		</tr>
		<tr>
			<td>Régime</td>
			<?php foreach($heures as $heure): ?>
				<td><?php echo $heure['Regime']; ?></td>
			<?php endforeach; ?>
		</tr>
		<tr>
			<td>Aide au repas partielle/complète</td>
			<?php foreach($heures as $heure): ?>
				<td><?php echo $heure['AideRepas']; ?></td>
			<?php endforeach; ?>
		</tr>
		<tr>
			<td>MOBILITE</td>
		</tr>
		<tr>
			<td>Aide à la marche partielle/complète</td>
			<?php foreach($heures as $heure): ?>
				<td><?php echo $heure['AideMarche']; ?></td>
			<?php endforeach; ?>
		</tr>
		<tr>
			<td>Aide au lever</td>
			<?php foreach($heures as $heure): ?>
				<td><?php echo $heure['AideLever']; ?></td>
			<?php endforeach; ?>
		</tr>
		<tr>
			<td>Aide au coucher</td>
			<?php foreach($heures as $heure): ?>
				<td><?php echo $heure['AideCoucher']; ?></td>
			<?php endforeach; ?>
		</tr>
		<tr>
			<td>Mise au fauteuil</td>
			<?php foreach($heures as $heure): ?>
				<td><?php echo $heure['MiseAuFeuteuil']; ?></td>
			<?php endforeach; ?>
		</tr>
		<tr>
			<td>MISE EN SECURITE</td>
		</tr>
		<tr>
			<td>Barrière de lit prescrite partielle/totale</td>
			<?php foreach($heures as $heure): ?>
				<td><?php echo $heure['BarriereLit_P_T']; ?></td>
			<?php endforeach; ?>
		</tr>
		<tr>
			<td>Barrière de lit de confort</td>
			<?php foreach($heures as $heure): ?>
				<td><?php echo $heure['BarriereLitConfort']; ?></td>
			<?php endforeach; ?>
		</tr>
		<tr>
			<td>Surveillance contention</td>
			<?php foreach($heures as $heure): ?>
				<td><?php echo $heure['SurveillanceContention']; ?></td>
			<?php endforeach; ?>
		</tr>
		<tr>
			<td>SOINS RELATIONNELS</td>
		</tr>
		<tr>
			<td>Accueil / Information</td>
			<?php foreach($heures as $heure): ?>
				<td><?php echo $heure['AccueilInformation']; ?></td>
			<?php endforeach; ?>
		</tr>
		<tr>
			<td>Entretien infirmier</td>
			<?php foreach($heures as $heure): ?>
				<td><?php echo $heure['EntretienInfirmier']; ?></td>
			<?php endforeach; ?>
		</tr>
		<tr>
			<td>Toucher massage</td>
			<?php foreach($heures as $heure): ?>
				<td><?php echo $heure['ToucherMassage']; ?></td>
			<?php endforeach; ?>
		</tr>
		<tr>
			<th>INITIALES</th>
			<?php foreach($heures as $heure): ?>
				<th><?php echo $heure['Initiales']; ?></th>
			<?php endforeach; ?>
		</tr>
		<?php if($_SESSION['visu'] == 'off'): ?>
			<?php $vals = $db->prepare("SELECT * FROM diagrammesoins where ipp = ? AND idScenario = ?");
			$vals->execute(array($_SESSION['ipp'], $_SESSION['idScenario']));
			$v = $vals->fetchAll();
			$valu = $db->prepare("SELECT * FROM diagrammesoins WHERE ipp = ? AND idScenario = ? AND `date` = ? AND heure = ?");
			?>
		<tr>
			<td></td>
			<?php if($_SESSION['role'] == 1) : ?>
				<?php foreach($v as $val): ?>
				<td></td>
				<?php endforeach; ?>
				<?php foreach($heures as $heure):
					$valu->execute(array($_SESSION['ipp'], $_SESSION['idScenario'], $heure['date'], $heure['heure']));
					$vu = $valu->fetch();
					if($vu == null): ?>
						<form method="POST">
							<input type="hidden" name="id" value=<?php echo $heure['id']; ?> />
							<td><input type="submit" name="modif" value="Modifier colonne" /></td>
						</form>
					<?php endif;
				endforeach;
			endif; ?>
			<?php foreach($heures as $heure):
				if($_SESSION['role'] == 2): ?>
				<form method="POST">
					<input type="hidden" name="id" value=<?php echo $heure['id']; ?> />
					<td><input type="submit" name="modif" value="Modifier colonne" /></td>
				</form>
			<?php endif; ?>
			<?php endforeach; ?>
		</tr>
		<?php endif; ?>
	</table>
</div>



<?php 
if(isset($_POST['addHisto'])) {
	header('Location: addHisto.php');
} 

if(isset($_POST['addCol'])) {
	if($_SESSION['dde'] != date('Y-m-d', strtotime($date['dds']. ' + 1 day'))) {
		$_SESSION['heure'] = "08:00";
		$_SESSION['i'] = 1;
		header('Location: addCol.php');
	}
}

if(isset($_POST['modif'])) {
	$_SESSION['idSoins'] = $_POST['id'];
	header("Location: modifSoins.php");
}
?>

</body>
</html>
