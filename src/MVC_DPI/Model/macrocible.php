<?php

session_start();

error_reporting(E_ALL);
ini_set("display_errors", 1);


/**
 * Fonction pour insérer les valeurs dans le DPI, peu importe la table
 * 
 * PHP version 8
 * 
 * @version 2.0
 * @author Anthony WILLIAME <anthony.williame@uphf.fr>
 * @author Thomas Sandra <Thomas.Sandra@uphf.fr>
 * 
 * @param string $insert Le nom de la table dans laquelle les valeurs seront insérées
 * @param string $nbValues La chaîne de caractères contenant les placeholders pour les valeurs à insérer
 * @param array $values Un tableau contenant les valeurs à insérer, qui seront liées aux placeholders dans l'ordre où elles apparaissent dans le tableau
 * @param PDO $db La connexion à la base de données à utiliser pour exécuter la requête
 */
function insertDPI($insert, $nbValues, $values,$db){
    // Préparation de la requête INSERT avec placeholders pour les valeurs à insérer
    $sql=$db->prepare("INSERT INTO " . $insert . " VALUES " . $nbValues);

    // Exécution de la requête préparée avec les valeurs fournies
    $sql->execute($values);
}

//fonction qui insert dans la BDD les données de la page macrocible 
function insertDPIMacrocible($ipp, $nom, $prenom, $ddn, $poids, $age, $taille, $iep, $dde, $dds, $lieuHP, $db) {
    $idscenario=$_SESSION['idScenario'];
    //valeur pour insérer dans la table patient
    $_SESSION['ipp']=$ipp;

    //insert dnas la table patient	
    insertDPI("patient(ipp,idScenario,nom,prenom,ddn,poids,age,taille,iep,dde,dds,lieuHP)","(?,?,?,?,?,?,?,?,?,?,?,?)",array($ipp,$idscenario,$nom,$prenom,$ddn,$poids,$age,$taille,$iep,$dde,$dds,$lieuHP),$db);
}



//fonction qui insert dans la table donneesadministratives 
function insertDPIDonneesAdministratives($idscenario, $ipp, $adresse, $tel_perso, $tel_pro, $pap, $pap_tel, $pc, $lien_p, $formulaire_signe, $db) {        
        //Insert les valeurs dans la table donnees administrative
        insertDPI("donneesadministratives (ipp,idScenario,adresse,tel_perso,tel_pro,pap,pap_tel,pc,lien_p,formulaire_signe)","(?,?,?,?,?,?,?,?,?,?)",array($ipp,$idscenario,$adresse,$tel_perso,$tel_pro,$pap,$pap_tel,$pc,$lien_p,$formulaire_signe),$db);
}


//fonction qui insert dans la table donnees_sociales 
function insertDPIDonnees_sociales($idscenario, $ipp, $mesure_protection, $suivi_assistant_sociale, $mode_vie, $db) {
        //Sinère les valeurs dans la table donnees sociales
        insertDPI("donnees_sociales(ipp,idScenario,mesure_protection,suivi_assistant_sociale,mode_vie)","(?,?,?,?,?)",array($ipp,$idscenario,$mesure_protection,$suivi_assistant_sociale,$mode_vie),$db);
}

//fonction qui select la table patient 
function selectDPIPatientMacrocible($db) {
    $sql=$db->prepare("SELECT * FROM patient WHERE ipp=?");
    $sql->execute(array($_SESSION['ipp']));
    $patient = $sql->fetch();

    return $patient;
}

//fonction qui select la table donneesadministratives
function selectDPIDonneesadministrativesMacrocible($db) {   
    $sql1=$db->prepare("SELECT * FROM donneesadministratives WHERE ipp=?");
    $sql1->execute(array($_SESSION['ipp']));
    $donneesadministratives = $sql1->fetch();

    return $donneesadministratives;
}

//fonction qui select la table donnees_sociales
function selectDPIdonnees_socialesMacrocible($db) {
    $sql2=$db->prepare("SELECT * FROM donnees_sociales WHERE ipp=?");
    $sql2->execute(array($_SESSION['ipp']));
    $donnees_sociales = $sql2->fetch();

    return $donnees_sociales;
}

//fonction qui select la table donneesphysiquespsychologiques
function selectDPIdonneesphysiquespsychologiquesMacrocible($db) {
    $sql3=$db->prepare("SELECT * FROM donneesphysiquespsychologiques WHERE ipp=?");
    $sql3->execute(array($_SESSION['ipp']));
    $donneesphysiquespsychologiques = $sql3->fetch();

    return $donneesphysiquespsychologiques;
}

//fonction qui select la table informationsmedicale
function selectDPIinformationsmedicaleMacroible($db) {
    $sql4=$db->prepare("SELECT * FROM informationsmedicale WHERE ipp=?");
    $sql4->execute(array($_SESSION['ipp']));
    $informationsmedicale = $sql4->fetch();

    return $informationsmedicale;
}

//fonction qui select la table donneesmedicales
function selectDPIdonneesmedicalesMacroible($db) { 
    $sql5=$db->prepare("SELECT * FROM donneesmedicales WHERE ipp=?");
    $sql5->execute(array($_SESSION['ipp']));
    $donneesmedicales = $sql5->fetch();

    return $donneesmedicales;
}

//fonction qui select la table traitementdomicile
function selectDPItraitementdomicileMacroible($db) { 
    $sql6=$db->prepare("SELECT * FROM traitementdomicile WHERE ipp=?");
    $sql6->execute(array($_SESSION['ipp']));
    $traitementdomicile = $sql6->fetch();

    return $traitementdomicile;
}

//fonction qui select la table macrocibleentree
function selectDPImacrocibleentreeMacrocible($db) { 
    $sql7=$db->prepare("SELECT * FROM macrocibleentree WHERE ipp=?");
    $sql7->execute(array($_SESSION['ipp']));
    $macrocibleentree = $sql7->fetch();

    return $macrocibleentree;
}

function insertLogMacrocible($db) {
    $str = "Création du DPI du patient " . $_SESSION['ipp'] . " par le prof";
    insertLOG(array($_SESSION['idUtil'], $str), $db);
}

?>