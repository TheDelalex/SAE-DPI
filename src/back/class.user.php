<?php 

/**
 * Ce fichier permet de stocker les informations de l'utilisateur dans un objet plutôt que dans une session
 * 
 * PHP version 8
 * 
 * @author Nathan Lermigeaux <nathan.lermigeaux@uphf.fr>
 * @version 1.1
 */

class User{
    public $id, $name, $role;
    
    public function login($mail,$password,$db){
    // Si le mail et le mot de passe sont renseignés
    if($mail != null && $password != null) {
        // Sélection des utilisateurs correspondant au mail et au mot de passe
        $selectUser = $db->prepare("SELECT idUtil, nom, 'role' FROM utilisateur where mail = ? and mdp = ?");
        $selectUser->execute(array($mail, $password));
        // Vérification de l'existence de l'utilisateur dans la base de données
        

        // Si l'utilisateur existe
        if($selectUser->rowCount() == 1) {
            // Récupération des informations de l'utilisateur
            $userInfo = $selectUser->fetch();
            // Enregistrement des informations de l'utilisateur dans la session en cours
            $this->id = $userInfo['idUtil'];
            $this->name = $userInfo['nom'];
            $this->role = $userInfo['role'];

            //ajout dans les logs la connexion
            insertLOG(array($_SESSION['idUtil'], "Connexion"), $db);

            // Redirection vers la page d'accueil du site
            page('accueil.php');
        }
    }
    // Affichage du message d'erreur
    echo "Veuillez vérifier votre email ou votre mot de passe.";

    }

    public function getRole(){
        return $this->role;
    }
    
    public function getName(){
        return $this->name;
    }

    public function getId(){
        return $this->id;
    }
}

$User =new User();
?>