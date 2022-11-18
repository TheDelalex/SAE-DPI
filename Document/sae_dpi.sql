-- phpMyAdmin SQL Dump
-- version 4.9.5
-- https://www.phpmyadmin.net/
--
-- Hôte : localhost:3306
-- Généré le : ven. 18 nov. 2022 à 13:30
-- Version du serveur :  5.7.24
-- Version de PHP : 7.4.1

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `sae dpi`
--

-- --------------------------------------------------------

--
-- Structure de la table `checkutilisateur`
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
-- Structure de la table `diagrammesoins`
--

CREATE TABLE `diagrammesoins` (
  `id` int(11) NOT NULL,
  `ipp` int(11) NOT NULL,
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
-- Déchargement des données de la table `diagrammesoins`
--

INSERT INTO `diagrammesoins` (`id`, `ipp`, `idScenario`, `date`, `heure`, `TA`, `Pls`, `ECG`, `SaO2`, `FR`, `O2`, `T_C`, `Glasgow`, `EVA`, `Algoplus`, `CatheterVeineuxPeriph`, `SurveillancePerfusion`, `Pansement`, `SondageUrinaire`, `SurveillanceGlycemique`, `BasDeContention`, `Autre`, `Selles`, `Gaz`, `Urines`, `ToiletteLavaboLit_P_C`, `Douche`, `Bain`, `RefectionLit_P_C`, `Change_P_C`, `SoinBouche`, `PreventionEscarre`, `ChangementPosition`, `Matelas`, `AJeun`, `SurveillanceHydratation`, `SurveillanceAlimentation`, `Regime`, `AideRepas`, `AideMarche`, `AideLever`, `AideCoucher`, `MiseAuFeuteuil`, `BarriereLit_P_T`, `BarriereLitConfort`, `SurveillanceContention`, `AccueilInformation`, `EntretienInfirmier`, `ToucherMassage`, `Initiales`) VALUES
(4, 9068, 1, '2019-06-01', '14:00', '17/10', '83', '', '94 %', '20', '', '37°2', '', '6', '', '', '', '', '', '1,12', '', '', '', '', 'X', '', '', '', '', '', '', '', '', '', '', '', 'X', 'X', '', 'X', '', '', 'X', '', '', '', 'X', 'X', '', 'TS/MM'),
(5, 9068, 1, '2019-06-01', '20:00', '14/8', '76', '', '95 %', '19', '', '37°', '', '6', '', '', '', '', '', '1,28', '', '', '', 'X', '', '', '', '', '', '', '', '', '', '', '', 'X', 'X', 'X', '', '', '', 'X', '', '', '', '', '', '', '', 'TS/MM'),
(6, 9068, 1, '2019-06-02', '08:00', '13/8', '72', '', '96 %', '17', '-', '36°9', '-', '4', '-', '', '', 'X', '', '1,39', 'X', '', '', 'X', 'X', 'P', '', '', 'X', '', '', 'X', '', '', '', '', '', 'X', '', '', 'X', '', '', '', '', '', '', '', '', 'AB/AL'),
(7, 9068, 1, '2019-06-02', '12:00', '', '', '', '', '', '', '', '', '1', '', '', '', '', '', '1,28', '', '', 'X', '', 'X', '', '', '', '', '', '', '', '', '', '', 'X', 'X', 'X', '', 'X', '', '', 'X', '', '', '', '', '', '', 'AB/AL'),
(8, 9068, 1, '2019-06-02', '20:00', '13/7', '70', '', '', '', '', '', '', '3', '', '', '', '', '', '1,15', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', 'X', 'X', '', '', '', 'X', '', '', '', '', '', '', '', 'ER/MM');

-- --------------------------------------------------------

--
-- Structure de la table `donneesadministratives`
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
-- Déchargement des données de la table `donneesadministratives`
--

INSERT INTO `donneesadministratives` (`ipp`, `idScenario`, `adresse`, `tel_perso`, `tel_pro`, `pap`, `pap_tel`, `pc`, `lien_p`, `formulaire_signe`) VALUES
('n', 0, 'n', 'n', 'n', 'n', 'n', 'n', 'n', 'n'),
('a', 0, 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a'),
('12000000', 0, 'idk', 'idk', 'idk', 'idk', 'idk', 'idk', 'idk', '1'),
('1', 1, '1', '1', '1', '1', '1', '1', '1', '1'),
('1', 1, '1', '1', '1', '1', '1', '1', '1', '1'),
('h', 10, 'h', 'h', 'h', 'h', 'h', 'h', 'h', 'h'),
('h', 10, 'h', 'h', 'h', 'h', 'h', 'h', 'h', 'h'),
('h', 10, 'h', 'h', 'h', 'h', 'h', 'h', 'h', 'h'),
('h', 10, 'h', 'h', 'h', 'h', 'h', 'h', 'h', 'h'),
('h', 10, 'h', 'h', 'h', 'h', 'h', 'h', 'h', 'h'),
('h', 10, 'h', 'h', 'h', 'h', 'h', 'h', 'h', 'h'),
('h', 10, 'h', 'h', 'h', 'h', 'h', 'h', 'h', 'h'),
('h', 10, 'h', 'h', 'h', 'h', 'h', 'h', 'h', 'h'),
('h', 10, 'h', 'h', 'h', 'h', 'h', 'h', 'h', 'h'),
('h', 10, 'h', 'h', 'h', 'h', 'h', 'h', 'h', 'h'),
('h', 10, 'h', 'h', 'h', 'h', 'h', 'h', 'h', 'h'),
('h', 10, 'h', 'h', 'h', 'h', 'h', 'h', 'h', 'h'),
('h', 10, 'h', 'h', 'h', 'h', 'h', 'h', 'h', 'h'),
('h', 10, 'h', 'h', 'h', 'h', 'h', 'h', 'h', 'h'),
('p', 10, 'p', 'p', 'p', 'p', 'p', 'p', 'p', 'p');

-- --------------------------------------------------------

--
-- Structure de la table `donneesmedicales`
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
-- Déchargement des données de la table `donneesmedicales`
--

INSERT INTO `donneesmedicales` (`ipp`, `idScenario`, `allergies`, `antecedents`, `obstetricaux`, `medicaux`, `chirurgicaux`) VALUES
('h', 10, 'h', 'h', 'h', 'h', 'h'),
('h', 10, 'h', 'h', 'h', 'h', 'h'),
('h', 10, 'h', 'h', 'h', 'h', 'h'),
('h', 10, 'h', 'h', 'h', 'h', 'h'),
('h', 10, 'h', 'h', 'h', 'h', 'h'),
('h', 10, 'h', 'h', 'h', 'h', 'h'),
('h', 10, 'h', 'h', 'h', 'h', 'h'),
('h', 10, 'h', 'h', 'h', 'h', 'h'),
('p', 10, 'p', 'p', 'p', 'p', 'p');

-- --------------------------------------------------------

--
-- Structure de la table `donneesphysiquespsychologiques`
--

CREATE TABLE `donneesphysiquespsychologiques` (
  `ipp` text NOT NULL,
  `idScenario` int(11) NOT NULL,
  `infos` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Déchargement des données de la table `donneesphysiquespsychologiques`
--

INSERT INTO `donneesphysiquespsychologiques` (`ipp`, `idScenario`, `infos`) VALUES
('1', 1, '1'),
('h', 10, 'h'),
('h', 10, 'h'),
('h', 10, 'h'),
('h', 10, 'h'),
('h', 10, 'h'),
('h', 10, 'h'),
('h', 10, 'h'),
('h', 10, 'h'),
('h', 10, 'h'),
('h', 10, 'h'),
('h', 10, 'h'),
('h', 10, 'h'),
('h', 10, 'h'),
('h', 10, 'h'),
('p', 10, 'p');

-- --------------------------------------------------------

--
-- Structure de la table `donnees_sociales`
--

CREATE TABLE `donnees_sociales` (
  `ipp` text NOT NULL,
  `idScenario` int(11) NOT NULL,
  `mesure_protection` text NOT NULL,
  `suivi_assistant_sociale` text NOT NULL,
  `mode_vie` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Déchargement des données de la table `donnees_sociales`
--

INSERT INTO `donnees_sociales` (`ipp`, `idScenario`, `mesure_protection`, `suivi_assistant_sociale`, `mode_vie`) VALUES
('1', 1, '1', '1', '1'),
('h', 10, 'h', 'h', 'h'),
('h', 10, 'h', 'h', 'h'),
('h', 10, 'h', 'h', 'h'),
('h', 10, 'h', 'h', 'h'),
('h', 10, 'h', 'h', 'h'),
('h', 10, 'h', 'h', 'h'),
('h', 10, 'h', 'h', 'h'),
('h', 10, 'h', 'h', 'h'),
('h', 10, 'h', 'h', 'h'),
('h', 10, 'h', 'h', 'h'),
('h', 10, 'h', 'h', 'h'),
('h', 10, 'h', 'h', 'h'),
('h', 10, 'h', 'h', 'h'),
('h', 10, 'h', 'h', 'h'),
('p', 10, 'p', 'p', 'p');

-- --------------------------------------------------------

--
-- Structure de la table `historiquesoins`
--

CREATE TABLE `historiquesoins` (
  `idSoin` int(11) NOT NULL,
  `soin` text NOT NULL,
  `ipp` int(11) NOT NULL,
  `idScenario` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Déchargement des données de la table `historiquesoins`
--

INSERT INTO `historiquesoins` (`idSoin`, `soin`, `ipp`, `idScenario`) VALUES
(1, 'Du 10 au 17/09/18 Chirurgie - Clinique de Wignehies', 9068, 1),
(2, 'Du 21/05 au 01/06/19 Chirurgie -  Clinique de Wignehies', 9068, 1);

-- --------------------------------------------------------

--
-- Structure de la table `images`
--

CREATE TABLE `images` (
  `idimage` int(11) NOT NULL,
  `chemibn` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Structure de la table `informationsmedicale`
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
-- Déchargement des données de la table `informationsmedicale`
--

INSERT INTO `informationsmedicale` (`ipp`, `idScenario`, `medecin_traitant`, `adresse`, `medecin_spe`, `medecin_referent`) VALUES
('h', 10, 'h', 'h', 'h', 'h'),
('h', 10, 'h', 'h', 'h', 'h'),
('h', 10, 'h', 'h', 'h', 'h'),
('h', 10, 'h', 'h', 'h', 'h'),
('h', 10, 'h', 'h', 'h', 'h'),
('h', 10, 'h', 'h', 'h', 'h'),
('h', 10, 'h', 'h', 'h', 'h'),
('h', 10, 'h', 'h', 'h', 'h'),
('h', 10, 'h', 'h', 'h', 'h'),
('h', 10, 'h', 'h', 'h', 'h'),
('h', 10, 'h', 'h', 'h', 'h'),
('h', 10, 'h', 'h', 'h', 'h'),
('p', 10, 'p', 'p', 'p', 'p');

-- --------------------------------------------------------

--
-- Structure de la table `intervenant`
--

CREATE TABLE `intervenant` (
  `ipp` text NOT NULL,
  `idScenario` text NOT NULL,
  `date` date NOT NULL,
  `professionnel` text NOT NULL,
  `compterendu` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Déchargement des données de la table `intervenant`
--

INSERT INTO `intervenant` (`ipp`, `idScenario`, `date`, `professionnel`, `compterendu`) VALUES
('0', '0', '2022-11-10', 'zegdb', 'refdsb');

-- --------------------------------------------------------

--
-- Structure de la table `jours_prescriptions`
--

CREATE TABLE `jours_prescriptions` (
  `id` int(11) NOT NULL,
  `date` date NOT NULL,
  `heure1` text NOT NULL,
  `heure2` text NOT NULL,
  `heure3` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Déchargement des données de la table `jours_prescriptions`
--

INSERT INTO `jours_prescriptions` (`id`, `date`, `heure1`, `heure2`, `heure3`) VALUES
(7, '2022-11-18', '', '', ''),
(8, '2022-11-19', '', '', ''),
(9, '2022-11-18', '', '', ''),
(10, '2022-11-19', '', '', ''),
(11, '2022-11-18', '', '', ''),
(12, '2022-11-19', '', '', ''),
(13, '2022-11-18', '', '', ''),
(14, '2022-11-19', '', '', '');

-- --------------------------------------------------------

--
-- Structure de la table `macrocible`
--

CREATE TABLE `macrocible` (
  `historique` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Structure de la table `macrocibleentree`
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
-- Déchargement des données de la table `macrocibleentree`
--

INSERT INTO `macrocibleentree` (`ipp`, `idScenario`, `syntheseentree`, `hygienecorpo`, `habillage`, `toilette`, `locomotion`, `continence`, `repas`) VALUES
('h', 10, 'h', 'h', 'h', 'h', 'h', 'h', 'h'),
('p', 10, 'p', 'p', 'p', 'p', 'p', 'p', 'p');

-- --------------------------------------------------------

--
-- Structure de la table `mail`
--

CREATE TABLE `mail` (
  `idMail` int(11) NOT NULL,
  `objet` text,
  `message` text,
  `date` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `expediteur` int(11) NOT NULL,
  `destinataire` int(11) NOT NULL,
  `pj` text,
  `lu` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Déchargement des données de la table `mail`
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
(13, 'Test', '', '2022-10-26 08:31:30', 8, 7, NULL, 0);

-- --------------------------------------------------------

--
-- Structure de la table `mailtemp`
--

CREATE TABLE `mailtemp` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `mail` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Structure de la table `observetrans`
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
-- Déchargement des données de la table `observetrans`
--

INSERT INTO `observetrans` (`ipp`, `idScenario`, `observationmedic`, `date`, `initiales`, `cible`, `donnees`, `action`, `resultat`) VALUES
('', 0, 'aezgd', '2022-11-18', 'zegd', 'zrsfb', 'zrgfb', 'zr<s', 'rezfb'),
('1515151', 0, 'zregb', '2022-11-16', 'zrg', 'rrzg', 'erg', 'edf', 'erfb');

-- --------------------------------------------------------

--
-- Structure de la table `patient`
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
-- Déchargement des données de la table `patient`
--

INSERT INTO `patient` (`ipp`, `idScenario`, `nom`, `prenom`, `ddn`, `poids`, `age`, `taille`, `iep`, `dde`, `dds`, `lieuHP`) VALUES
('1515151', 0, 'o\'zugh', 'rzeiuog', '2000-04-03', '50', '18', '150', '2132.1.21', '2015-01-01', '2018-03-04', 'Fourmies'),
('151', 0, 'zegb', 'zrgfb', '2022-01-01', '10', '10', '10', '512.2', '2019-01-01', '2018-01-01', 'Fourmies'),
('151', 0, 'zegb', 'zrgfb', '2022-01-01', '10', '10', '10', '512.2', '2019-01-01', '2018-01-01', 'Fourmies'),
('100000', 0, 'z', 'z', '2016-01-05', '150', '150', '150', '1100000', '2022-11-07', '2022-11-14', 'z'),
('12000000', 0, 'idk', 'idk', '2016-01-07', '20', '15', '160', '13000000', '2022-11-01', '2022-11-03', 'idk'),
('1', 1, '1', '1', '2022-11-15', '1', '1', '1', '1', '2022-11-16', '2022-11-16', '1'),
('1', 1, '1', '1', '2022-11-15', '1', '1', '1', '1', '2022-11-16', '2022-11-16', '1'),
('h', 10, 'h', 'h', '2022-11-03', 'h', 'h', 'h', 'h', '2022-11-01', '2022-11-10', 'h'),
('h', 10, 'h', 'h', '2022-11-03', 'h', 'h', 'h', 'h', '2022-11-01', '2022-11-10', 'h'),
('h', 10, 'h', 'h', '2022-11-03', 'h', 'h', 'h', 'h', '2022-11-01', '2022-11-10', 'h'),
('h', 10, 'h', 'h', '2022-11-03', 'h', 'h', 'h', 'h', '2022-11-01', '2022-11-10', 'h'),
('h', 10, 'h', 'h', '2022-11-03', 'h', 'h', 'h', 'h', '2022-11-01', '2022-11-10', 'h'),
('h', 10, 'h', 'h', '2022-11-03', 'h', 'h', 'h', 'h', '2022-11-01', '2022-11-10', 'h'),
('h', 10, 'h', 'h', '2022-11-03', 'h', 'h', 'h', 'h', '2022-11-01', '2022-11-10', 'h'),
('h', 10, 'h', 'h', '2022-11-03', 'h', 'h', 'h', 'h', '2022-11-01', '2022-11-10', 'h'),
('h', 10, 'h', 'h', '2022-11-03', 'h', 'h', 'h', 'h', '2022-11-01', '2022-11-10', 'h'),
('h', 10, 'h', 'h', '2022-11-03', 'h', 'h', 'h', 'h', '2022-11-01', '2022-11-10', 'h'),
('h', 10, 'h', 'h', '2022-11-03', 'h', 'h', 'h', 'h', '2022-11-01', '2022-11-10', 'h'),
('h', 10, 'h', 'h', '2022-11-03', 'h', 'h', 'h', 'h', '2022-11-01', '2022-11-10', 'h'),
('h', 10, 'h', 'h', '2022-11-03', 'h', 'h', 'h', 'h', '2022-11-01', '2022-11-10', 'h'),
('h', 10, 'h', 'h', '2022-11-03', 'h', 'h', 'h', 'h', '2022-11-01', '2022-11-10', 'h'),
('p', 10, 'p', 'p', '2022-11-01', 'p', 'p', 'p', 'p', '2022-11-17', '2022-11-01', 'p');

-- --------------------------------------------------------

--
-- Structure de la table `prescription`
--

CREATE TABLE `prescription` (
  `idMedicament` int(11) NOT NULL,
  `ipp` mediumint(9) DEFAULT NULL,
  `medicament` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Structure de la table `questions`
--

CREATE TABLE `questions` (
  `idQuestion` int(11) NOT NULL,
  `idScenario` int(11) NOT NULL,
  `Qscenario` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Déchargement des données de la table `questions`
--

INSERT INTO `questions` (`idQuestion`, `idScenario`, `Qscenario`) VALUES
(1, 10, 't1'),
(2, 10, 't2'),
(3, 10, 't3');

-- --------------------------------------------------------

--
-- Structure de la table `simulation`
--

CREATE TABLE `simulation` (
  `idScenario` int(11) NOT NULL,
  `nom` text,
  `cle` text,
  `etat` int(11) NOT NULL,
  `description` text,
  `idCreateur` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Déchargement des données de la table `simulation`
--

INSERT INTO `simulation` (`idScenario`, `nom`, `cle`, `etat`, `description`, `idCreateur`) VALUES
(1, 'test1', '1234', 0, 'dsqfsdg', 20),
(7, 'Test ultime', '', 1, 'test uizehjgib', 8),
(8, 'ttt', '', 0, 'ttt', 8),
(9, 't', '', 0, 't', 8),
(10, 't', 't', 1, 't', 8);

-- --------------------------------------------------------

--
-- Structure de la table `traitementdomicile`
--

CREATE TABLE `traitementdomicile` (
  `traitement` text NOT NULL,
  `ipp` text NOT NULL,
  `idScenario` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Déchargement des données de la table `traitementdomicile`
--

INSERT INTO `traitementdomicile` (`traitement`, `ipp`, `idScenario`) VALUES
('h', 'h', 10),
('h', 'h', 10),
('h', 'h', 10),
('h', 'h', 10),
('h', 'h', 10),
('p', 'p', 10);

-- --------------------------------------------------------

--
-- Structure de la table `utilisateur`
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
-- Déchargement des données de la table `utilisateur`
--

INSERT INTO `utilisateur` (`idUtil`, `prenom`, `nom`, `role`, `mail`, `mdp`) VALUES
(0, 'Admin', 'DPI', 3, 'sae.dpi123456789@gmail.com', '26e7000e332c7f0d7187d52df1432119c4a1c873'),
(7, 'Thomas', 'Sandra', 1, 'dellouealexandre36@gmail.com', '916db0d346d649f82db257aaa0f9a28adea47e3e'),
(8, 'Anthony', 'Williame', 2, 'Anthony.williame90@gmail.com', '48702402390800348772c2161b6c1d0336e84122'),
(9, 'Nathan', 'Lermigeaux', 1, 'scorrios@gmail.com', '64022ea6c38a335ea56c2c6b4666d4f901e343b8'),
(12, 'Thomas', 'Sandra', 2, 'Thomas.Sandra@uphf.fr', '22f734cb29a085992374edd3cf2a7e2876777ae1'),
(14, 'Anthony', 'WIlliame', 1, 'anthony.williame@uphf.fr', 'd311b1c8e5fe83187cf2d83c8e080dbcff9fc4ef'),
(18, 'Thomas', 'Sandra', 2, 'thomassandradu0059@gmail.com', '22f734cb29a085992374edd3cf2a7e2876777ae1'),
(19, 'Anthony', 'Williame', 1, 'anthony.williame@gmail.com', '48702402390800348772c2161b6c1d0336e84122'),
(20, 'Nathan', 'Lermigeaux', 2, 'nathanlermigeaux@gmail.com', '64022ea6c38a335ea56c2c6b4666d4f901e343b8');

-- --------------------------------------------------------

--
-- Structure de la table `valeur_medicament`
--

CREATE TABLE `valeur_medicament` (
  `id` int(11) NOT NULL,
  `valeur1` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `checkutilisateur`
--
ALTER TABLE `checkutilisateur`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `diagrammesoins`
--
ALTER TABLE `diagrammesoins`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `historiquesoins`
--
ALTER TABLE `historiquesoins`
  ADD PRIMARY KEY (`idSoin`);

--
-- Index pour la table `jours_prescriptions`
--
ALTER TABLE `jours_prescriptions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `date` (`id`);

--
-- Index pour la table `mail`
--
ALTER TABLE `mail`
  ADD PRIMARY KEY (`idMail`);

--
-- Index pour la table `mailtemp`
--
ALTER TABLE `mailtemp`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id` (`id`);

--
-- Index pour la table `prescription`
--
ALTER TABLE `prescription`
  ADD PRIMARY KEY (`idMedicament`);

--
-- Index pour la table `questions`
--
ALTER TABLE `questions`
  ADD PRIMARY KEY (`idQuestion`);

--
-- Index pour la table `simulation`
--
ALTER TABLE `simulation`
  ADD PRIMARY KEY (`idScenario`);

--
-- Index pour la table `utilisateur`
--
ALTER TABLE `utilisateur`
  ADD PRIMARY KEY (`idUtil`);

--
-- Index pour la table `valeur_medicament`
--
ALTER TABLE `valeur_medicament`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `checkutilisateur`
--
ALTER TABLE `checkutilisateur`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `diagrammesoins`
--
ALTER TABLE `diagrammesoins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT pour la table `historiquesoins`
--
ALTER TABLE `historiquesoins`
  MODIFY `idSoin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `jours_prescriptions`
--
ALTER TABLE `jours_prescriptions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT pour la table `mail`
--
ALTER TABLE `mail`
  MODIFY `idMail` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT pour la table `mailtemp`
--
ALTER TABLE `mailtemp`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `prescription`
--
ALTER TABLE `prescription`
  MODIFY `idMedicament` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT pour la table `questions`
--
ALTER TABLE `questions`
  MODIFY `idQuestion` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `simulation`
--
ALTER TABLE `simulation`
  MODIFY `idScenario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT pour la table `utilisateur`
--
ALTER TABLE `utilisateur`
  MODIFY `idUtil` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT pour la table `valeur_medicament`
--
ALTER TABLE `valeur_medicament`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
