-- phpMyAdmin SQL Dump
-- version 4.9.5
-- https://www.phpmyadmin.net/
--
-- Hôte : localhost:3306
-- Généré le : mar. 11 oct. 2022 à 09:52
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
-- Structure de la table `mail`
--

CREATE TABLE `mail` (
  `idMail` int(11) NOT NULL,
  `objet` text,
  `message` text,
  `date` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `expediteur` int(11) NOT NULL,
  `destinataire` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Déchargement des données de la table `mail`
--

INSERT INTO `mail` (`idMail`, `objet`, `message`, `date`, `expediteur`, `destinataire`) VALUES
(3, 'test', 'idk', '2022-09-26 11:32:16', 8, 8),
(4, 'C\'est la rue', 'Je t\'aime', '2022-09-26 13:00:13', 9, 8),
(5, 'C\'est cool la vie', 'On adore le projet du DPI !!!!!!!!!!!!!!!!!!!!!!!!', '2022-09-27 12:33:27', 8, 12);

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
-- Structure de la table `simulation`
--

CREATE TABLE `simulation` (
  `idScenario` int(11) NOT NULL,
  `nom` text,
  `cle` text,
  `notation` int(11) NOT NULL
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
(7, 'Thomas', 'Sandra', 1, 'dellouealexandre36@gmail.com', '916db0d346d649f82db257aaa0f9a28adea47e3e'),
(8, 'Anthony', 'Williame', 2, 'Anthony.williame90@gmail.com', '48702402390800348772c2161b6c1d0336e84122'),
(9, 'Nathan', 'Lermigeaux', 1, 'scorrios@gmail.com', '64022ea6c38a335ea56c2c6b4666d4f901e343b8'),
(12, 'Thomas', 'Sandra', 2, 'Thomas.Sandra@uphf.fr', '22f734cb29a085992374edd3cf2a7e2876777ae1'),
(14, 'Anthony', 'WIlliame', 1, 'anthony.williame@uphf.fr', 'd311b1c8e5fe83187cf2d83c8e080dbcff9fc4ef'),
(15, 'Thomas', 'Sandra', 1, 'thomassandradu0059@gmail.com', 'd5c46c7bb1020d17368521e13dd59c54d5321e0d');

-- --------------------------------------------------------

--
-- Structure de la table `checkutilisateur`
--

CREATE TABLE `checkutilisateur` (
  `id` int(11) NOT NULL,
  `prenom` text NOT NULL,
  `nom` text NOT NULL,
  `role` int(11) NOT NULL,
  `mail` text NOT NULL
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Index pour les tables déchargées
--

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
-- Index pour la table `checkutilisateur`
--
ALTER TABLE `checkutilisateur`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `mail`
--
ALTER TABLE `mail`
  MODIFY `idMail` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `mailtemp`
--
ALTER TABLE `mailtemp`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `simulation`
--
ALTER TABLE `simulation`
  MODIFY `idScenario` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `utilisateur`
--
ALTER TABLE `utilisateur`
  MODIFY `idUtil` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT pour la table `checkutilisateur`
--
ALTER TABLE `checkutilisateur`
  MODIFY `id` int (11) NOT NULL AUTO_INCREMENT=0;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
