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
?>


<!DOCTYPE html>
<html>

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="website icon" href="../visu/UPHF_logo.png">
	<link rel="stylesheet" href="../visu/simulation.css">
	<title>Simulation</title>
</head>

<body>
	<?php
    include '../visu/Banniere.html';
    ?>
	<h1>Simulation</h1>
	<?php
    require("../fonctions/functions.php");
    require("../fonctions/connexion_DB.php"); // importation de la base de données
    session_start(); // commencement de la session
    //error_reporting(E_ALL);
    //ini_set("display_errors", 1);

    $_SESSION['correction'] = 'off';
    $_SESSION['visu'] = 'off';

    //affichage si l'utilisateur est un étudiant
    if ($_SESSION['role'] == '1') {
	    $selectSimulation = $db->prepare("SELECT * FROM simulation WHERE etat=1");
	    $selectSimulation->execute();
	    $simulation = $selectSimulation->fetchAll();
    ?>

	<?php
		foreach ($simulation as $s) {
			echo "<div class='item'> <h3><strong>" . $s['nom'] . "</strong></h3>";
			$util = $db->prepare("SELECT * FROM utilisateur WHERE idUtil=?");
			$util->execute(array($s['idCreateur']));
			$autor = $util->fetch();
			echo "<p><strong>Auteur du scénario : </strong>" . $autor['nom'] . " " . $autor['prenom'] . "</p>"
	?>
	<!--Les 3 boutons doivent être affiché pour chaque scénarios -->
	<div class="button">
		<form method="POST">
			<input type="hidden" name="idE" value=<?php echo $s['idScenario'] ?> />
			<?php 
			$query = $db->prepare("SELECT * FROM simuaccess WHERE idScenario = ? AND idUtilisateur = ?");
			$query->execute(array($s['idScenario'], $_SESSION['idUtil']));
			$access = $query->fetch();

			//vérifie si l'utilisateur peut réaliser un scénario et vérifie la clé
			if ($access['access'] == null) { //L'étudiant à encore accès au scénario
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
	    $_SESSION['idScenario'] = $_POST['idE'];

	    $scenarios = $db->prepare("SELECT * FROM simulation WHERE idScenario = ?");
	    $scenarios->execute(array($_POST['idE']));
	    $scenario = $scenarios->fetch();
	    if ($scenario['cle'] == $_POST['cle']) {
			$str = "Lancement du scénario " . $_SESSION['idScenario'] . " par l'étudiant";
			insertLOG(array($_SESSION['idUtil'], $str), $db);
		    page('realiser.php');
	    } else {
		    echo "Ce n'est pas la bonne clé pour ce scénario.";
	    }
    }

    if(isset($_POST['correct'])) {
    	$_SESSION['idScenario'] = $_POST['idE'];
    	$_SESSION['visu'] = 'on';
    	page('correctionSimu.php');
    }

    //affichage si l'utilisateur est un enseignant
    if ($_SESSION['role'] == '2') {
	    $selectSimulation = $db->prepare("SELECT * FROM simulation WHERE etat=1 or idCreateur=?");
	    $selectSimulation->execute(array($_SESSION['idUtil']));
	    $simulation = $selectSimulation->fetchAll();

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
	    $mdp = $_POST['acces'];
	    $name = $_POST['name'];
	    $idC = $_SESSION['idUtil'];
	    $desc = $_POST['description'];
	    addScenario($name, $mdp, $etat, $desc, $idC, $db);
	    page("creerSimu.php");
    }

    if (isset($_POST['corriger'])) {
	    $_SESSION['idScenario'] = $_POST['id'];
	    $_SESSION['correction'] = 'on';
	    page("correction.php");
    }

    if (isset($_POST['modifier'])) {
	    $_SESSION['idScenario'] = $_POST['id'];
	    page("modification.php");
    }

    if (isset($_POST['supprimer'])) {
	    $id = $_POST['id'];
		$str = "Suppression du scénario par l'enseignant : " . $_SESSION['idScenario'];
		insertLOG(array($_SESSION['idUtil'], $str), $db);

	    deleteSimu($id, $db);
	    page("Simulation.php");
    }
    ?>

</body>

</html>