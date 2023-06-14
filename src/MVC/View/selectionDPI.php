<html>
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sélection du DPI</title>
    <link rel="stylesheet" href="../View/selectionDPI.css">
</head>
<body>
    <?php
        require(userConnected());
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
                        <td><input class="bouton" type="submit" <?php echo $_SESSION['correction'] == "off" ? "value = Modifier le DPI" : "value = Corriger le DPI"; ?> name="modifDPI" class="modifDPI"></td>
                        <?php 
                        $commentaires = selectCommentaire($_SESSION['idUtil'], $_SESSION['idScenario'], $_SESSION['ipp'], $db);
                        $commentaire = $commentaires[0]['commentaire'];
                        if($_SESSION['correct'] != "off" && $_SESSION['role'] == 2): ?>
                            <form method="POST">
                                <input type="text" name="commentaire" placeholder="Entrez un commentaire si vous le souhaitez..." <?php echo $commentaire == null ? "" : "value = ".$commentaire; ?> />
                                <input type="submit" name="submit" value="Enregistrer le commentaire" />
                            </form>
                        <?php elseif($_SESSION['correct'] != "off" && $_SESSION['role'] == 1): ?>
                            <p><?php echo $commentaire; ?></p>
                        <?php endif; ?>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </form>

    <?php
                                
       if ($_SESSION['correct'] == 'on' ){
            if(isset($_POST['modifDPI'])){
                insertInto("commentaire_correction(id_scenario, id_patient, com_observation_medicales ,com_observation_trans, com_intervenants, com_prescription, com_diagramme_soins, com_biologie)", "(?,?,?,?,?,?,?,?)", array($_SESSION['idScenario'], $_POST['id'], "", "", "", "", "", ""), $db);
                modifDPI($_POST['id'], $_SESSION['correction'], array($_POST['commentaire'], $_SESSION['ipp'], $_SESSION['idScenario'], $_SESSION['idUtil']), "observation_medicales.php", $db);
            }
    
        }
    
        if(isset($_POST['retour'])) {
            if($_SESSION['role'] == 2) {
                page("creerSimu.php");
            }
            else {
                page("realiser.php");
            }
        }

        if (isset($_POST['creerDPI'])) {
            creerDPI($_SESSION['role'], "macrocible.php");
        }

        if(isset($_POST['modifDPI'])){
            modifDPI($_POST['id'], $_SESSION['correction'], array($_POST['commentaire'], $_SESSION['ipp'], $_SESSION['idScenario'], $_SESSION['idUtil']), "observation_medicales.php", $db);
        }

        if(isset($_POST['suppDPI'])) {
            suppDPI($_POST['id'], $_SESSION['idScenario'], $db);
        }

        if(isset($_POST['submit'])) {
            submit(array($_POST['commentaire'], $_SESSION['ipp'], $_SESSION['idScenario'], $_SESSION['idUtil']), "selectionDPI.php", $db);
        }
    ?>
</body>
</html>