<?php
/**
 * Fichier qui peut être appelé dans d'autre fichier dans le but de se connecter à la base de donnée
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