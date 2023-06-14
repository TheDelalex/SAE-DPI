<?php
/**
 * Page permettant d'afficher les simulations au utilisateur et permettant au prof d'entrer dans la création d'un scénario
 * 
 * PHP version 8
 * 
 * @version 1.0
 * @author Théo Vesque <theo.vesque@uphf.fr>
 * @author Alexandre Delloue <alexandre.delloue@uphf.fr>
 * @author Thomas Sandra <Thomas.Sandra@uphf.fr>
 */

error_reporting(E_ALL);
ini_set("display_errors", 1);

if(session_cache_expire() == 0) {
    session_destroy();
} 
?>


<!DOCTYPE html>
<html>

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="website icon" href="../View/UPHF_logo.png">
	<link rel="stylesheet" href="../View/Simulation.css">
	<title>Simulation</title>
</head>

<body>
	<?php
    require(userConnected());

    ?>
	<h1>Simulation</h1>
	<?php

	$_SESSION['correct'] = null;



    //affichage si l'utilisateur est un étudiant
    if ($_SESSION['role'] == '1') {

		foreach ($simulation as $s) {
			echo "<div class='item'> <h3><strong>" . $s['nom'] . "</strong></h3>";

            $autor = SelectIdCreateur($s['idCreateur'], $db); 

			echo "<p><strong>Auteur du scénario : </strong>" . $autor['nom'] . " " . $autor['prenom'] . "</p>"
	?>
	<!--Les 3 boutons doivent être affiché pour chaque scénarios -->
	<div class="button">
		<form method="POST">
			<input type="hidden" name="idE" value=<?php echo $s['idScenario'] ?> />
			<?php 

			//$access = SelectAccess($s['idScenario'], $_SESSION['idUtil'], $db);
			$access = selectWhere("*", "simuaccess", "idScenario  = ? && idUtilisateur = ?", array($s['idScenario'], $_SESSION['idUtil']), true, $db);

			//vérifie si l'utilisateur peut réaliser un scénario et vérifie la clé
			if ($access == null) { //L'étudiant à encore accès au scénario
				echo "<input type='password' name='cle' placeholder='Entrer le mot de passe si nécessaire'>";
				echo "<br>";
				echo "<input type='submit' name='rea' value='Lancer le scénario' class='bouton'/>";
			}
			else { //L'étudiant n'as plus l'accès au scénario
			    echo "<input type='submit' name='correct' value='visualiser la correction' class='bouton' />";
			}
			?>

			</div> <!--Fin de la div 'item'-->
		</form>
	</div>
	<br><br>
	<?php } ?>


	<?php
    }

    if (isset($_POST['rea'])) {
	    rea($_POST['idE'], $_POST['cle'], $_SESSION['idUtil'], 'realiser.php', $db);
    }

    if(isset($_POST['correct'])) {
		$_SESSION['correct'] = 'on';
		correct($_POST['idE'], 'correctionSimu.php');
	}

    //affichage si l'utilisateur est un enseignant
    if ($_SESSION['role'] == '2') {

    ?>
	<form method='POST'>
		<input type="submit" name='creer' value="Créer scénario" class="bouton cree">
	</form>
	</div>
	<br><br>
	<!--Mets de l'espace entre le bouton "crée scénario" et les scénarios-->

	<!--Le nom des scénarios-->
	<?php

	    foreach ($simulation as $s):
			echo "<form method='POST'>";
		    echo "<div class='item'> <p>" . $s['nom'] . "</p>";
			echo "<p><strong>Auteur du scénario : </strong>" . $_SESSION['nom'] . " " . $_SESSION['prenom'] . "</p>";
			echo "<p><strong>Etat du scénario : </strong>";
			if ($s['etat'] == 0) {
				echo "En cours de création</p>";
			} else {
			echo "Publié</p>";
			}
			
    ?>

	<!--Les 3 boutons doivent être affiché pour chaque scénarios -->
		<input type="hidden" id="id" name="id" value=<?php echo $s['idScenario'] ?> />
		<input class="bouton" type="submit" name="corriger" value="Corriger" class="button">
		<?php if($s['etat'] == 0): ?>
			<input class="bouton" type="submit" name="modifier" value="Modifier" class="button">
		<?php endif; ?>
		<input class="bouton" type="submit" name="supprimer" value="Supprimer" class="button">
	<br><br>
	</form>
	</div>
	<?php endforeach; ?>
		

	<?php
    }

    if (isset($_POST['creer'])) {
		creer($_POST['name'], $_POST['acces'], $etat, $_POST['description'], $_SESSION['idUtil'], "creerSimu.php", $db);
    }

    if (isset($_POST['corriger'])) {
	    correct($_POST['id'], "correction.php");
    }

    if (isset($_POST['modifier'])) {
        modifier($_POST['id'], "modification.php");
    }

    if (isset($_POST['supprimer'])) {
        supprimer($_SESSION['idScenario'], $_SESSION['idUtil'], $_POST['id'], "Simulation.php", $db);
    }
    ?>
	

</body>

</html>