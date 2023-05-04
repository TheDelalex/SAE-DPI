<?php
/**
 * 
 * Page permettant le choix du DPI et d'en ajouter un a la smiluation
 * 
 * PHP version 8
 * 
 * @version 1.0
 * @author Anthony Williame <anthony.williame@uphf.fr>
 * @author Alexandre Delloue <alexandre.delloue@uphf.fr>
 */

// Inclure les fonctions
require_once("../Model/connexion_DB.php");
require_once("../Model/selectionDPI.php");

error_reporting(E_ALL);
ini_set("display_errors", 0);
?>
<html>
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sélection du DPI</title>
    <link rel="stylesheet" href="../View/CSS/selectionDPI.css">
</head>
<body>
    <?php
        include '../View/Banniere.html';
        $_SESSION['etu'] = null;
        $_SESSION['ipp'] = null;
        $sql = $db->prepare("SELECT * from patient WHERE idScenario = ?");
        $sql->execute(array($_SESSION['idScenario']));
        $patient = $sql->fetchAll();
        //pour chaque patient, on regarde si ce patient est déjà dans la base de donnée de l'étudiant, si ce n'est pas le cas, on l'ajoute
        if($_SESSION['role'] == 1 || $_SESSION['correction'] != "off") {
        foreach($patient as $p) {
            $query = $db->prepare("SELECT * FROM patientsimu WHERE ipp = ? AND idScenario = ? AND idUtilisateur = ?");
            if($_SESSION['correction'] == "off") {
                $query->execute(array($p['ipp'], $_SESSION['idScenario'], $_SESSION['idUtil']));
            } else {
                $query->execute(array($p['ipp'], $_SESSION['idScenario'], $_SESSION['userId']));
            }
            $res = $query->fetch();
            if($res == null) {
                insertDPI("patientsimu(ipp,idScenario,idUtilisateur,etat,nom,prenom, ddn,poids,age,taille,iep,dde,dds,lieuHP)", "(?,?,?,?,?,?,?,?,?,?,?,?,?,?)", array($p['ipp'], $_SESSION['idScenario'], $_SESSION['idUtil'], 1, $p['nom'], $p['prenom'], $p['ddn'], $p['poids'], $p['age'], $p['taille'], $p['iep'], $p['dde'], $p['dds'], $p['lieuHP']),$db);
            }
        }
        $query = $db->prepare("SELECT * FROM patientsimu WHERE idScenario = ? AND idUtilisateur = ?");
        $query->execute(array($_SESSION['idScenario'], $_SESSION['idUtil']));
        $patient = $query->fetchAll();
    }
    ?>




    <h1>Sélection du DPI</h1>

    <?php if($_SESSION['correction'] == "off"): ?>
        <form method="POST" class="cree_dpi">
            <input type="submit" value="Retour" name="retour" class="bouton">
            <input type="submit" value="Créer un DPI" name="creerDPI" class="bouton">
        </form>
    <?php endif; ?>
    <form method="POST" class="form_main">
        <table class="tableau">
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Date de naissance</th>
                    <th>ipp</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($patient as $patients){ ?>
                    <tr class="info">
                        <td><?php echo $patients['nom'] ?></td>
                        <td><?php echo $patients['prenom'] ?></td>
                        <td><?php echo $patients['ddn'] ?></td>
                        <td><?php echo $patients['ipp'] ?></td>
                        <input type="hidden" name="id" value=<?php echo $patients['ipp']; ?>>
                        <?php if($patients['etat'] == 0 && $_SESSION['correction'] == "off"): ?>
                            <td><input class="bouton" type="submit" value="Supprimer le DPI" name="suppDPI"></td>
                        <?php endif; ?>
                        <td><input class="bouton" type="submit" <?php echo $_SESSION['correction'] == "off" ? "value = Modifier le DPI" : "value = Corriger le DPI"; ?> name="modifDPI"></td>
                        <?php 
                        $select = $db->prepare("SELECT commentaire FROM patientsimu WHERE idUtilisateur = ? AND idScenario = ? AND ipp = ?");
                        $select->execute(array($_SESSION['idUtil'], $_SESSION['idScenario'], $_SESSION['ipp']));
                        $commentaires = $select->fetchAll();
                        $commentaire = $commentaires[0]['commentaire'];
                        if($_SESSION['correction'] != "off" && $_SESSION['role'] == 2): ?>
                            <form method="POST">
                                <input type="text" name="commentaire" placeholder="Entrez un commentaire si vous le souhaitez..." <?php echo $commentaire == null ? "" : "value = ".$commentaire; ?> />
                                <input type="submit" name="submit" value="Enregistrer le commentaire" />
                            </form>
                        <?php elseif($_SESSION['correction'] != "off" && $_SESSION['role'] == 1): ?>
                            <p><?php echo $commentaire; ?></p>
                        <?php endif; ?>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </form>

    <?php
    
        if(isset($_POST['retour'])) {
            if($_SESSION['role'] == 2) {
                pageSelectionDPI("creerSimu.php");
            }
            else {
                pageSelectionDPI("realiser.php");
            }
        }

        if (isset($_POST['creerDPI'])) {
            if($_SESSION['role'] == 1) {
                $_SESSION['etu'] = "oui";
            }
            header("Location: macrocible.php");
        }

        if(isset($_POST['modifDPI'])){
            $_SESSION['ipp'] = $_POST['id'];
            if($_SESSION['correction'] != "off") {
                $update = $db->prepare("UPDATE diagrammesimu SET commentaire = ? WHERE ipp = ? AND idScenario = ? AND idUtilisateur = ?");
                $update->execute(array($_POST['commentaire'], $_SESSION['ipp'], $_SESSION['idScenario'], $_SESSION['idUtil']));
            }
            pageSelectionDPI("../back/observation_medicales.php");
        }

        if(isset($_POST['suppDPI'])) {
            $delete = $db->prepare("DELETE FROM patient WHERE ipp = ? AND idScenario = ?");
            $delete->execute(array($_POST['id'], $_SESSION['idScenario']));
            pageSelectionDPI("selectionDPI.php");
            insertLOG(array($_SESSION['idUtil'], "Suppression du DPI"), $db);
        }

        if(isset($_POST['submit'])) {
            $update = $db->prepare("UPDATE diagrammesimu SET commentaire = ? WHERE ipp = ? AND idScenario = ? AND idUtilisateur = ?");
            $update->execute(array($_POST['commentaire'], $_SESSION['ipp'], $_SESSION['idScenario'], $_SESSION['idUtil']));
            pageSelectionDPI('selectionDPI.php');
        }
    ?>
</body>
</html>