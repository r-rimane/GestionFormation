-- phpMyAdmin SQL Dump
-- version 4.5.4.1
-- http://www.phpmyadmin.net
--
-- Client :  localhost
-- Généré le :  Jeu 16 Avril 2026 à 16:11
-- Version du serveur :  5.7.11
-- Version de PHP :  7.0.3

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données :  `gestionformation`
--

-- --------------------------------------------------------

--
-- Structure de la table `formation`
--

CREATE TABLE `formation` (
  `IdFormation` int(11) NOT NULL,
  `Descriptif` varchar(100) DEFAULT NULL,
  `NomFichier` varchar(15) DEFAULT NULL,
  `Niveau` varchar(15) DEFAULT NULL,
  `IdTheme` int(11) DEFAULT NULL,
  `ImageFormation` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Contenu de la table `formation`
--

INSERT INTO `formation` (`IdFormation`, `Descriptif`, `NomFichier`, `Niveau`, `IdTheme`, `ImageFormation`) VALUES
(1, 'Initiation à Microsoft Word', 'Word_PDF.pdf', 'Débutant', 1, 'word.png'),
(2, 'Maîtrise avancée d\'Excel', 'Excel_Avanc.pdf', 'Avancé', 1, 'excel-avancé.png'),
(3, 'Présentation professionnelle avec PowerPoint', 'PowerPoint.pdf', 'Intermédiaire', 1, 'powerpoint.png'),
(4, 'Gestion d\'agenda et collaboration avec Outlook', 'Outlook.pdf', 'Débutant', 1, 'outlook.png'),
(5, 'Introduction à Linux : utilisation basique', 'Linux_PDF.pdf', 'Débutant', 2, 'linux.png'),
(6, 'Gestion de fichiers et optimisation sous Windows', 'Win_Gest.pdf', 'Intermédiaire', 2, 'explorateur.png'),
(7, 'Introduction aux logiciels de gestion de projet', 'GestionProj.pdf', 'Débutant', 2, 'gestionprojet.png'),
(8, 'Utilisation de Google Workspace (Docs, Sheets, Slides)', 'GoogleWrk.pdf', 'Débutant', 2, 'googleworkspace.png'),
(9, 'Analyse de données avec Excel : techniques avancées', 'Excel_Anlys.pdf', 'Avancé', 3, 'excel-analyse.png'),
(10, 'Initiation à la programmation Python', 'Python_Déb.pdf', 'Débutant', 3, 'python.png'),
(11, 'Introduction à la cybersécurité pour les petites entreprises', 'Cybersecu.pdf', 'Intermédiaire', 3, 'cyber.png'),
(12, 'Création de contenu avec Canva et d\'autres outils graphiques', 'Canva.pdf', 'Débutant', 3, 'canva.png');

-- --------------------------------------------------------

--
-- Structure de la table `messagecontact`
--

CREATE TABLE `messagecontact` (
  `IdMessage` int(11) NOT NULL,
  `Nom` varchar(30) NOT NULL,
  `Email` varchar(75) NOT NULL,
  `NoTel` varchar(10) NOT NULL,
  `Contenu` text NOT NULL,
  `IdFormation` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Contenu de la table `messagecontact`
--

INSERT INTO `messagecontact` (`IdMessage`, `Nom`, `Email`, `NoTel`, `Contenu`, `IdFormation`) VALUES
(27, 'Rayan Rimane', 'rayan.rimane71@gmail.com', '', 'TEST', 12),
(28, 'Rayan Rimane', 'rayan.rimane71@gmail.com', '0123456789', 'dfsds', 5),
(29, 'Rayan Rimane', 'rayan.rimane71@gmail.com', '0123456789', 'shbds', 6),
(30, 'Rayan Rimane', 'rayan.rimane71@gmail.com', '0123456789', 'dsdsdsds', 4),
(31, 'RAYAN', 'rayan.rimane71@gmail.com', '0123456789', 'SALUT ', 2),
(32, 'RAYAN', 'rayan.rimane71@gmail.com', '0123456789', 'dizugdziudgz', 2);

-- --------------------------------------------------------

--
-- Structure de la table `theme`
--

CREATE TABLE `theme` (
  `IdTheme` int(11) NOT NULL,
  `NomTheme` varchar(50) DEFAULT NULL,
  `ImageTheme` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Contenu de la table `theme`
--

INSERT INTO `theme` (`IdTheme`, `NomTheme`, `ImageTheme`) VALUES
(1, 'Bureautique et Productivité', 'THEME1.png'),
(2, 'Informatique Générale et Logiciels', 'THEME2.png'),
(3, 'Compétences Numériques Avancées', 'THEME3.png');

--
-- Index pour les tables exportées
--

--
-- Index pour la table `formation`
--
ALTER TABLE `formation`
  ADD PRIMARY KEY (`IdFormation`),
  ADD KEY `IdTheme` (`IdTheme`);

--
-- Index pour la table `messagecontact`
--
ALTER TABLE `messagecontact`
  ADD PRIMARY KEY (`IdMessage`);

--
-- Index pour la table `theme`
--
ALTER TABLE `theme`
  ADD PRIMARY KEY (`IdTheme`);

--
-- AUTO_INCREMENT pour les tables exportées
--

--
-- AUTO_INCREMENT pour la table `formation`
--
ALTER TABLE `formation`
  MODIFY `IdFormation` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;
--
-- AUTO_INCREMENT pour la table `messagecontact`
--
ALTER TABLE `messagecontact`
  MODIFY `IdMessage` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;
--
-- AUTO_INCREMENT pour la table `theme`
--
ALTER TABLE `theme`
  MODIFY `IdTheme` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
--
-- Contraintes pour les tables exportées
--

--
-- Contraintes pour la table `formation`
--
ALTER TABLE `formation`
  ADD CONSTRAINT `FK_FORMATION_THEME` FOREIGN KEY (`IdTheme`) REFERENCES `theme` (`IdTheme`) ON DELETE CASCADE ON UPDATE CASCADE;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
