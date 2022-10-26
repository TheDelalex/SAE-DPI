-- phpMyAdmin SQL Dump
-- version 5.1.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Oct 26, 2022 at 03:33 PM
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
-- Table structure for table `mail`
--

CREATE TABLE `mail` (
  `idMail` int(11) NOT NULL,
  `objet` text,
  `message` text,
  `date` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `expediteur` int(11) NOT NULL,
  `destinataire` int(11) NOT NULL,
  `pj` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `mail`
--

INSERT INTO `mail` (`idMail`, `objet`, `message`, `date`, `expediteur`, `destinataire`, `pj`) VALUES
(3, 'test', 'idk', '2022-09-26 11:32:16', 8, 8, NULL),
(4, 'C\'est la rue', 'Je t\'aime', '2022-09-26 13:00:13', 9, 8, NULL),
(5, 'C\'est cool la vie', 'On adore le projet du DPI !!!!!!!!!!!!!!!!!!!!!!!!', '2022-09-27 12:33:27', 8, 12, NULL),
(6, 'JTM', 'T TRO BG BEBOU', '2022-10-20 08:19:51', 8, 8, NULL),
(7, 'fsdbj g fbh krefbo jl', 'bgeryigbizerusgbiuzrgbvzruigbvfuobnouzeghbouuuuuuuuuuuuuuuuu<grgggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggPubliébgeryigbizerusgbiuzrgbvzruigbvfuobnouzeghbouuuuuuuuuuuuuuuuu<grgggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggPubliébgeryigbizerusgbiuzrgbvzruigbvfuobnouzeghbouuuuuuuuuuuuuuuuu<grgggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggPubliébgeryigbizerusgbiuzrgbvzruigbvfuobnouzeghbouuuuuuuuuuuuuuuuu<grgggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggPubliébgeryigbizerusgbiuzrgbvzruigbvfuobnouzeghbouuuuuuuuuuuuuuuuu<grgggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggPubliébgeryigbizerusgbiuzrgbvzruigbvfuobnouzeghbouuuuuuuuuuuuuuuuu<grgggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggPubliébgeryigbizerusgbiuzrgbvzruigbvfuobnouzeghbouuuuuuuuuuuuuuuuu<grgggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggPubliébgeryigbizerusgbiuzrgbvzruigbvfuobnouzeghbouuuuuuuuuuuuuuuuu<grgggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggPubliébgeryigbizerusgbiuzrgbvzruigbvfuobnouzeghbouuuuuuuuuuuuuuuuu<grgggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggPublié', '2022-10-20 08:22:26', 8, 8, NULL),
(8, 'idk', 'On test l\'envoie de fichier', '2022-10-25 14:13:54', 8, 8, NULL),
(9, 'test fichier', 'Je sais plus quoi faire la', '2022-10-25 14:15:06', 8, 8, NULL),
(10, 'efjvnzefkv,zlekf', 'zlrejkfvnzlekfnvzkelfnvkjmernfvkjzenfvjpzenfvjzenfjivnezfe', '2022-10-25 14:16:38', 8, 8, NULL),
(11, '', 'frehtrgdnsrgs,n', '2022-10-25 14:18:40', 8, 8, 'TP3.pdf'),
(12, 'Test', '', '2022-10-26 08:31:30', 8, 8, 'TP3 (1).pdf'),
(13, 'Test', '', '2022-10-26 08:31:30', 8, 7, NULL);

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
-- Table structure for table `questions`
--

CREATE TABLE `questions` (
  `id_question` int(11) NOT NULL,
  `question_scenario` text NOT NULL,
  `idScenario` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `simulation`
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
-- Dumping data for table `simulation`
--

INSERT INTO `simulation` (`idScenario`, `nom`, `cle`, `etat`, `description`, `idCreateur`) VALUES
(3, 'test', '1234', 0, 'dqrdgfhjklmù*', 19),
(4, 'test', 'defrgthjklm', 0, 'dzefgrthyjukomùp^*', 19),
(7, 'ezsdgvbrf', '', 0, 'erd', 8),
(8, 'fezgez', '', 0, 'fbfsbsb', 8),
(9, 'a', '', 0, 'a', 8),
(10, 'a', '', 0, 'a', 8),
(11, 'b', 'b', 0, 'b', 8),
(12, 'b', 'b', 0, 'b', 8),
(13, 'a', 'a', 0, 'a', 8),
(14, 'a', 'a', 0, 'a', 8),
(15, 'g', 'g', 0, 'g', 8),
(16, 'g', 'g', 0, 'g', 8),
(17, 'h', 'h', 0, 'h', 8),
(18, 'h', 'h', 0, 'h', 8),
(19, 'a', 'a', 0, 'a', 8),
(20, 'a', 'a', 0, 'a', 8),
(21, 'p', 'p', 0, 'p', 8),
(22, 'p', 'p', 0, 'p', 8);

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
(0, 'Admin', 'DPI', 3, 'sae.dpi123456789@gmail.com', '26e7000e332c7f0d7187d52df1432119c4a1c873'),
(7, 'Thomas', 'Sandra', 1, 'dellouealexandre36@gmail.com', '916db0d346d649f82db257aaa0f9a28adea47e3e'),
(8, 'Anthony', 'Williame', 2, 'Anthony.williame90@gmail.com', '48702402390800348772c2161b6c1d0336e84122'),
(9, 'Nathan', 'Lermigeaux', 1, 'scorrios@gmail.com', '64022ea6c38a335ea56c2c6b4666d4f901e343b8'),
(12, 'Thomas', 'Sandra', 2, 'Thomas.Sandra@uphf.fr', '22f734cb29a085992374edd3cf2a7e2876777ae1'),
(14, 'Anthony', 'WIlliame', 1, 'anthony.williame@uphf.fr', 'd311b1c8e5fe83187cf2d83c8e080dbcff9fc4ef'),
(18, 'Thomas', 'Sandra', 2, 'thomassandradu0059@gmail.com', '22f734cb29a085992374edd3cf2a7e2876777ae1'),
(19, 'Anthony', 'Williame', 1, 'anthony.williame@gmail.com', '48702402390800348772c2161b6c1d0336e84122');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `checkutilisateur`
--
ALTER TABLE `checkutilisateur`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `questions`
--
ALTER TABLE `questions`
  ADD PRIMARY KEY (`id_question`);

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
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `checkutilisateur`
--
ALTER TABLE `checkutilisateur`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `mail`
--
ALTER TABLE `mail`
  MODIFY `idMail` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `mailtemp`
--
ALTER TABLE `mailtemp`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `questions`
--
ALTER TABLE `questions`
  MODIFY `id_question` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `simulation`
--
ALTER TABLE `simulation`
  MODIFY `idScenario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `utilisateur`
--
ALTER TABLE `utilisateur`
  MODIFY `idUtil` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
