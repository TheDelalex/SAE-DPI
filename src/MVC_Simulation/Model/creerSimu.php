<?php

session_start();

error_reporting(E_ALL);
ini_set("display_errors", 1);


/**
 * Ajoute une nouvelle question à la table "questions" de la base de données
 * 
 * @version 1.0
 * @author Anthony Williame <Anthony.williame@uphf.fr>
 * @param string $question La question à ajouter
 * @param int $idScenario L'ID du scénario auquel la question appartient
 * @param pdo $db L'objet PDO représentant la connexion à la base de données
 */
function addQuestions($question,$idScenario, $db):void{
    // Prépare la requête d'insertion de la nouvelle question dans la table "questions"
    $insertQuestion=$db->prepare("INSERT INTO questions(idScenario,Qscenario) VALUES (?,?)");

    // Exécute la requête avec les valeurs de $idScenario et $question
    $insertQuestion->execute(array($idScenario,$question));
}


//Récupère les informations du formulaire et met à jour les informations 
function updateScenarioInfos($acces, $name, $idUtil, $description, $etat, $db) {
  // Récupère les données du formulaire
  $mdp = $acces;
  $idC= $idUtil;
  $desc= $description;
  // Vérifie si la case "publier" a été cochée
  if($etat=='on'){
      $etat=1;
  }
  // Sinon, la simulation restera privée
  else{
      $etat=0;
  }
  // Si aucun nom n'a été entré, utilise un nom par défaut
  if ($name==null){
      $name="ScenarioSansNom";
  }
  // Récupère l'ID du dernier scénario créé
  $sql_requete=$db->prepare("SELECT max(idScenario) FROM simulation");
  $sql_requete->execute();
  $idscenario=$sql_requete->fetch()[0];
  // Met à jour les informations du scénario avec les données du formulaire
  $sql=$db->prepare("UPDATE simulation SET nom=?,cle=?,etat=?,`description`=? WHERE idScenario=?");
  $sql->execute(array($name,$mdp,$etat,$desc,$idscenario));

  return $idscenario;

}



?>