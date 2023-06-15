-- phpMyAdmin SQL Dump
-- version 5.1.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jun 14, 2023 at 09:06 AM
-- Server version: 5.7.24
-- PHP Version: 8.0.1

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sae dpi`
--

-- --------------------------------------------------------

--
-- Table structure for table `biologie`
--

CREATE TABLE `biologie` (
  `idPatient` int(11) NOT NULL,
  `idImage` int(11) NOT NULL,
  `chemin` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `biologie`
--

INSERT INTO `biologie` (`idPatient`, `idImage`, `chemin`) VALUES
(1, 1, '../Fichiers/1/Biologie/test.pdf'),
(1, 2, '../Fichiers/1/Biologie/UPHF_logo.png'),
(1, 3, '../Fichiers/1/Biologie/Muller.pdf');

-- --------------------------------------------------------

--
-- Table structure for table `checkutilisateur`
--

CREATE TABLE `checkutilisateur` (
  `id` int(11) NOT NULL,
  `prenom` text NOT NULL,
  `nom` text NOT NULL,
  `role` int(11) NOT NULL,
  `mail` text NOT NULL,
  `mdp` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `commentaire_correction`
--

CREATE TABLE `commentaire_correction` (
  `id_commentaire` int(11) NOT NULL,
  `id_scenario` int(11) NOT NULL,
  `id_patient` text,
  `com_observation_medicales` text NOT NULL,
  `com_observation_trans` text NOT NULL,
  `com_intervenants` text NOT NULL,
  `com_prescription` text NOT NULL,
  `com_diagramme_soins` text NOT NULL,
  `com_biologie` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `commentaire_correction`
--

INSERT INTO `commentaire_correction` (`id_commentaire`, `id_scenario`, `id_patient`, `com_observation_medicales`, `com_observation_trans`, `com_intervenants`, `com_prescription`, `com_diagramme_soins`, `com_biologie`) VALUES
(18, 95, 'a', '', '', '', 'aaa', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `courriers`
--

CREATE TABLE `courriers` (
  `idPatient` int(11) NOT NULL,
  `idImage` int(11) NOT NULL,
  `chemin` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `diagrammesimu`
--

CREATE TABLE `diagrammesimu` (
  `id` int(11) NOT NULL,
  `ipp` text NOT NULL,
  `idScenario` int(11) NOT NULL,
  `idUtilisateur` int(11) NOT NULL,
  `date` date NOT NULL,
  `heure` text NOT NULL,
  `TA` text,
  `Pls` text,
  `ECG` text,
  `SaO2` text,
  `FR` text,
  `O2` text,
  `T_C` text,
  `Glasgow` text,
  `EVA` text,
  `Algoplus` text,
  `CatheterVeineuxPeriph` text,
  `SurveillancePerfusion` text,
  `Pansement` text,
  `SondageUrinaire` text,
  `SurveillanceGlycemique` text,
  `BasDeContention` text,
  `Autre` text,
  `Selles` text,
  `Gaz` text,
  `Urines` text,
  `ToiletteLavaboLit_P_C` text,
  `Douche` text,
  `Bain` text,
  `RefectionLit_P_C` text,
  `Change_P_C` text,
  `SoinBouche` text,
  `PreventionEscarre` text,
  `ChangementPosition` text,
  `Matelas` text,
  `AJeun` text,
  `SurveillanceHydratation` text,
  `SurveillanceAlimentation` text,
  `Regime` text,
  `AideRepas` text,
  `AideMarche` text,
  `AideLever` text,
  `AideCoucher` text,
  `MiseAuFeuteuil` text,
  `BarriereLit_P_T` text,
  `BarriereLitConfort` text,
  `SurveillanceContention` text,
  `AccueilInformation` text,
  `EntretienInfirmier` text,
  `ToucherMassage` text,
  `Initiales` text,
  `commentaire` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `diagrammesoins`
--

CREATE TABLE `diagrammesoins` (
  `id` int(11) NOT NULL,
  `ipp` text NOT NULL,
  `idScenario` int(11) NOT NULL,
  `date` date NOT NULL,
  `heure` text NOT NULL,
  `TA` text,
  `Pls` text,
  `ECG` text,
  `SaO2` text,
  `FR` text,
  `O2` text,
  `T_C` text,
  `Glasgow` text,
  `EVA` text,
  `Algoplus` text,
  `CatheterVeineuxPeriph` text,
  `SurveillancePerfusion` text,
  `Pansement` text,
  `SondageUrinaire` text,
  `SurveillanceGlycemique` text,
  `BasDeContention` text,
  `Autre` text,
  `Selles` text,
  `Gaz` text,
  `Urines` text,
  `ToiletteLavaboLit_P_C` text,
  `Douche` text,
  `Bain` text,
  `RefectionLit_P_C` text,
  `Change_P_C` text,
  `SoinBouche` text,
  `PreventionEscarre` text,
  `ChangementPosition` text,
  `Matelas` text,
  `AJeun` text,
  `SurveillanceHydratation` text,
  `SurveillanceAlimentation` text,
  `Regime` text,
  `AideRepas` text,
  `AideMarche` text,
  `AideLever` text,
  `AideCoucher` text,
  `MiseAuFeuteuil` text,
  `BarriereLit_P_T` text,
  `BarriereLitConfort` text,
  `SurveillanceContention` text,
  `AccueilInformation` text,
  `EntretienInfirmier` text,
  `ToucherMassage` text,
  `Initiales` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `diagrammesoins`
--

INSERT INTO `diagrammesoins` (`id`, `ipp`, `idScenario`, `date`, `heure`, `TA`, `Pls`, `ECG`, `SaO2`, `FR`, `O2`, `T_C`, `Glasgow`, `EVA`, `Algoplus`, `CatheterVeineuxPeriph`, `SurveillancePerfusion`, `Pansement`, `SondageUrinaire`, `SurveillanceGlycemique`, `BasDeContention`, `Autre`, `Selles`, `Gaz`, `Urines`, `ToiletteLavaboLit_P_C`, `Douche`, `Bain`, `RefectionLit_P_C`, `Change_P_C`, `SoinBouche`, `PreventionEscarre`, `ChangementPosition`, `Matelas`, `AJeun`, `SurveillanceHydratation`, `SurveillanceAlimentation`, `Regime`, `AideRepas`, `AideMarche`, `AideLever`, `AideCoucher`, `MiseAuFeuteuil`, `BarriereLit_P_T`, `BarriereLitConfort`, `SurveillanceContention`, `AccueilInformation`, `EntretienInfirmier`, `ToucherMassage`, `Initiales`) VALUES
(4, '9068', 1, '2019-06-01', '14:00', '17/10', '83', '', '94 %', '20', '', '37°2', '', '6', '', '', '', '', '', '1,12', '', '', '', '', 'X', '', '', '', '', '', '', '', '', '', '', '', 'X', 'X', '', 'X', '', '', 'X', '', '', '', 'X', 'X', '', 'TS/MM'),
(5, '9068', 1, '2019-06-01', '20:00', '14/8', '76', '', '95 %', '19', '', '37°', '', '6', '', '', '', '', '', '1,28', '', '', '', 'X', '', '', '', '', '', '', '', '', '', '', '', 'X', 'X', 'X', '', '', '', 'X', '', '', '', '', '', '', '', 'TS/MM'),
(6, '9068', 1, '2019-06-02', '08:00', '13/8', '72', '', '96 %', '17', '-', '36°9', '-', '4', '-', '', '', 'X', '', '1,39', 'X', '', '', 'X', 'X', 'P', '', '', 'X', '', '', 'X', '', '', '', '', '', 'X', '', '', 'X', '', '', '', '', '', '', '', '', 'AB/AL'),
(7, '9068', 1, '2019-06-02', '12:00', '', '', '', '', '', '', '', '', '1', '', '', '', '', '', '1,28', '', '', 'X', '', 'X', '', '', '', '', '', '', '', '', '', '', 'X', 'X', 'X', '', 'X', '', '', 'X', '', '', '', '', '', '', 'AB/AL'),
(8, '9068', 1, '2019-06-02', '20:00', '13/7', '70', '', '', '', '', '', '', '3', '', '', '', '', '', '1,15', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', 'X', 'X', '', '', '', 'X', '', '', '', '', '', '', '', 'ER/MM'),
(9, '9068', 1, '2019-06-03', '08:00', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', ''),
(10, '9068', 1, '2019-06-03', '12:00', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(11, '9068', 1, '2019-06-03', '20:00', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(12, '1', 16, '2022-11-08', '08:00', '1', '1', '1', '1', '1', '1', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '1', '', '', '', '', '', '', '1', '1', '1', '', '', '', ''),
(13, '1', 16, '2022-11-08', '12:00', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(14, '1', 16, '2022-11-08', '20:00', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(15, '1', 20, '2022-11-08', '08:00', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(16, '1', 20, '2022-11-08', '12:00', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(17, '1', 20, '2022-11-08', '20:00', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `donneesadministratives`
--

CREATE TABLE `donneesadministratives` (
  `ipp` text NOT NULL,
  `idScenario` int(11) NOT NULL,
  `adresse` text NOT NULL,
  `tel_perso` text NOT NULL,
  `tel_pro` text NOT NULL,
  `pap` text NOT NULL,
  `pap_tel` text NOT NULL,
  `pc` text NOT NULL,
  `lien_p` text NOT NULL,
  `formulaire_signe` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `donneesadministratives`
--

INSERT INTO `donneesadministratives` (`ipp`, `idScenario`, `adresse`, `tel_perso`, `tel_pro`, `pap`, `pap_tel`, `pc`, `lien_p`, `formulaire_signe`) VALUES
('a', 14, 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a'),
('aa', 17, 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a'),
('1', 18, '1', '1', '1', '1', '1', '1', '1', '1'),
('a', 19, 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a'),
('1', 19, '1', '1', '1', '1', '1', '1', '1', '1'),
('1', 19, '1', '1', '1', '1', '11', '1', '1', '1'),
('1', 19, '1', '1', '1', '1', '1', '1', '1', '1'),
('12', 19, '1', '11', '1', '1', '1', '1', '1', '1'),
('a', 19, 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a'),
('1', 20, '1', '1', '1', '1', '1', '1', '1', '1');

-- --------------------------------------------------------

--
-- Table structure for table `donneesmedicales`
--

CREATE TABLE `donneesmedicales` (
  `ipp` text NOT NULL,
  `idScenario` int(11) NOT NULL,
  `allergies` text NOT NULL,
  `antecedents` text NOT NULL,
  `obstetricaux` text NOT NULL,
  `medicaux` text NOT NULL,
  `chirurgicaux` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `donneesmedicales`
--

INSERT INTO `donneesmedicales` (`ipp`, `idScenario`, `allergies`, `antecedents`, `obstetricaux`, `medicaux`, `chirurgicaux`) VALUES
('a', 14, 'a', 'a', 'a', 'a', 'a'),
('aa', 17, 'a', 'a', 'aa', 'a', 'a'),
('1', 18, '1', '1', '1', '1', '1'),
('a', 19, 'a', 'a', 'a', 'a', 'a'),
('1', 19, '1', '1', '1', '1', '1'),
('1', 19, '1', '1', '1', '1', '1'),
('1', 19, '1', '1', '1', '1', '1'),
('12', 19, '1', '1', '1', '1', '1'),
('a', 19, 'a', 'a', 'a', 'aa', 'a'),
('1', 20, '1', '1', '1', '1', '1');

-- --------------------------------------------------------

--
-- Table structure for table `donneesphysiquespsychologiques`
--

CREATE TABLE `donneesphysiquespsychologiques` (
  `ipp` text NOT NULL,
  `idScenario` int(11) NOT NULL,
  `infos` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `donneesphysiquespsychologiques`
--

INSERT INTO `donneesphysiquespsychologiques` (`ipp`, `idScenario`, `infos`) VALUES
('a', 14, 'a'),
('aa', 17, 'a'),
('1', 18, '1'),
('a', 19, 'a'),
('1', 19, '1'),
('1', 19, '1'),
('1', 19, '1'),
('12', 19, '1'),
('a', 19, 'a'),
('1', 20, '1');

-- --------------------------------------------------------

--
-- Table structure for table `donnees_sociales`
--

CREATE TABLE `donnees_sociales` (
  `ipp` text NOT NULL,
  `idScenario` int(11) NOT NULL,
  `mesure_protection` text NOT NULL,
  `suivi_assistant_sociale` text NOT NULL,
  `mode_vie` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `donnees_sociales`
--

INSERT INTO `donnees_sociales` (`ipp`, `idScenario`, `mesure_protection`, `suivi_assistant_sociale`, `mode_vie`) VALUES
('a', 14, 'a', 'a', 'a'),
('aa', 17, 'a', 'a', 'a'),
('1', 18, '1', '1', '1'),
('a', 19, 'a', 'a', 'a'),
('1', 19, '1', '1', '1'),
('1', 19, '1', '1', '1'),
('1', 19, '1', '1', '1'),
('12', 19, '1', '11', '1'),
('a', 19, 'a', 'a', 'a'),
('1', 20, '1', '1', '1');

-- --------------------------------------------------------

--
-- Table structure for table `historiquesimu`
--

CREATE TABLE `historiquesimu` (
  `idSoin` int(11) NOT NULL,
  `soin` text NOT NULL,
  `ipp` text NOT NULL,
  `idScenario` int(11) NOT NULL,
  `idUtilisateur` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `historiquesoins`
--

CREATE TABLE `historiquesoins` (
  `idSoin` int(11) NOT NULL,
  `soin` text NOT NULL,
  `ipp` text NOT NULL,
  `idScenario` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `historiquesoins`
--

INSERT INTO `historiquesoins` (`idSoin`, `soin`, `ipp`, `idScenario`) VALUES
(1, 'Du 10 au 17/09/18 Chirurgie - Clinique de Wignehies', '9068', 1),
(2, 'Du 21/05 au 01/06/19 Chirurgie -  Clinique de Wignehies', '9068', 1),
(3, 'Du 21/05 au 01/06/19 Chirurgie -  Clinique de Wignehies', '1', 20);

-- --------------------------------------------------------

--
-- Table structure for table `informationsmedicale`
--

CREATE TABLE `informationsmedicale` (
  `ipp` text NOT NULL,
  `idScenario` int(11) NOT NULL,
  `medecin_traitant` text,
  `adresse` text NOT NULL,
  `medecin_spe` text,
  `medecin_referent` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `informationsmedicale`
--

INSERT INTO `informationsmedicale` (`ipp`, `idScenario`, `medecin_traitant`, `adresse`, `medecin_spe`, `medecin_referent`) VALUES
('a', 14, 'a', 'a', 'a', 'a'),
('aa', 17, 'a', 'a', 'a', 'a'),
('1', 18, '1', '1', '1', '1'),
('a', 19, 'a', 'a', 'a', 'a'),
('1', 19, '1', '1', '1', '1'),
('1', 19, '1', '1', '1', '1'),
('1', 19, '1', '1', '1', '1'),
('12', 19, '1', '1', '1', '1'),
('a', 19, 'a', 'a', 'a', 'a'),
('1', 20, '1', '1', '1', '1');

-- --------------------------------------------------------

--
-- Table structure for table `intervenant`
--

CREATE TABLE `intervenant` (
  `ipp` text NOT NULL,
  `idScenario` text NOT NULL,
  `date` date NOT NULL,
  `professionnel` text NOT NULL,
  `compterendu` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `intervenant`
--

INSERT INTO `intervenant` (`ipp`, `idScenario`, `date`, `professionnel`, `compterendu`) VALUES
('0', '0', '2022-11-10', 'zegdb', 'refdsb'),
('a', '15', '2022-11-02', 'zdgbfe', 'erh'),
('a', '15', '2022-11-02', 'erh', 'rehf');

-- --------------------------------------------------------

--
-- Table structure for table `intervenant_simu`
--

CREATE TABLE `intervenant_simu` (
  `ipp` text NOT NULL,
  `idScenario` int(11) NOT NULL,
  `idUtilisateur` int(11) NOT NULL,
  `date` date NOT NULL,
  `professionnel` text NOT NULL,
  `compterendu` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `intervenant_simu`
--

INSERT INTO `intervenant_simu` (`ipp`, `idScenario`, `idUtilisateur`, `date`, `professionnel`, `compterendu`) VALUES
('aa', 17, 22, '2011-11-19', 'Teest', 'Test');

-- --------------------------------------------------------

--
-- Table structure for table `jours_prescriptions`
--

CREATE TABLE `jours_prescriptions` (
  `id` int(11) NOT NULL,
  `idScenario` int(11) NOT NULL,
  `date` date NOT NULL,
  `ipp` text NOT NULL,
  `heure1` text NOT NULL,
  `heure2` text NOT NULL,
  `heure3` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `jours_prescriptions`
--

INSERT INTO `jours_prescriptions` (`id`, `idScenario`, `date`, `ipp`, `heure1`, `heure2`, `heure3`) VALUES
(65, 19, '2023-01-01', '12', '08:00', '12:00', '18:00'),
(66, 19, '2023-01-02', '12', '08:00', '12:00', '18:00'),
(67, 19, '2023-01-03', '12', '08:00', '12:00', '18:00');

-- --------------------------------------------------------

--
-- Table structure for table `jours_prescriptions_simu`
--

CREATE TABLE `jours_prescriptions_simu` (
  `id` int(11) NOT NULL,
  `idScenario` int(11) NOT NULL,
  `idUtilisateur` text NOT NULL,
  `date` date NOT NULL,
  `ipp` text NOT NULL,
  `heure1` text NOT NULL,
  `heure2` text NOT NULL,
  `heure3` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `jours_prescriptions_simu`
--

INSERT INTO `jours_prescriptions_simu` (`id`, `idScenario`, `idUtilisateur`, `date`, `ipp`, `heure1`, `heure2`, `heure3`) VALUES
(57, 17, '22', '2022-12-06', 'aa', '08:00', '12:00', '18:00'),
(58, 17, '22', '2022-12-07', 'aa', '08:00', '12:00', '18:00'),
(59, 17, '22', '2022-12-08', 'aa', '08:00', '12:00', '18:00');

-- --------------------------------------------------------

--
-- Table structure for table `log`
--

CREATE TABLE `log` (
  `idLog` int(11) NOT NULL,
  `date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `idUtil` int(11) NOT NULL,
  `actions` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `log`
--

INSERT INTO `log` (`idLog`, `date`, `idUtil`, `actions`) VALUES
(1, '2023-01-05 11:05:17', 21, 'Connexion'),
(2, '2023-01-05 11:09:40', 22, 'Connexion'),
(3, '2023-01-05 11:11:33', 22, 'Lancement du scénario par l\'étudiant'),
(4, '2023-01-05 11:12:08', 21, 'Connexion'),
(5, '2023-01-05 11:13:15', 21, 'Suppression du scénario par l\'enseignant'),
(6, '2023-01-05 11:16:11', 21, 'Modification du scénario'),
(7, '2023-01-05 11:18:12', 21, 'Suppression du DPI'),
(8, '2023-01-09 08:39:23', 21, 'Connexion'),
(9, '2023-01-09 08:46:35', 21, 'Suppression du DPI : '),
(10, '2023-01-09 09:03:47', 0, 'Connexion'),
(11, '2023-01-09 10:18:01', 21, 'Connexion'),
(12, '2023-01-09 10:18:45', 0, 'Connexion'),
(13, '2023-01-09 10:51:27', 21, 'Connexion'),
(14, '2023-01-09 10:53:39', 21, 'Suppression du DPI : '),
(15, '2023-01-09 10:53:54', 21, 'Création du DPI par le prof'),
(16, '2023-01-10 08:58:44', 21, 'Connexion'),
(17, '2023-01-10 08:58:58', 0, 'Connexion'),
(18, '2023-01-10 09:34:16', 0, 'Connexion'),
(19, '2023-01-10 10:13:35', 21, 'Connexion'),
(20, '2023-01-10 10:13:47', 0, 'Connexion'),
(21, '2023-01-10 10:28:47', 21, 'Connexion'),
(22, '2023-01-10 10:29:22', 0, 'Connexion'),
(23, '2023-01-10 10:39:00', 21, 'Connexion'),
(24, '2023-01-10 11:02:30', 21, 'Suppression du DPI : '),
(25, '2023-05-03 13:46:04', 18, 'Connexion'),
(26, '2023-05-03 13:47:32', 18, 'Création du DPI du patient 1 par le prof'),
(27, '2023-05-03 13:52:43', 0, 'Connexion'),
(28, '2023-05-03 13:59:45', 18, 'Connexion'),
(29, '2023-05-09 08:16:31', -1, 'Connexion'),
(30, '2023-05-09 08:19:33', -1, 'Connexion'),
(31, '2023-05-09 08:21:56', -1, 'Connexion'),
(32, '2023-05-09 08:22:20', -1, 'Connexion'),
(33, '2023-05-09 08:23:05', -1, 'Connexion'),
(34, '2023-05-09 08:23:05', -1, 'Connexion'),
(35, '2023-05-09 08:24:21', -1, 'Connexion'),
(36, '2023-05-09 08:24:21', -1, 'Connexion'),
(37, '2023-05-09 13:06:50', 18, 'Connexion'),
(38, '2023-05-10 14:36:57', 18, 'Connexion'),
(39, '2023-05-10 14:42:34', 18, 'Connexion'),
(40, '2023-05-16 06:19:18', -1, 'Connexion'),
(41, '2023-05-16 06:21:09', -1, 'Connexion'),
(42, '2023-05-24 12:02:00', 0, 'Connexion'),
(43, '2023-05-24 12:09:05', 0, 'Connexion'),
(44, '2023-05-24 12:10:36', 18, 'Connexion');

-- --------------------------------------------------------

--
-- Table structure for table `macrocible`
--

CREATE TABLE `macrocible` (
  `historique` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `macrocibleentree`
--

CREATE TABLE `macrocibleentree` (
  `ipp` text NOT NULL,
  `idScenario` int(11) NOT NULL,
  `syntheseentree` text NOT NULL,
  `hygienecorpo` text NOT NULL,
  `habillage` text NOT NULL,
  `toilette` text NOT NULL,
  `locomotion` text NOT NULL,
  `continence` text NOT NULL,
  `repas` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `macrocibleentree`
--

INSERT INTO `macrocibleentree` (`ipp`, `idScenario`, `syntheseentree`, `hygienecorpo`, `habillage`, `toilette`, `locomotion`, `continence`, `repas`) VALUES
('a', 14, 'a', 'a', 'a', 'a', 'a', 'a', 'a'),
('aa', 17, 'a', 'a', 'a', 'aa', 'a', 'a', 'a'),
('1', 18, '1', '1', '1', '1', '1', '1', '1'),
('a', 19, 'a', 'a', 'a', 'a', 'a', 'a', 'a'),
('1', 19, '', '1', '1', '1', '1', '1', '1'),
('1', 19, '1', '1', '1', '1', '1', '1', '1'),
('1', 19, '1', '1', '1', '1', '1', '1', '1'),
('12', 19, '1', '1', '11', '1', '1', '1', '1'),
('a', 19, 'a', 'a', 'a', 'a', 'a', 'a', 'a'),
('1', 20, '1', '1', '1', '1', '1', '1', '1');

-- --------------------------------------------------------

--
-- Table structure for table `mail`
--

CREATE TABLE `mail` (
  `idMail` int(11) NOT NULL,
  `objet` text,
  `message` text,
  `date` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `expediteur` int(11) NOT NULL,
  `destinataire` int(11) NOT NULL,
  `pj` text,
  `lu` int(11) DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `mail`
--

INSERT INTO `mail` (`idMail`, `objet`, `message`, `date`, `expediteur`, `destinataire`, `pj`, `lu`) VALUES
(3, 'test', 'idk', '2022-09-26 11:32:16', 8, 8, NULL, 0),
(4, 'C\'est la rue', 'Je t\'aime', '2022-09-26 13:00:13', 9, 8, NULL, 0),
(5, 'C\'est cool la vie', 'On adore le projet du DPI !!!!!!!!!!!!!!!!!!!!!!!!', '2022-09-27 12:33:27', 8, 12, NULL, 0),
(6, 'JTM', 'T TRO BG BEBOU', '2022-10-20 08:19:51', 8, 8, NULL, 0),
(7, 'fsdbj g fbh krefbo jl', 'bgeryigbizerusgbiuzrgbvzruigbvfuobnouzeghbouuuuuuuuuuuuuuuuu<grgggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggPubliébgeryigbizerusgbiuzrgbvzruigbvfuobnouzeghbouuuuuuuuuuuuuuuuu<grgggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggPubliébgeryigbizerusgbiuzrgbvzruigbvfuobnouzeghbouuuuuuuuuuuuuuuuu<grgggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggPubliébgeryigbizerusgbiuzrgbvzruigbvfuobnouzeghbouuuuuuuuuuuuuuuuu<grgggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggPubliébgeryigbizerusgbiuzrgbvzruigbvfuobnouzeghbouuuuuuuuuuuuuuuuu<grgggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggPubliébgeryigbizerusgbiuzrgbvzruigbvfuobnouzeghbouuuuuuuuuuuuuuuuu<grgggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggPubliébgeryigbizerusgbiuzrgbvzruigbvfuobnouzeghbouuuuuuuuuuuuuuuuu<grgggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggPubliébgeryigbizerusgbiuzrgbvzruigbvfuobnouzeghbouuuuuuuuuuuuuuuuu<grgggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggPubliébgeryigbizerusgbiuzrgbvzruigbvfuobnouzeghbouuuuuuuuuuuuuuuuu<grgggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggPublié', '2022-10-20 08:22:26', 8, 8, NULL, 0),
(8, 'idk', 'On test l\'envoie de fichier', '2022-10-25 14:13:54', 8, 8, NULL, 0),
(9, 'test fichier', 'Je sais plus quoi faire la', '2022-10-25 14:15:06', 8, 8, NULL, 0),
(10, 'efjvnzefkv,zlekf', 'zlrejkfvnzlekfnvzkelfnvkjmernfvkjzenfvjpzenfvjzenfjivnezfe', '2022-10-25 14:16:38', 8, 8, NULL, 0),
(11, '', 'frehtrgdnsrgs,n', '2022-10-25 14:18:40', 8, 8, 'TP3.pdf', 0),
(12, 'Test', '', '2022-10-26 08:31:30', 8, 8, 'TP3 (1).pdf', 1),
(13, 'Test', '', '2022-10-26 08:31:30', 8, 7, NULL, 0),
(14, 'Test', 'On va écrire un message lambda pour qu\'il soit content', '2022-12-02 14:45:24', 18, 8, NULL, 0),
(15, 'Test', 'nzdjklaendk', '2022-12-02 14:45:54', 18, 8, NULL, 0),
(16, 'Test', 'nzdjklaendk', '2022-12-02 14:45:58', 18, 18, NULL, 0),
(17, 'Test', 'nzdjklaendk', '2022-12-02 14:45:59', 18, 8, NULL, 0),
(18, 'Test', 'nzdjklaendk', '2022-12-02 14:46:00', 18, 18, NULL, 1),
(19, 'aaa', '....', '2022-12-05 10:00:19', 21, 21, NULL, 1),
(20, 'Réponse à votre question ', 'aaa', '2023-01-04 10:08:01', 0, 21, NULL, 1),
(21, 'test', 'aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa', '2023-01-04 10:09:09', 21, 22, NULL, 0);

-- --------------------------------------------------------

--
-- Table structure for table `mailtemp`
--

CREATE TABLE `mailtemp` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `mail` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `observetrans`
--

CREATE TABLE `observetrans` (
  `ipp` text NOT NULL,
  `idScenario` int(11) NOT NULL,
  `observationmedic` text NOT NULL,
  `date` date NOT NULL,
  `initiales` text NOT NULL,
  `cible` text NOT NULL,
  `donnees` text NOT NULL,
  `action` text NOT NULL,
  `resultat` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `observetrans`
--

INSERT INTO `observetrans` (`ipp`, `idScenario`, `observationmedic`, `date`, `initiales`, `cible`, `donnees`, `action`, `resultat`) VALUES
('1', 16, 'Philippe Charka', '2022-11-26', 'a', 'a', 'a', 'a', 'a');

-- --------------------------------------------------------

--
-- Table structure for table `observtrans_simu`
--

CREATE TABLE `observtrans_simu` (
  `ipp` text NOT NULL,
  `idScenario` int(11) NOT NULL,
  `idUtilisateur` int(11) NOT NULL,
  `observationmedic` text NOT NULL,
  `date` date NOT NULL,
  `initiales` text NOT NULL,
  `cibles` text NOT NULL,
  `donnees` text NOT NULL,
  `action` text NOT NULL,
  `resultat` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `patient`
--

CREATE TABLE `patient` (
  `ipp` text NOT NULL,
  `idScenario` int(11) NOT NULL,
  `nom` text,
  `prenom` text,
  `ddn` date DEFAULT NULL,
  `poids` text,
  `age` text,
  `taille` text,
  `iep` text NOT NULL,
  `dde` date DEFAULT NULL,
  `dds` date DEFAULT NULL,
  `lieuHP` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `patient`
--

INSERT INTO `patient` (`ipp`, `idScenario`, `nom`, `prenom`, `ddn`, `poids`, `age`, `taille`, `iep`, `dde`, `dds`, `lieuHP`) VALUES
('a', 14, 'a', 'a', '2022-11-10', 'a', 'a', 'a', 'a', '2022-11-16', '2022-10-31', 'a'),
('aa', 17, 'a', 'a', '2022-11-24', 'a', 'a', 'a', 'a', '2022-11-24', '2022-11-24', 'a'),
('1', 18, '1', '1', '2022-11-01', '1', '1', '1', '1', '2022-11-08', '2022-11-25', '1'),
('1', 20, '1', '1', '2023-05-12', '1', '1', '1', '1', '2023-05-18', '2023-05-26', '1');

-- --------------------------------------------------------

--
-- Table structure for table `patientsimu`
--

CREATE TABLE `patientsimu` (
  `id` int(11) NOT NULL,
  `ipp` text NOT NULL,
  `idScenario` int(11) NOT NULL,
  `idUtilisateur` int(11) NOT NULL,
  `etat` int(11) DEFAULT '0',
  `nom` text,
  `prenom` text,
  `ddn` date DEFAULT NULL,
  `poids` text,
  `age` text,
  `taille` text,
  `iep` text NOT NULL,
  `dde` date DEFAULT NULL,
  `dds` date DEFAULT NULL,
  `lieuHP` text,
  `commentaire` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `patientsimu`
--

INSERT INTO `patientsimu` (`id`, `ipp`, `idScenario`, `idUtilisateur`, `etat`, `nom`, `prenom`, `ddn`, `poids`, `age`, `taille`, `iep`, `dde`, `dds`, `lieuHP`, `commentaire`) VALUES
(1, 'aa', 17, 21, 1, 'a', 'a', '2022-11-24', 'a', 'a', 'a', 'a', '2022-11-24', '2022-11-24', 'a', NULL),
(2, 'aa', 17, 22, 1, 'a', 'a', '2022-11-24', 'a', 'a', 'a', 'a', '2022-11-24', '2022-11-24', 'a', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `prescription`
--

CREATE TABLE `prescription` (
  `idMedicament` int(11) NOT NULL,
  `idScenario` int(11) NOT NULL,
  `ipp` text,
  `medicament` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `prescription`
--

INSERT INTO `prescription` (`idMedicament`, `idScenario`, `ipp`, `medicament`) VALUES
(21, 19, '12', ''),
(22, 19, '12', 'k');

-- --------------------------------------------------------

--
-- Table structure for table `prescription_simu`
--

CREATE TABLE `prescription_simu` (
  `idMedicament` int(11) NOT NULL,
  `idScenario` int(11) NOT NULL,
  `idUtilisateur` text NOT NULL,
  `ipp` text,
  `medicament` text,
  `commentaire` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `prescription_simu`
--

INSERT INTO `prescription_simu` (`idMedicament`, `idScenario`, `idUtilisateur`, `ipp`, `medicament`, `commentaire`) VALUES
(8, 19, '21', 'aa', 'hua', 'zjfenvzie'),
(9, 19, '21', 'aa', 'ahau', 'zjfenvzie'),
(10, 17, '22', 'aa', 'hua', ''),
(11, 17, '22', 'aa', 'ahau', '');

-- --------------------------------------------------------

--
-- Table structure for table `questions`
--

CREATE TABLE `questions` (
  `idQuestion` int(11) NOT NULL,
  `idScenario` int(11) NOT NULL,
  `Qscenario` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `question_etu`
--

CREATE TABLE `question_etu` (
  `idQuestion` int(11) NOT NULL,
  `question` text NOT NULL,
  `mail_etu` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `question_etu`
--

INSERT INTO `question_etu` (`idQuestion`, `question`, `mail_etu`) VALUES
(14, 'fjefjoe', ''),
(16, 'vddegef', ''),
(17, 'egegeg', ''),
(18, 'fjzfhfzhfjiz', ''),
(19, 'jojejoejojozg', ''),
(20, 'jojejoejojozg', ''),
(21, 'jojejoejojozg', ''),
(22, 'jojejoejojozg', ''),
(23, 'jojejoejojozg', ''),
(24, 'aaaa', ''),
(25, 'aaaa', 'theo@gmail.com'),
(26, 'fnejfjefof', 'theo@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `question_support`
--

CREATE TABLE `question_support` (
  `idQuestion` int(11) NOT NULL,
  `categorie` text NOT NULL,
  `question` text NOT NULL,
  `reponse` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `question_support`
--

INSERT INTO `question_support` (`idQuestion`, `categorie`, `question`, `reponse`) VALUES
(1, 'Simulation', 'aaa', 'aaaaaa'),
(2, 'DPI', 'aaaaaaaaaaa', 'aaaaaaaaaaaaaaaaaaaaaa'),
(3, 'DPI', 'aaaaaaaaaaa', 'aaaaaaaaaaaaaaa'),
(4, '', 'aaaaaa', 'aaaaaa'),
(5, '', 'aaaaaa', 'aaaaaa'),
(6, 'Messagerie', '', ''),
(7, 'Messagerie', '', ''),
(8, 'Messagerie', '', ''),
(9, 'Messagerie', '', ''),
(10, 'Messagerie', '', ''),
(11, 'Messagerie', '', ''),
(12, 'Messagerie', '', ''),
(13, 'Messagerie', '', ''),
(14, 'Messagerie', '', ''),
(15, 'Messagerie', '', ''),
(16, 'Messagerie', '', ''),
(17, 'Messagerie', '', ''),
(18, 'Messagerie', '', ''),
(19, '', '', ''),
(20, '', '', ''),
(21, '', '', ''),
(22, '', '', ''),
(23, '', '', ''),
(24, '', '', ''),
(25, '', '', ''),
(26, 'Compte', 'Je sais pas comment me connecter à mon compte woula', 'Rentre tes identifiants et casse pas les couilles');

-- --------------------------------------------------------

--
-- Table structure for table `reponse`
--

CREATE TABLE `reponse` (
  `idReponse` int(11) NOT NULL,
  `idQuestion` int(11) NOT NULL,
  `idUtilisateur` int(11) NOT NULL,
  `idScenario` int(11) NOT NULL,
  `question` text NOT NULL,
  `reponse` text,
  `correct` int(11) DEFAULT NULL,
  `commentaire` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `simuaccess`
--

CREATE TABLE `simuaccess` (
  `id` int(11) NOT NULL,
  `idScenario` int(11) NOT NULL,
  `idUtilisateur` int(11) NOT NULL,
  `access` int(11) DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `simulation`
--

CREATE TABLE `simulation` (
  `idScenario` int(11) NOT NULL,
  `nom` text,
  `cle` text,
  `etat` int(11) DEFAULT '0',
  `description` text,
  `idCreateur` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `simulation`
--

INSERT INTO `simulation` (`idScenario`, `nom`, `cle`, `etat`, `description`, `idCreateur`) VALUES
(15, 'test', '', 0, 'test', 8),
(16, 'ScenarioSansNom', '', 1, '', 21),
(17, 'ScenarioSansNom', '', 1, '', 21),
(18, 'ScenarioSansNom', '', 1, '', 21),
(19, 'ScenarioSansNom', '', 0, '', 21),
(20, 'Test', '1234', 0, 'qdfvdfbzerb', 18),
(21, NULL, NULL, NULL, NULL, 18);

-- --------------------------------------------------------

--
-- Table structure for table `traitementdomicile`
--

CREATE TABLE `traitementdomicile` (
  `traitement` text NOT NULL,
  `ipp` text NOT NULL,
  `idScenario` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `traitementdomicile`
--

INSERT INTO `traitementdomicile` (`traitement`, `ipp`, `idScenario`) VALUES
('a', 'a', 14),
('a', 'aa', 17),
('1', '1', 18),
('a', 'a', 19),
('1', '1', 19),
('1', '1', 19),
('1', '1', 19),
('1', '12', 19),
('a', 'a', 19),
('1', '1', 20);

-- --------------------------------------------------------

--
-- Table structure for table `utilisateur`
--

CREATE TABLE `utilisateur` (
  `idUtil` int(11) NOT NULL,
  `prenom` text NOT NULL,
  `nom` text NOT NULL,
  `role` int(11) NOT NULL,
  `mail` text NOT NULL,
  `mdp` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `utilisateur`
--

INSERT INTO `utilisateur` (`idUtil`, `prenom`, `nom`, `role`, `mail`, `mdp`) VALUES
(-1, 'test', 'test', 1, 'test@test.com', '8bb6118f8fd6935ad0876a3be34a717d32708ffd'),
(0, 'Admin', 'DPI', 3, 'sae.dpi123456789@gmail.com', '26e7000e332c7f0d7187d52df1432119c4a1c873'),
(8, 'Anthony', 'Williame', 2, 'Anthony.williame90@gmail.com', '48702402390800348772c2161b6c1d0336e84122'),
(12, 'Thomas', 'Sandra', 2, 'Thomas.Sandra@uphf.fr', '22f734cb29a085992374edd3cf2a7e2876777ae1'),
(18, 'Thomas', 'Sandra', 2, 'thomassandradu0059@gmail.com', '22f734cb29a085992374edd3cf2a7e2876777ae1'),
(20, 'Nathan', 'Lermigeaux', 2, 'nathanlermigeaux@gmail.com', '64022ea6c38a335ea56c2c6b4666d4f901e343b8'),
(21, 'Theo', 'Vesque 2', 2, 'theo@gmail.com', '15035ea2261c520ccabda771d17fe522667d7dd5');

-- --------------------------------------------------------

--
-- Table structure for table `valeur_medicament`
--

CREATE TABLE `valeur_medicament` (
  `id` int(11) NOT NULL,
  `idScenario` int(11) NOT NULL,
  `ipp` text NOT NULL,
  `valeur1` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `valeur_medicament`
--

INSERT INTO `valeur_medicament` (`id`, `idScenario`, `ipp`, `valeur1`) VALUES
(10, 19, '12', 'i'),
(11, 19, '12', 'k'),
(12, 19, '12', 'o'),
(13, 19, '12', 'op'),
(14, 19, '12', 'o'),
(15, 19, '12', 'o'),
(16, 19, '12', 'o'),
(17, 19, '12', 'k'),
(18, 19, '12', 'k'),
(19, 19, '12', 'k'),
(20, 19, '12', 'k'),
(21, 19, '12', 'k'),
(22, 19, '12', 'k'),
(23, 19, '12', ''),
(24, 19, '12', ''),
(25, 19, '12', ''),
(26, 19, '12', ''),
(27, 19, '12', '');

-- --------------------------------------------------------

--
-- Table structure for table `valeur_medicament_simu`
--

CREATE TABLE `valeur_medicament_simu` (
  `id` int(11) NOT NULL,
  `idScenario` int(11) NOT NULL,
  `idUtilisateur` text NOT NULL,
  `ipp` text NOT NULL,
  `valeur1` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `valeur_medicament_simu`
--

INSERT INTO `valeur_medicament_simu` (`id`, `idScenario`, `idUtilisateur`, `ipp`, `valeur1`) VALUES
(19, 17, '22', 'aa', 'bfkrblrebkl'),
(20, 17, '22', 'aa', ',gerkeg,'),
(21, 17, '22', 'aa', ''),
(22, 17, '22', 'aa', ''),
(23, 17, '22', 'aa', ''),
(24, 17, '22', 'aa', ''),
(25, 17, '22', 'aa', ''),
(26, 17, '22', 'aa', ''),
(27, 17, '22', 'aa', ''),
(28, 17, '22', 'aa', ''),
(29, 17, '22', 'aa', ''),
(30, 17, '22', 'aa', ''),
(31, 17, '22', 'aa', ''),
(32, 17, '22', 'aa', ''),
(33, 17, '22', 'aa', ''),
(34, 17, '22', 'aa', ''),
(35, 17, '22', 'aa', ''),
(36, 17, '22', 'aa', '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `biologie`
--
ALTER TABLE `biologie`
  ADD PRIMARY KEY (`idPatient`,`idImage`);

--
-- Indexes for table `checkutilisateur`
--
ALTER TABLE `checkutilisateur`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `commentaire_correction`
--
ALTER TABLE `commentaire_correction`
  ADD PRIMARY KEY (`id_commentaire`);

--
-- Indexes for table `courriers`
--
ALTER TABLE `courriers`
  ADD PRIMARY KEY (`idPatient`,`idImage`);

--
-- Indexes for table `diagrammesimu`
--
ALTER TABLE `diagrammesimu`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `diagrammesoins`
--
ALTER TABLE `diagrammesoins`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `historiquesimu`
--
ALTER TABLE `historiquesimu`
  ADD PRIMARY KEY (`idSoin`);

--
-- Indexes for table `historiquesoins`
--
ALTER TABLE `historiquesoins`
  ADD PRIMARY KEY (`idSoin`);

--
-- Indexes for table `jours_prescriptions`
--
ALTER TABLE `jours_prescriptions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `date` (`id`);

--
-- Indexes for table `jours_prescriptions_simu`
--
ALTER TABLE `jours_prescriptions_simu`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `date` (`id`);

--
-- Indexes for table `log`
--
ALTER TABLE `log`
  ADD PRIMARY KEY (`idLog`);

--
-- Indexes for table `mail`
--
ALTER TABLE `mail`
  ADD PRIMARY KEY (`idMail`);

--
-- Indexes for table `mailtemp`
--
ALTER TABLE `mailtemp`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id` (`id`);

--
-- Indexes for table `patientsimu`
--
ALTER TABLE `patientsimu`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `prescription`
--
ALTER TABLE `prescription`
  ADD PRIMARY KEY (`idMedicament`);

--
-- Indexes for table `prescription_simu`
--
ALTER TABLE `prescription_simu`
  ADD PRIMARY KEY (`idMedicament`);

--
-- Indexes for table `questions`
--
ALTER TABLE `questions`
  ADD PRIMARY KEY (`idQuestion`);

--
-- Indexes for table `question_etu`
--
ALTER TABLE `question_etu`
  ADD PRIMARY KEY (`idQuestion`);

--
-- Indexes for table `question_support`
--
ALTER TABLE `question_support`
  ADD PRIMARY KEY (`idQuestion`);

--
-- Indexes for table `reponse`
--
ALTER TABLE `reponse`
  ADD PRIMARY KEY (`idReponse`);

--
-- Indexes for table `simuaccess`
--
ALTER TABLE `simuaccess`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `simulation`
--
ALTER TABLE `simulation`
  ADD PRIMARY KEY (`idScenario`);

--
-- Indexes for table `utilisateur`
--
ALTER TABLE `utilisateur`
  ADD PRIMARY KEY (`idUtil`);

--
-- Indexes for table `valeur_medicament`
--
ALTER TABLE `valeur_medicament`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `valeur_medicament_simu`
--
ALTER TABLE `valeur_medicament_simu`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `checkutilisateur`
--
ALTER TABLE `checkutilisateur`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `commentaire_correction`
--
ALTER TABLE `commentaire_correction`
  MODIFY `id_commentaire` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `diagrammesimu`
--
ALTER TABLE `diagrammesimu`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `diagrammesoins`
--
ALTER TABLE `diagrammesoins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `historiquesimu`
--
ALTER TABLE `historiquesimu`
  MODIFY `idSoin` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `historiquesoins`
--
ALTER TABLE `historiquesoins`
  MODIFY `idSoin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `jours_prescriptions`
--
ALTER TABLE `jours_prescriptions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=68;

--
-- AUTO_INCREMENT for table `jours_prescriptions_simu`
--
ALTER TABLE `jours_prescriptions_simu`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=60;

--
-- AUTO_INCREMENT for table `log`
--
ALTER TABLE `log`
  MODIFY `idLog` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `mail`
--
ALTER TABLE `mail`
  MODIFY `idMail` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `mailtemp`
--
ALTER TABLE `mailtemp`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `patientsimu`
--
ALTER TABLE `patientsimu`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `prescription`
--
ALTER TABLE `prescription`
  MODIFY `idMedicament` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `prescription_simu`
--
ALTER TABLE `prescription_simu`
  MODIFY `idMedicament` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `questions`
--
ALTER TABLE `questions`
  MODIFY `idQuestion` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `question_etu`
--
ALTER TABLE `question_etu`
  MODIFY `idQuestion` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `question_support`
--
ALTER TABLE `question_support`
  MODIFY `idQuestion` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `reponse`
--
ALTER TABLE `reponse`
  MODIFY `idReponse` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `simuaccess`
--
ALTER TABLE `simuaccess`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `simulation`
--
ALTER TABLE `simulation`
  MODIFY `idScenario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `utilisateur`
--
ALTER TABLE `utilisateur`
  MODIFY `idUtil` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `valeur_medicament`
--
ALTER TABLE `valeur_medicament`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `valeur_medicament_simu`
--
ALTER TABLE `valeur_medicament_simu`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
