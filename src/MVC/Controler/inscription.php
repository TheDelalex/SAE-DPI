<?php
    require_once("../View/inscription.html");
    if(isset($_POST['inscrire'])) {
        VerifFormulaireInscription($_POST['role'], $_POST['nom'], $_POST['prenom'], $_POST['email'], $_POST['mdp'], $_POST['confirm_mdp'], $_POST['profCode'], $db);
    }
?>