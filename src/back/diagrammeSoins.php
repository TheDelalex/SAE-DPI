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

// Début de la page HTML
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="UTF-8">
	<title>Diagramme de soins</title>
	<!-- Inclusion des feuilles de style pour la mise en forme du diagramme et de l'historique des soins -->
	<link rel="stylesheet" href="../visu/diagrammeSoins.css">
	<link rel="stylesheet" href="../visu/historique.css">
</head>
<body>

<?php
	// Inclusion de la bannière de l'application et des fonctions utilitaires
	include('../visu/BanniereDPI.html');
	require('../fonctions/functions.php');

	// Activation des messages d'erreur
	error_reporting(E_ALL);
	ini_set("display_errors", 1);
	
	// Récupération de l'historique des soins du patient depuis la base de données
	$selectHistorique = $db->prepare("SELECT * FROM historiquesoins WHERE ipp = ? AND idScenario = ?");
	$selectHistorique->execute(array($_SESSION['ipp'], $_SESSION['idScenario']));
	$soins = $selectHistorique->fetchAll();

	// Si l'utilisateur est un étudiant, on copie les données de la table du professeur dans la table des étudiants
	if($_SESSION['role'] == 1 || $_SESSION['correction'] != "off") {
		foreach($soins as $s) {
			$query = $db->prepare("SELECT * FROM historiquesimu WHERE ipp = ? AND idScenario = ? AND idUtilisateur = ?");
			$query->execute(array($s['ipp'], $_SESSION['idScenario'], $_SESSION['idUtil']));
			$res = $query->fetch();
			// Si l'étudiant n'a pas encore de données dans sa table, on les copie depuis la table du professeur
			if($res == null) {
				foreach($soins as $s) {
					// Insertion des données dans la table des étudiants
            		insertDPI("historiquesimu(soin, ipp, idScenario, idUtilisateur)", "(?,?,?,?)", array($s['soin'], $s['ipp'], $s['idScenario'], $_SESSION['idUtil']), $db);
            	}
        	}
    	}
    	// Récupération de l'historique des soins du patient depuis la table des étudiants
    	$selectHistorique = $db->prepare("SELECT * FROM historiquesimu WHERE ipp = ? AND idScenario = ? AND idUtilisateur = ?");
    	$selectHistorique->execute(array($_SESSION['ipp'], $_SESSION['idScenario'], $_SESSION['idUtil']));
    	$soins = $selectHistorique->fetchAll();
    }

	// Sélection des valeurs pour chaque heure de chaque date pour le patient
	$selectVal = $db->prepare("SELECT * FROM diagrammesoins WHERE ipp = ? AND idScenario = ? ORDER BY `date`");
	$selectVal->execute(array($_SESSION['ipp'], $_SESSION['idScenario']));
	$heures = $selectVal->fetchAll();

	// Si l'utilisateur est un étudiant, on copie les données de la table du professeur dans la table des étudiants
	if($_SESSION['role'] == 1 || $_SESSION['correction'] != "off") {
		foreach($heures as $h) {
			$query = $db->prepare("SELECT * FROM diagrammesimu WHERE ipp = ? AND idScenario = ? AND idUtilisateur = ?");
			$query->execute(array($h['ipp'], $_SESSION['idScenario'], $_SESSION['idUtil']));
			$res = $query->fetch();
			// Si l'étudiant n'a pas encore de données dans sa table, on les copie depuis la table du professeur
			if($res == null) {
				foreach($heures as $h) {
					// Insertion des données dans la table des étudiants
					insertDPI("diagrammesimu(ipp,idScenario,idUtilisateur,date,heure,TA,Pls,ECG,SaO2,FR,O2,T_C,Glasgow,EVA,Algoplus,CatheterVeineuxPeriph,SurveillancePerfusion,Pansement,SondageUrinaire,SurveillanceGlycemique,BasDeContention,Autre,Selles,Gaz,Urines,ToiletteLavaboLit_P_C,Douche,Bain,RefectionLit_P_C,Change_P_C,SoinBouche,PreventionEscarre,ChangementPosition,Matelas,AJeun,SurveillanceHydratation,SurveillanceAlimentation,Regime,AideRepas,AideMarche,AideLever,AideCoucher,MiseAuFeuteuil,BarriereLit_P_T,BarriereLitConfort,SurveillanceContention,AccueilInformation,EntretienInfirmier,ToucherMassage,Initiales)","(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)",array($h['ipp'],$h['idScenario'],$_SESSION['idUtil'],$h['date'],$h['heure'],$h['TA'],$h['Pls'], $h['ECG'], $h['SaO2'], $h['FR'], $h['O2'], $h['T_C'], $h['Glasgow'], $h['EVA'], $h['Algoplus'], $h['CatheterVeineuxPeriph'], $h['SurveillancePerfusion'], $h['Pansement'], $h['SondageUrinaire'], $h['SurveillanceGlycemique'], $h['BasDeContention'], $h['Autre'], $h['Selles'], $h['Gaz'], $h['Urines'], $h['ToiletteLavaboLit_P_C'], $h['Douche'], $h['Bain'], $h['RefectionLit_P_C'], $h['Change_P_C'], $h['SoinBouche'], $h['PreventionEscarre'], $h['ChangementPosition'], $h['Matelas'], $h['AJeun'], $h['SurveillanceHydratation'], $h['SurveillanceAlimentation'], $h['Regime'], $h['AideRepas'], $h['AideMarche'], $h['AideLever'], $h['AideCoucher'], $h['MiseAuFeuteuil'], $h['BarriereLit_P_T'], $h['BarriereLitConfort'], $h['SurveillanceContention'], $h['AccueilInformation'], $h['EntretienInfirmier'], $h['ToucherMassage'], $h['Initiales']),$db);
				}
			}
		}

		// Récupération des données de chaque heure de chaque date depuis la table des étudiants
		$selectVal = $db->prepare("SELECT * FROM diagrammesimu WHERE ipp = ? AND idScenario = ? AND idUtilisateur = ? ORDER BY `date`");
		$selectVal->execute(array($_SESSION['ipp'], $_SESSION['idScenario'], $_SESSION['idUtil']));
		$heures = $selectVal->fetchAll();
	}

	/* selection du nombre de jours */
	if($_SESSION['role'] == 2) {
		// Si l'utilisateur est un professeur
		$selectNbDates = $db->prepare("SELECT * FROM diagrammesoins WHERE ipp = ? AND idScenario = ? AND `date` = ?");
	} else {
		// Si l'utilisateur est un étudiant
		$selectNbDates = $db->prepare("SELECT * FROM diagrammesimu WHERE ipp = ? AND idScenario = ? AND `date` = ? AND idUtilisateur = ?");
	}

	/* selection de la date d'entrée et de sortie d'un patient afin d'avoir des colonnes de date correspondant à ceux-ci */
	if($_SESSION['role'] == 2) {
		// Si l'utilisateur est un professeur
		$selectDate = $db->prepare("SELECT * FROM patient WHERE ipp = ?");
		$selectDate->execute(array($_SESSION['ipp']));
	} else {
		// Si l'utilisateur est un étudiant
		$selectDate = $db->prepare("SELECT * FROM patientsimu WHERE ipp = ? AND idUtilisateur = ?");
		$selectDate->execute(array($_SESSION['ipp'], $_SESSION['idUtil']));
	}

	// Récupération des données sélectionnées
	$date = $selectDate->fetch();
	$_SESSION['dde'] = $date['dde'];
?>

<h1>Diagramme de soins</h1>

<!-- Formulaire pour passer à la page suivante -->
<div class="page_suivante">
	<form method="POST" action="biologie.php">
		<!-- Bouton pour soumettre le formulaire -->
			<input class="bouton" type="submit" value="Page suivante" />
	</form>
</div>

<div class="table_histo">
	<table class="histo">
		<tr>
			<th><b>Historique</b></th>
		</tr>
		<?php
			// boucle sur la liste des soins
			foreach($soins as $s):
		?>
			<tr>
				<td><?php
				// affiche le soin courant
				echo "-->  " . $s['soin'];
				?></td>
			</tr>
		<?php
			// fin de la boucle
			endforeach;
		?>
		<?php
			// récupère les informations du patient
			$val = $db->prepare("SELECT * FROM patient WHERE ipp = ?"); 
			$val->execute(array($_SESSION['ipp'])); 
			$v = $val->fetch();
		?>
	<?php
		// vérifie si l'option de correction est désactivée et si l'utilisateur a le rôle adéquat
		if($_SESSION['correction'] == "off" && ($_SESSION['role'] == 2 || ($_SESSION['role'] == 1 && $v == null))):
	?>
		<form method="POST">
			<tr>
				<td><input class="bouton" type="submit" name="addHisto" value="Ajouter un historique" /></td>
			</tr>
		</form>
	<?php
		// fin de la vérification des conditions
		endif;
	?>
	</table>
</div>

<div class="ajout_col">
	<form method="POST">
		<input class="bouton" type="submit" name="addCol" value="Ajouter une date / colonne" />
	</form>
</div>

<div style="overflow-x: auto;" class="table scrollbar">
	<table class="info">
		<tr>
			<th rowspan = "2">SOINS ET SURVEILLANCES</th>
			<?php
			// On boucle sur les lignes du résultat de la requête $selectVal 
			for($i = 0; $i < $selectVal->rowCount(); $i += 3):
				// Si l'utilisateur actuel est un professeur
				if($_SESSION['role'] == 2) {
					// On exécute la requête $selectNbDates avec les paramètres IPP, ID de scénario et DDE
					$selectNbDates->execute(array($_SESSION['ipp'], $_SESSION['idScenario'], $_SESSION['dde']));
				} 
				// Sinon (si l'utilisateur actuel est un étudiant)
				else {
					// On exécute la requête $selectNbDate avec les paramètres IPP, ID de scénario, DDE et ID de l'utilisateur
		            $selectNbDates->execute(array($_SESSION['ipp'], $_SESSION['idScenario'], $_SESSION['dde'], $_SESSION['idUtil']));
				}
				// On affiche la date de la colonne en fonction du nombre de lignes dans le résultat de la requête $selectNbDates
				?>
				<td colspan = <?php echo $selectNbDates->rowCount(); ?>><?php echo $heures[$i]['date']; ?></td>
				<?php
				// On incrémente la date de début (DDE) d'un jour
				$_SESSION['dde'] = date('Y-m-d', strtotime($_SESSION['dde']. ' + 1 day'));
			endfor;
		?>
		</tr>
		<tr>
			<?php
			// On boucle sur les heures
			foreach($heures as $heure):
				// On affiche l'heure
				?>
				<td><?php echo $heure['heure']; ?></td>
			<?php endforeach; ?>
		</tr>
		<tr>
			<td>CARDIO</td>
		</tr>
		<tr>
			<td>TA</td>
			<?php
			foreach($heures as $heure):
				?>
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
		<?php
		// Prépare et exécute une requête SQL pour récupérer des lignes de la table 'diagrammesoins' où la colonne 'ipp' et 'idScenario' correspondent à des valeurs stockées dans le tableau de la session
		$vals = $db->prepare("SELECT * FROM diagrammesoins where ipp = ? AND idScenario = ?");
		$vals->execute(array($_SESSION['ipp'], $_SESSION['idScenario']));
		$v = $vals->fetchAll();

		// Prépare une autre requête SQL pour récupérer des lignes de la table 'diagrammesoins' où les colonnes 'ipp', 'idScenario', 'date' et 'heure' correspondent à des valeurs sotckées dans le tableau de session et dans un tableau 'heure'
		$valu = $db->prepare("SELECT * FROM diagrammesoins WHERE ipp = ? AND idScenario = ? AND `date` = ? AND heure = ?");

			$select = $db->prepare("SELECT commentaire FROM diagrammesimu WHERE idUtilisateur = ? AND idScenario = ? AND ipp = ?");
			$select->execute(array($_SESSION['idUtil'], $_SESSION['idScenario'], $_SESSION['ipp']));
			$commentaires = $select->fetchAll();
			$commentaire = $commentaires[0]['commentaire'];

		if($_SESSION['correction'] == "off") :
			// Génère une ligne de tableau HTML
			echo '<tr>';
			echo '<td></td>';

			// Si la variable de session 'role' est égale à 1, génère une cellule vide pour chaque ligne de la variable $v
			if($_SESSION['role'] == 1) :
			foreach($v as $val):
				echo '<td></td>';
			endforeach;

				// Pour chaque ligne dans le tableau 'heures', vérifie si une ligne avec les mêmes valeurs de 'ipp', 'idScenario', 'date', et 'heure' existe dans la table 'diagrammesoins'. Si aucune ligne correspondante n'est trouvée, génère un formulaire avec un bouton à soumettre permettant de modifier la colonne
				foreach($heures as $heure):
					$valu->execute(array($_SESSION['ipp'], $_SESSION['idScenario'], $heure['date'], $heure['heure']));
					$vu = $valu->fetch();
					if($vu == null):
						echo '<form method="POST">';
							echo '<input type="hidden" name="id" value='.$heure['id'].' />';
							echo '<td><input type="submit" name="modif" value="Modifier colonne" /></td>';
						echo '</form>';
					endif;
				endforeach;
			endif;
			
			// Si la variable de session 'role' est égale à 2, génère un formulaire avec un bouton soumettre pour chaque ligne du tableau 'heures', permettant de modifier la colonne
			foreach($heures as $heure):
				if($_SESSION['role'] == 2):
				echo '<form method="POST">';
					echo '<input type="hidden" name="id" value='.$heure['id'].' />';
					echo '<td><input type="submit" name="modif" value="Modifier colonne" /></td>';
				echo '</form>';
				endif;
			endforeach;
			echo '</tr>';
		elseif($_SESSION['correction'] != "off" && $_SESSION['role'] == 2):
				?>
			<form method="POST">
				<textarea rows="4" cols="50" name="commentaire" placeholder="Entrez un commentaire si vous le souhaitez..." <?php echo $commentaire == null ? "" : "value = ".$commentaire; ?>></textarea>
				<input type="submit" name="submit" value="Enregistrer le commentaire" />
			</form>
		<?php elseif($_SESSION['visu'] != "off"): ?>
			<p><?php echo $commentaire; ?></p>
		<?php endif; ?>
	</table>
</div>



<?php 
if(isset($_POST['addHisto'])) {
	page('addHisto.php');
} 

if(isset($_POST['addCol'])) {
	if($_SESSION['dde'] != date('Y-m-d', strtotime($date['dds']. ' + 1 day'))) {
		$_SESSION['heure'] = "08:00";
		$_SESSION['i'] = 1;
		page('addCol.php');
	}
}

if(isset($_POST['modif'])) {
	$_SESSION['idSoins'] = $_POST['id'];
	page("modifSoins.php");
}

if(isset($_POST['submit'])) {
	$update = $db->prepare("UPDATE diagrammesimu SET commentaire = ? WHERE ipp = ? AND idScenario = ? AND idUtilisateur = ?");
	$update->execute(array($_POST['commentaire'], $_SESSION['ipp'], $_SESSION['idScenario'], $_SESSION['idUtilisateur']));
	page('diagrammeSoins.php');
}
?>

</body>
</html>