-- database.sql
CREATE DATABASE IF NOT EXISTS gestion_etudiants
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
 
USE gestion_etudiants;
 
CREATE TABLE IF NOT EXISTS etudiants (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    matricule  VARCHAR(20) UNIQUE NOT NULL,
    nom        VARCHAR(100) NOT NULL,
    prenom     VARCHAR(100) NOT NULL,
    email      VARCHAR(150) UNIQUE NOT NULL,
    filiere    VARCHAR(80) NOT NULL DEFAULT 'GIN',
    niveau     ENUM('GIN I', 'GIN II', 'GIN III') DEFAULT 'GIN I',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);
 
-- Données de test
INSERT INTO etudiants (matricule, nom, prenom, email, filiere, niveau) VALUES
('GIN2024001', 'Kamga', 'Paul', 'paul.kamga@iut.cm', 'Génie Informatique', 'GIN I'),
('GIN2024002', 'Foko', 'Alice', 'alice.foko@iut.cm', 'Génie Informatique', 'GIN I'),
('GIN2024003', 'Mbarga', 'Jean', 'jean.mbarga@iut.cm', 'Génie Informatique', 'GIN II');
