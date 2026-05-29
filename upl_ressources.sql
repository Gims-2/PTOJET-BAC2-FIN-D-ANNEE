-- --------------------------------------------------------
-- SQL Script for Plateforme de Ressources Académiques UPL
-- University: Université Protestante de Lubumbashi (UPL)
-- Target: MySQL 5.7+ / 8.0+ (XAMPP compatible)
-- Database Name: upl_ressources
-- --------------------------------------------------------

CREATE DATABASE IF NOT EXISTS `upl_ressources` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `upl_ressources`;

-- --------------------------------------------------------
-- Table: departements
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `departements` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nom` VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table: filieres
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `filieres` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nom` VARCHAR(100) NOT NULL,
  `departement_id` INT NOT NULL,
  CONSTRAINT `fk_filieres_departements` FOREIGN KEY (`departement_id`) REFERENCES `departements` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table: promotions
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `promotions` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nom` VARCHAR(100) NOT NULL,
  `filiere_id` INT NOT NULL,
  CONSTRAINT `fk_promotions_filieres` FOREIGN KEY (`filiere_id`) REFERENCES `filieres` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table: utilisateurs
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `utilisateurs` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nom` VARCHAR(100) NOT NULL,
  `postnom` VARCHAR(100) NOT NULL,
  `prenom` VARCHAR(100) NOT NULL,
  `email` VARCHAR(150) NOT NULL UNIQUE,
  `matricule` VARCHAR(50) DEFAULT NULL UNIQUE,
  `mot_de_passe` VARCHAR(255) NOT NULL,
  `role` ENUM('etudiant', 'professeur', 'universite') NOT NULL,
  `departement_id` INT DEFAULT NULL,
  `filiere_id` INT DEFAULT NULL,
  `promotion_id` INT DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_users_departements` FOREIGN KEY (`departement_id`) REFERENCES `departements` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_users_filieres` FOREIGN KEY (`filiere_id`) REFERENCES `filieres` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_users_promotions` FOREIGN KEY (`promotion_id`) REFERENCES `promotions` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table: fichiers
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `fichiers` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `titre` VARCHAR(150) NOT NULL,
  `description` TEXT DEFAULT NULL,
  `fichier_pdf` VARCHAR(255) NOT NULL,
  `professeur_id` INT NOT NULL,
  `departement_id` INT NOT NULL,
  `filiere_id` INT NOT NULL,
  `promotion_id` INT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_fichiers_users` FOREIGN KEY (`professeur_id`) REFERENCES `utilisateurs` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_fichiers_departements` FOREIGN KEY (`departement_id`) REFERENCES `departements` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_fichiers_filieres` FOREIGN KEY (`filiere_id`) REFERENCES `filieres` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_fichiers_promotions` FOREIGN KEY (`promotion_id`) REFERENCES `promotions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ========================================================
-- SEED DATA (Données d'initialisation de test)
-- ========================================================

-- 1. Départements
INSERT INTO `departements` (`id`, `nom`) VALUES
(1, 'INFORMATIQUE'),
(2, 'ECONIE'),
(3, 'LETTRES'),
(4, 'POLYTECHNIQUE');

-- Fix department spelling typo if needed (the user wrote ECONOMIE, let's write ECONOMIE, LETTRE, etc.)
UPDATE `departements` SET `nom` = 'ECONOMIE' WHERE `id` = 2;
UPDATE `departements` SET `nom` = 'LETTRE' WHERE `id` = 3;

-- 2. Filières
-- Pour Département 1 (INFORMATIQUE)
INSERT INTO `filieres` (`id`, `nom`, `departement_id`) VALUES
(1, 'Génie Logiciel (GL)', 1),
(2, 'Intelligence Artificielle (AI)', 1),
(3, 'Systèmes d\'Information (SI)', 1),
(4, 'Informatique de Gestion (IAGE)', 1);

-- Pour Département 2 (ECONOMIE)
INSERT INTO `filieres` (`id`, `nom`, `departement_id`) VALUES
(5, 'Sciences Économiques', 2),
(6, 'Gestion Financière', 2);

-- Pour Département 3 (LETTRE)
INSERT INTO `filieres` (`id`, `nom`, `departement_id`) VALUES
(7, 'Lettres Françaises', 3),
(8, 'Anglais et Affaires', 3);

-- Pour Département 4 (POLYTECHNIQUE)
INSERT INTO `filieres` (`id`, `nom`, `departement_id`) VALUES
(9, 'Électrotechnique', 4),
(10, 'Génie Civil', 4);

-- 3. Promotions
-- Pour Génie Logiciel (GL)
INSERT INTO `promotions` (`id`, `nom`, `filiere_id`) VALUES
(1, 'L1 GL', 1),
(2, 'L2 GL', 1),
(3, 'L3 GL', 1);

-- Pour Intelligence Artificielle (AI)
INSERT INTO `promotions` (`id`, `nom`, `filiere_id`) VALUES
(4, 'L1 AI', 2),
(5, 'L2 AI', 2),
(6, 'L3 AI', 2);

-- Pour Systèmes d'Information (SI)
INSERT INTO `promotions` (`id`, `nom`, `filiere_id`) VALUES
(7, 'L1 SI', 3),
(8, 'L2 SI', 3),
(9, 'L3 SI', 3);

-- Pour Informatique de Gestion (IAGE)
INSERT INTO `promotions` (`id`, `nom`, `filiere_id`) VALUES
(10, 'L1 IAGE', 4),
(11, 'L2 IAGE', 4),
(12, 'L3 IAGE', 4);

-- 4. Utilisateurs de test
-- Mot de passe par défaut hashé (ex: "password123"): '$2y$10$wbyHn8oRms9l6j7o9K8VKe7cAsZ1mJ61Z65B5vX39A49yqor8X4.y' (hash du texte "password")
-- Nous insérons 1 Administrateur (Université), 2 Professeurs et 2 Étudiants.

-- Université Admin (email: admin@upl.edu, mdp: password)
INSERT INTO `utilisateurs` (`id`, `nom`, `postnom`, `prenom`, `email`, `matricule`, `mot_de_passe`, `role`) VALUES
(1, 'KAMBALE', 'MUTAHU', 'Jean-Paul', 'admin@upl.edu', NULL, '$2y$10$ZfKbyiA2wZbe0P0j64pM..Y6T9R8vW2ZtW5jD3bH6aPeW7XorM.rW', 'universite');

-- Professeurs (email: prof1@upl.edu, prof2@upl.edu, mdp: password)
INSERT INTO `utilisateurs` (`id`, `nom`, `postnom`, `prenom`, `email`, `matricule`, `mot_de_passe`, `role`) VALUES
(2, 'ILUNGA', 'MUTEBA', 'Pierre', 'prof.ilunga@upl.edu', NULL, '$2y$10$ZfKbyiA2wZbe0P0j64pM..Y6T9R8vW2ZtW5jD3bH6aPeW7XorM.rW', 'professeur'),
(3, 'KASONGO', 'MWAMBA', 'Grâce', 'prof.kasongo@upl.edu', NULL, '$2y$10$ZfKbyiA2wZbe0P0j64pM..Y6T9R8vW2ZtW5jD3bH6aPeW7XorM.rW', 'professeur');

-- Étudiants (mdp: password)
-- Etudiant 1: GL L1 (email: etudiant.gl@upl.edu, matricule: 22GL102)
-- Etudiant 2: AI L2 (email: etudiant.ai@upl.edu, matricule: 22AI405)
INSERT INTO `utilisateurs` (`id`, `nom`, `postnom`, `prenom`, `email`, `matricule`, `mot_de_passe`, `role`, `departement_id`, `filiere_id`, `promotion_id`) VALUES
(4, 'MBUYI', 'TSHILOMBO', 'Félix', 'etudiant.gl@upl.edu', '22GL102', '$2y$10$ZfKbyiA2wZbe0P0j64pM..Y6T9R8vW2ZtW5jD3bH6aPeW7XorM.rW', 'etudiant', 1, 1, 1),
(5, 'KABUO', 'MASIKA', 'Aline', 'etudiant.ai@upl.edu', '22AI405', '$2y$10$ZfKbyiA2wZbe0P0j64pM..Y6T9R8vW2ZtW5jD3bH6aPeW7XorM.rW', 'etudiant', 1, 2, 5);


-- 5. Fichiers de test (Fichiers PDF initialement enregistrés dans la BD)
INSERT INTO `fichiers` (`id`, `titre`, `description`, `fichier_pdf`, `professeur_id`, `departement_id`, `filiere_id`, `promotion_id`, `created_at`) VALUES
(1, 'Algorithmique et Structures de Données I', 'Introduction aux structures de données de base (Piles, Files, Tableaux) et analyse algorithmique simple.', '1716982401_cours_algo.pdf', 2, 1, 1, 1, '2026-05-28 10:00:00'),
(2, 'Patrons de Conception (Design Patterns)', 'Les principaux design patterns essentiels en génie logiciel moderne : Singleton, Factory, Observer, Decorator.', '1716982402_cours_design_patterns.pdf', 2, 1, 1, 3, '2026-05-28 11:30:00'),
(3, 'Introduction à l\'Apprentissage Automatique (Machine Learning)', 'Concepts fondamentaux : Régression linéaire, logistique, et introduction aux réseaux de neurones.', '1716982403_ml_intro.pdf', 3, 1, 2, 5, '2026-05-28 14:15:00');
