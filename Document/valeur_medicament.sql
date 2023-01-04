-- phpMyAdmin SQL Dump
-- version 5.1.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jan 04, 2023 at 02:44 PM
-- Server version: 5.7.24
-- PHP Version: 8.1.0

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
(1, 19, '12', NULL),
(2, 19, '12', NULL),
(3, 19, '12', NULL),
(4, 19, '12', NULL),
(5, 19, '12', NULL),
(6, 19, '12', NULL),
(7, 19, '12', NULL),
(8, 19, '12', NULL),
(9, 19, '12', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `valeur_medicament`
--
ALTER TABLE `valeur_medicament`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `valeur_medicament`
--
ALTER TABLE `valeur_medicament`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
