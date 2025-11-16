-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Hôte : localhost:3306
-- Généré le : dim. 16 nov. 2025 à 15:43
-- Version du serveur : 8.4.3
-- Version de PHP : 8.3.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `bibliotheque_en_ligne`
--

-- --------------------------------------------------------

--
-- Structure de la table `lecteurs`
--

CREATE TABLE `lecteurs` (
  `id` int NOT NULL,
  `nom` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `prenom` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `lecteurs`
--

INSERT INTO `lecteurs` (`id`, `nom`, `prenom`, `email`, `created_at`) VALUES
(1, 'Dupont', 'Jean', 'jean.dupont@email.com', '2025-11-10 21:34:17'),
(2, 'Martin', 'Marie', 'marie.martin@email.com', '2025-11-10 21:34:17'),
(3, 'Bernard', 'Pierre', 'pierre.bernard@email.com', '2025-11-10 21:34:17'),
(4, 'Niyonzima', 'Jean', 'jean.niyonzima@example.com', '2025-11-10 21:35:42'),
(5, 'Hakizimana', 'Aline', 'aline.hakizimana@example.com', '2025-11-10 21:35:42'),
(6, 'Uwimana', 'Eric', 'eric.uwimana@example.com', '2025-11-10 21:35:42'),
(7, 'Ndayishimiye', 'Claudine', 'claudine.ndayishimiye@example.com', '2025-11-10 21:35:42'),
(8, 'Irakoze', 'Patrick', 'patrick.irakoze@example.com', '2025-11-10 21:35:42'),
(9, 'Manirakiza', 'Sarah', 'sarah.manirakiza@example.com', '2025-11-10 21:35:42'),
(10, 'Habimana', 'David', 'david.habimana@example.com', '2025-11-10 21:35:42'),
(11, 'Nkurunziza', 'Alice', 'alice.nkurunziza@example.com', '2025-11-10 21:35:42'),
(12, 'Barakamfitiye', 'Paul', 'paul.barakamfitiye@example.com', '2025-11-10 21:35:42'),
(13, 'Mukamana', 'Grace', 'grace.mukamana@example.com', '2025-11-10 21:35:42');

-- --------------------------------------------------------

--
-- Structure de la table `liste_lecture`
--

CREATE TABLE `liste_lecture` (
  `id` int NOT NULL,
  `id_livre` int NOT NULL,
  `id_lecteur` int NOT NULL,
  `date_emprunt` date NOT NULL,
  `date_retour` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `liste_lecture`
--

INSERT INTO `liste_lecture` (`id`, `id_livre`, `id_lecteur`, `date_emprunt`, `date_retour`, `created_at`) VALUES
(12, 5, 1, '2024-11-01', '2024-11-15', '2025-11-12 21:40:54'),
(14, 2, 2, '2024-10-18', '2024-11-01', '2025-11-12 21:40:54'),
(15, 4, 2, '2024-10-25', '2024-11-08', '2025-11-12 21:40:54'),
(16, 6, 2, '2024-11-02', '2024-11-16', '2025-11-12 21:40:54'),
(17, 1, 3, '2024-10-22', '2024-11-05', '2025-11-12 21:40:54'),
(18, 4, 3, '2024-10-28', '2024-11-11', '2025-11-12 21:40:54'),
(19, 5, 3, '2024-11-03', '2024-11-17', '2025-11-12 21:40:54'),
(20, 1, 1, '2025-11-12', '2025-11-26', '2025-11-12 22:22:37'),
(21, 8, 1, '2025-11-12', '2025-11-26', '2025-11-12 22:24:52'),
(22, 2, 1, '2025-11-12', '2025-11-26', '2025-11-12 22:29:47'),
(23, 4, 1, '2025-11-12', '2025-11-26', '2025-11-12 22:33:34');

-- --------------------------------------------------------

--
-- Structure de la table `livres`
--

CREATE TABLE `livres` (
  `id` int NOT NULL,
  `titre` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `auteur` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `maison_edition` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nombre_exemplaire` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `livres`
--

INSERT INTO `livres` (`id`, `titre`, `auteur`, `description`, `image`, `maison_edition`, `nombre_exemplaire`, `created_at`) VALUES
(1, 'Le Petit Prince', 'Antoine de Saint-Exupéry', 'Un conte philosophique et poétique qui raconte l\'histoire d\'un jeune prince voyageant de planète en planète.', 'images/le-petit-prince.jpg', 'Gallimard', 4, '2025-11-10 21:33:01'),
(2, '1984', 'George Orwell', 'Un roman dystopique qui décrit un monde totalitaire où Big Brother surveille tout.', 'images/1984.jpg', 'Secker & Warburg', 2, '2025-11-10 21:33:01'),
(3, 'L\'Étranger', 'Albert Camus', 'L\'histoire de Meursault, un homme indifférent qui commet un meurtre.', 'images/letranger.jpg', 'Gallimard', 5, '2025-11-10 21:33:01'),
(4, 'Harry Potter à l\'école des sorciers', 'J.K. Rowling', 'Le premier tome des aventures de Harry Potter.', 'images/harry-potter.jpg', 'Bloomsbury', 7, '2025-11-10 21:33:01'),
(5, 'Les Misérables', 'Victor Hugo', 'Une fresque sociale de la France du XIXe siècle.', 'images/les-miserables.jpg', 'Albert Lacroix', 2, '2025-11-10 21:33:01'),
(6, 'Pride and Prejudice', 'Jane Austen', 'Un roman sur les mœurs de la société anglaise du début du XIXe siècle.', 'images/pride-and-prejudice.jpg', 'T. Egerton', 6, '2025-11-10 21:33:01'),
(7, 'Le Comte de Monte-Cristo', 'Alexandre Dumas', 'L\'histoire d\'Edmond Dantès et de sa vengeance.', 'images/monte-cristo.jpg', 'Pétion', 4, '2025-11-10 21:33:01'),
(8, 'La cuisine', 'Richard', 'Interface accueillante avec design moderne\r\nFormulaire de recherche intégré\r\nPrésentation des fonctionnalités\r\nNavigation complète', 'images/livre_691507e18243e.PNG', 'BP Buja', 4, '2025-11-12 22:19:13');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `lecteurs`
--
ALTER TABLE `lecteurs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Index pour la table `liste_lecture`
--
ALTER TABLE `liste_lecture`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_livre` (`id_livre`),
  ADD KEY `id_lecteur` (`id_lecteur`);

--
-- Index pour la table `livres`
--
ALTER TABLE `livres`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `lecteurs`
--
ALTER TABLE `lecteurs`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT pour la table `liste_lecture`
--
ALTER TABLE `liste_lecture`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT pour la table `livres`
--
ALTER TABLE `livres`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `liste_lecture`
--
ALTER TABLE `liste_lecture`
  ADD CONSTRAINT `liste_lecture_ibfk_1` FOREIGN KEY (`id_livre`) REFERENCES `livres` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `liste_lecture_ibfk_2` FOREIGN KEY (`id_lecteur`) REFERENCES `lecteurs` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
