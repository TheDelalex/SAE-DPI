<?php
require("../Model/connexion_DB.php");
require("../Model/functions.php");
require("functions.php");

$nbMailsNonLus = number($db);

require("../View/accueil.php");

?>