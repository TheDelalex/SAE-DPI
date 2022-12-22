<?php

// Vérifie si le paramètre 'path' a été défini dans l'array GET
if(isset($_GET['path'])) {
	// Lit le nom du fichier
	$filename = $_GET['path'];
	// Vérifie si le fichier existe
	if(file_exists($filename)) {
		// Définit les informations d'en-tête
		header('Content-Description: Transfert de fichier');
		header('Content-Type: application/octet-stream');
		header("Cache-Control: no-cache, must-revalidate");
		header("Expires: 0");
		header('Content-Disposition: attachment; filename="'.basename($filename).'"');
		header('Content-Length: ' . filesize($filename));
		header('Pragma: public');

		// Vide le tampon de sortie du système
		flush();

		// Lit la taille du fichier
		readfile($filename);

		// Termine le script
		die();
	} else {
		// Affiche un message d'erreur si le fichier n'existe pas
		echo "Le fichier n'existe pas.";
	}
} else {
	// Affiche un message d'erreur si le nom de fichier n'est pas défini
	echo "Le nom de fichier n'est pas défini.";
}
?>