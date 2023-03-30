<?php
/**
 * Page contenant les fonctions - requêtes des autres fonctionnalités du site
 * @version 1.0
 * @author Thomas Sandra <Thomas.Sandra@uphf.fr>
 * @author Delloue Alexandre <alexandre.delloue@uphf.fr>
 * @author Williame Anthony <Anthony.Williame@uphf.fr>
 */
session_start();

function number($db) {
    $selectMailsNonLus = $db->prepare("SELECT * FROM mail WHERE lu = ? AND destinataire = ?");
    $selectMailsNonLus->execute(array(0, $_SESSION['idUtil']));
    return $selectMailsNonLus->rowCount();
}

?>