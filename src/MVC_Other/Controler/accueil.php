<?php
require("../Model/connexion_DB.php");
require("../Model/functions.php");

function userConnected() {
    if($_SESSION['role'] == 3) {
        return 'BanniereAdmin.html';
    } else {
        return 'Banniere.html';
    }
}

$nbMailsNonLus = number($db);

require("../View/accueil.php");

?>