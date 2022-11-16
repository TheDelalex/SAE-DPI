-- phpMyAdmin SQL Dump
-- version 5.1.2
-- https://www.phpmyadmin.net/
--
-- Hôte : localhost:3306
-- Généré le : mar. 15 nov. 2022 à 16:02
-- Version du serveur : 5.7.24
-- Version de PHP : 8.0.1

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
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
  `TA` text NOT NULL,
  `Pls` text NOT NULL,
  `ECG` text NOT NULL,
  `SaO2` text NOT NULL,
  `FR` text NOT NULL,
  `O2` text NOT NULL,
  `T_C` text NOT NULL,
  `Glasgow` text NOT NULL,
  `EVA` text NOT NULL,
  `Algoplus` text NOT NULL,
  `CatheterVeineuxPeriph` text NOT NULL,
  `SurveillancePerfusion` text NOT NULL,
  `Pansement` text NOT NULL,
  `SondageUrinaire` text NOT NULL,
  `SurveillanceGlycemique` text NOT NULL,
  `BasDeContention` text NOT NULL,
  `Autre` text NOT NULL,
  `Selles` text NOT NULL,
  `Gaz` text NOT NULL,
  `Urines` text NOT NULL,
  `ToiletteLavaboLit_P_C` text NOT NULL,
  `Douche` text NOT NULL,
  `Bain` text NOT NULL,
  `RefectionLit_P_C` text NOT NULL,
  `Change_P_C` text NOT NULL,
  `SoinBouche` text NOT NULL,
  `PreventionEscarre` text NOT NULL,
  `ChangementPosition` text NOT NULL,
  `Matelas` text NOT NULL,
  `AJeun` text NOT NULL,
  `SurveillanceHydratation` text NOT NULL,
  `SurveillanceAlimentation` text NOT NULL,
  `Regime` text NOT NULL,
  `AideRepas` text NOT NULL,
  `AideMarche` text NOT NULL,
  `AideLever` text NOT NULL,
  `AideCoucher` text NOT NULL,
  `MiseAuFeuteuil` text NOT NULL,
  `BarriereLit_P_T` text NOT NULL,
  `BarriereLitConfort` text NOT NULL,
  `SurveillanceContention` text NOT NULL,
  `AccueilInformation` text NOT NULL,
  `EntretienInfirmier` text NOT NULL,
  `ToucherMassage` text NOT NULL,
  `Initiales` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Structure de la table `donneesadministratives`
--

CREATE TABLE `donneesadministratives` (
  `ipp` text NOT NULL,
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

INSERT INTO `donneesadministratives` (`ipp`, `adresse`, `tel_perso`, `tel_pro`, `pap`, `pap_tel`, `pc`, `lien_p`, `formulaire_signe`) VALUES
('n', 'n', 'n', 'n', 'n', 'n', 'n', 'n', 'n'),
('a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a');

-- --------------------------------------------------------

--
-- Structure de la table `donneesmedicales`
--

CREATE TABLE `donneesmedicales` (
  `ipp` text NOT NULL,
  `allergies` text NOT NULL,
  `antecedents` text NOT NULL,
  `obstetricaux` text NOT NULL,
  `medicaux` text NOT NULL,
  `chirurgicaux` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Structure de la table `donneesphysiquespsychologiques`
--

CREATE TABLE `donneesphysiquespsychologiques` (
  `ipp` text NOT NULL,
  `infos` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Structure de la table `donnees_sociales`
--

CREATE TABLE `donnees_sociales` (
  `ipp` text NOT NULL,
  `mesure_protection` tinyint(1) NOT NULL,
  `suivi_assistant_sociale` tinyint(1) NOT NULL,
  `mode_vie` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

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
  `medecin_traitant` text NOT NULL,
  `adresse` text NOT NULL,
  `medecin_spe` text NOT NULL,
  `medecin_referent` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Structure de la table `intervenant`
--

CREATE TABLE `intervenant` (
  `date` date NOT NULL,
  `professionnel` text NOT NULL,
  `compterendu` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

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
  `syntheseentree` text NOT NULL,
  `hygienecorpo` tinyint(1) NOT NULL,
  `habillage` tinyint(1) NOT NULL,
  `toilette` tinyint(1) NOT NULL,
  `locomotion` tinyint(1) NOT NULL,
  `continence` tinyint(1) NOT NULL,
  `repas` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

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
(12, 'Test', '', '2022-10-26 08:31:30', 8, 8, 'TP3 (1).pdf', 0),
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
  `observationmedic` text NOT NULL,
  `date` date NOT NULL,
  `initiales` text NOT NULL,
  `cible` text NOT NULL,
  `donnees` text NOT NULL,
  `action` text NOT NULL,
  `resultat` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Structure de la table `patient`
--

CREATE TABLE `patient` (
  `ipp` text NOT NULL,
  `nom` text,
  `prenom` text,
  `ddn` date DEFAULT NULL,
  `poids` float DEFAULT NULL,
  `age` int(11) DEFAULT NULL,
  `taille` float DEFAULT NULL,
  `iep` text NOT NULL,
  `dde` date DEFAULT NULL,
  `dds` date DEFAULT NULL,
  `lieuHP` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Déchargement des données de la table `patient`
--

INSERT INTO `patient` (`ipp`, `nom`, `prenom`, `ddn`, `poids`, `age`, `taille`, `iep`, `dde`, `dds`, `lieuHP`) VALUES
('1515151', 'o\'zugh', 'rzeiuog', '2000-04-03', 50, 18, 150, '2132.1.21', '2015-01-01', '2018-03-04', 'Fourmies'),
('151', 'zegb', 'zrgfb', '2022-01-01', 10, 10, 10, '512.2', '2019-01-01', '2018-01-01', 'Fourmies'),
('151', 'zegb', 'zrgfb', '2022-01-01', 10, 10, 10, '512.2', '2019-01-01', '2018-01-01', 'Fourmies');

-- --------------------------------------------------------

--
-- Structure de la table `questions`
--

CREATE TABLE `questions` (
  `idQuestion` int(11) NOT NULL,
  `idScenario` int(11) NOT NULL,
  `Qscenario` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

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
(1, 'test1', '1234', 0, 'dsqfsdg', 20);

-- --------------------------------------------------------

--
-- Structure de la table `traitementdomicile`
--

CREATE TABLE `traitementdomicile` (
  `traitement` text NOT NULL,
  `ipp` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `historiquesoins`
--
ALTER TABLE `historiquesoins`
  MODIFY `idSoin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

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
-- AUTO_INCREMENT pour la table `questions`
--
ALTER TABLE `questions`
  MODIFY `idQuestion` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `simulation`
--
ALTER TABLE `simulation`
  MODIFY `idScenario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `utilisateur`
--
ALTER TABLE `utilisateur`
  MODIFY `idUtil` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
