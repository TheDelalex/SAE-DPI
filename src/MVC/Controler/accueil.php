<?php
/**
 * Page d'accueil qui recense les boutons pour naviguer ainsi que quelques informations utiles.
 * 
 * PHP version 8
 * @author Nathan LERMIGEAUX <nathan.lermigeaux@uphf.fr>
 * @author Thomas Sandra <Thomas.Sandra@uphf.fr>
 * @version 1.0
 */
require("../Model/connexion_DB.php"); // Importe le fichier connexion_DB.php du dossier Model
require("../Model/functions.php"); // Importe le fichier functions.php du dossier Model
require("functions.php"); // Importe le fichier functions.php du dossier courant (probablement le dossier Controller)

$nbMailsNonLus = selectRowCount("*", "mail", "lu = ? AND destinataire = ?", array(0, $_SESSION['idUtil']), $db); // Appelle la fonction number() du fichier functions.php importé précédemment, en passant la variable $db en paramètre et stocke le résultat dans $nbMailsNonLus

require("../View/accueil.php"); // Importe la vue accueil.php du dossier View
?>