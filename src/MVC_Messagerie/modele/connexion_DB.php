<?php
/**
 * Fichier qui connecte à la base de donnée
 * 
 * Ce fichier permet de se connecter à la base de donnée et de l'utiliser dans les autres fichiers PHP du site web. 
 * 
 * PHP version 8
 * 
 * @version 1.0
 * @author Thomas Sandra <thomas.sandra@uphf.fr>
 */
try {
    $db = new PDO('mysql:host=localhost;dbname=sae dpi; charset=utf8', 'root', 'root');
} catch(Exception $e) {
    die('Erreur : ' . $e->getMessage());
}
?>