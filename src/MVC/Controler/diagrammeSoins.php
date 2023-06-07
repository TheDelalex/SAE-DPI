<?php

// Inclure les fonctions
require_once("../Model/connexion_DB.php");
require_once("../Model/functions.php");
require("functions.php");

error_reporting(E_ALL);
ini_set("display_errors", 1);

if(session_cache_expire() == 0) {
    session_destroy();
}

// Récupération de l'historique des soins du patient depuis la base de données
$soins = selectWhere("*", "historiquesoins", "ipp = ? AND idScenario = ?", array($_SESSION['ipp'], $_SESSION['idScenario']), true, $db);

// Si l'utilisateur est un étudiant, on copie les données de la table professeur dans la table des étudiants
if($_SESSION['role'] == 1 || $_SESSION['correction'] != "off") {
    foreach($soins as $s) {
        $res = selectWhere("*", "historiquesimu", "ipp = ? AND idScenario = ? AND idUtilisateur = ?", array($s['ipp'], $_SESSION['idScenario'], $_SESSION['idUtil']), false, $db);
        // Si l'étudiant n'a pas encore de données dans sa table, on les copie depuis la table du professeur
        if($res == null) {
            foreach($soins as $s) {
                // Insertion des données dans la table des étudiants
                insertInto("historiquesimu(soin, ipp, idScenario, idUtilisateur)", "(?, ?, ?, ?)", array($s['soin'], $s['ipp'], $s['idScenario'], $_SESSION['idUtil']), $db);
            }
        }
    }
    // Récupération de l'historique des soins du patient depuis la table des étudiants
    $soins = selectWhere("*", "historiquesimu", "ipp = ? AND idScenario = ? AND idUtilisateur = ?", array($_SESSION['ipp'], $_SESSION['idScenario'], $_SESSION['idUtil']), true, $db);
}

// Sélection des valeurs pour chaque heure de chaque date pour le patient
$heures = selectWhere("*", "diagrammesoins", "ipp = ? AND idScenario = ? ORDER BY `date`", array($_SESSION['ipp'], $_SESSION['idScenario']), true, $db);

// Si l'utilisateur est un étudiant, on copie les données de la table du professeur dans la table des étudiants
if($_SESSION['role'] == 1 || $_SESSION['correction'] != "off") {
    foreach($heure as $h) {
        $res = selectWhere("*", "diagrammesimu", "ipp = ? AND idScenario = ? AND idUtilisateur = ?", array($h['ipp'], $_SESSION['idScenario'], $_SESSION['idUtil']), false, $db);

        // Si l'étudiant n'a pas encore de données dans sa table, on les copie depuis la table du professeur
        if($res == null) {
            foreach($heures as $h) {
                // Insertion des données dans la table des étudiants
                insertInto("diagrammesimu(ipp,idScenario,idUtilisateur,date,heure,TA,Pls,ECG,SaO2,FR,O2,T_C,Glasgow,EVA,Algoplus,CatheterVeineuxPeriph,SurveillancePerfusion,Pansement,SondageUrinaire,SurveillanceGlycemique,BasDeContention,Autre,Selles,Gaz,Urines,ToiletteLavaboLit_P_C,Douche,Bain,RefectionLit_P_C,Change_P_C,SoinBouche,PreventionEscarre,ChangementPosition,Matelas,AJeun,SurveillanceHydratation,SurveillanceAlimentation,Regime,AideRepas,AideMarche,AideLever,AideCoucher,MiseAuFeuteuil,BarriereLit_P_T,BarriereLitConfort,SurveillanceContention,AccueilInformation,EntretienInfirmier,ToucherMassage,Initiales)","(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)",array($h['ipp'],$h['idScenario'],$_SESSION['idUtil'],$h['date'],$h['heure'],$h['TA'],$h['Pls'], $h['ECG'], $h['SaO2'], $h['FR'], $h['O2'], $h['T_C'], $h['Glasgow'], $h['EVA'], $h['Algoplus'], $h['CatheterVeineuxPeriph'], $h['SurveillancePerfusion'], $h['Pansement'], $h['SondageUrinaire'], $h['SurveillanceGlycemique'], $h['BasDeContention'], $h['Autre'], $h['Selles'], $h['Gaz'], $h['Urines'], $h['ToiletteLavaboLit_P_C'], $h['Douche'], $h['Bain'], $h['RefectionLit_P_C'], $h['Change_P_C'], $h['SoinBouche'], $h['PreventionEscarre'], $h['ChangementPosition'], $h['Matelas'], $h['AJeun'], $h['SurveillanceHydratation'], $h['SurveillanceAlimentation'], $h['Regime'], $h['AideRepas'], $h['AideMarche'], $h['AideLever'], $h['AideCoucher'], $h['MiseAuFeuteuil'], $h['BarriereLit_P_T'], $h['BarriereLitConfort'], $h['SurveillanceContention'], $h['AccueilInformation'], $h['EntretienInfirmier'], $h['ToucherMassage'], $h['Initiales']),$db);
            }
        }
    }

    // Récupération des données de chaque heure de chaque date depuis la table des étudiants
    $heures = selectWhere("*", "diagrammesimu", "ipp = ? AND idScenario = ? AND idUtilisateur = ? ORDER BY `date`", array($_SESSION['ipp'], $_SESSION['idScenario'], $_SESSION['idUtil']), true, $db);
}

$v = selectWhere("*", "patient", "ipp = ?", array($_SESSION['ipp']), false, $db);

function addCol($date, $page) {
    if($_SESSION['dde'] != date('Y-m-d', strtotime($date['dds']. ' + 1 day'))) {
        $_SESSION['heure'] = "08:00";
        $_SESSION['i'] = 1;
        page($page);
    }
}

function modif($id, $page) {
    $_SESSION['idSoins'] = $id;
    page($page);
}

function submit($commentaire, $page, $db) {
    updateWhere("diagrammesimu", "commentaire = ?", "ipp = ? AND idScenario = ? AND idUtilisateur = ?", array($commentaire, $_SESSION['ipp'], $_SESSION['idScenario'], $_SESSION['idUtilisateur']), $db);
    page($page);
}

require_once("../View/diagrammeSoins.php");


?>