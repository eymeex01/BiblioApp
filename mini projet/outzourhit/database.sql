-- SQL Database Setup Script
-- Library Management System (MVC Framework version)
-- Database Name: `bibliodbV2`

CREATE DATABASE IF NOT EXISTS `bibliodbV2` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `bibliodbV2`;

-- --------------------------------------------------------
-- Table: `categories`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `emprunts`;
DROP TABLE IF EXISTS `livres`;
DROP TABLE IF EXISTS `clients`;
DROP TABLE IF EXISTS `categories`;

CREATE TABLE `categories` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nom` VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table: `livres`
-- --------------------------------------------------------
CREATE TABLE `livres` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `titre` VARCHAR(255) NOT NULL,
  `nbrePages` INT NOT NULL,
  `idCategorie` INT DEFAULT NULL,
  FOREIGN KEY (`idCategorie`) REFERENCES `categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table: `clients`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `clients` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) NOT NULL,
  `telephone` varchar(30) NOT NULL,
  `adresse` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- --------------------------------------------------------
-- Table: `emprunts`
-- --------------------------------------------------------
CREATE TABLE `emprunts` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `client_id` INT DEFAULT NULL,
  `livre_id` INT DEFAULT NULL,
  `dateEmprunt` DATE NOT NULL,
  `dateRetourPrevue` DATE NOT NULL,
  `dateRetourEffective` DATE DEFAULT NULL,
  `statut` ENUM('EN_COURS', 'RETOURNE') DEFAULT 'EN_COURS',
  FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`livre_id`) REFERENCES `livres` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Inserting seed data
-- --------------------------------------------------------

-- Categories
INSERT INTO `categories` (`id`, `nom`) VALUES
(1, 'Informatique & Web'),
(2, 'Sciences & Mathématiques'),
(3, 'Littérature & Romans'),
(4, 'Histoire & Géographie'),
(5, 'Développement Personnel');

-- Livres
INSERT INTO `livres` (`id`, `titre`, `nbrePages`, `idCategorie`) VALUES
(1, 'Conception Web avec PHP et MySQL', 580, 1),
(2, 'Introduction à l\'Algorithmique', 1200, 1),
(3, 'Dune (Tome 1)', 650, 3),
(4, 'Sapiens : Une brève histoire de l\'humanité', 450, 4),
(5, 'Le Pouvoir du moment présent', 220, 5),
(6, 'L\'Étranger', 180, 3),
(7, 'Calculus : Early Transcendentals', 950, 2);

-- Clients
INSERT INTO `clients` (`id`, `nom`, `telephone`, `adresse`) VALUES
(3, 'Aymane', '0716862908', ''),
(2, 'Hamza', '0666278619', '');


-- Emprunts
INSERT INTO `emprunts` (`id`, `client_id`, `livre_id`, `dateEmprunt`, `dateRetourPrevue`, `dateRetourEffective`, `statut`) VALUES
(1, 3, 3, '2026-05-20', '2026-06-03', NULL, 'EN_COURS'),
(2, 2, 6, '2026-05-10', '2026-05-24', '2026-05-22', 'RETOURNE');
