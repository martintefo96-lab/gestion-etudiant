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

CREATE TABLE IF NOT EXISTS notes (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    etudiants_id INT NOT NULL,
    matiere VARCHAR(50) UNIQUE NOT NULL,
    note DECIMAL(5,2) NOT NULL,
    FOREING KEY (etudiants_id) REFERENCES etudiants(id) on delete cascade
);
--donnees texte
INSERT INTO notes (etudiants_id,matiere,note ) VALUES
(1,'algorithmique',14.5),
(1,'base de donnees',12.0),
(2,'algorithmique',16.5),
(2,'base de donnees',15.5)


CREATE TABLE IF NOT EXISTS enseignant (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    nom        VARCHAR(100) NOT NULL,
    prenom     VARCHAR(100) NOT NULL,
    password    VARCHAR(255) NOT NULL,
    email      VARCHAR(150) UNIQUE NOT NULL,
    departement    VARCHAR(80) NOT NULL DEFAULT 'GIN',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);
INSERT INTO enseignant (nom,prenom,password,email,departement ) VALUES
('kani','jean',$2y$10$/jjAANRGFKRt62zESTXd3ucdibebXBnGqT7IwOxWDjtkfZzghyEFy,'kani@gmail.com'),
('kanii','jean',$2y$10$/jjAANRGFKRt62zESTXd3ucdibebXBnGqT7IwOxWDjtkfZzghyEFy,'kanii@gmail.com'),
('kai','jean',$2y$10$/jjAANRGFKRt62zESTXd3ucdibebXBnGqT7IwOxWDjtkfZzghyEFy,'kai@gmail.com'),
('kan','jean',$2y$10$/jjAANRGFKRt62zESTXd3ucdibebXBnGqT7IwOxWDjtkfZzghyEFy,'kan@gmail.com'),
('kanie','jean',$2y$10$/jjAANRGFKRt62zESTXd3ucdibebXBnGqT7IwOxWDjtkfZzghyEFy,'kanie@gmail.com'),
('kaniee','jean',$2y$10$/jjAANRGFKRt62zESTXd3ucdibebXBnGqT7IwOxWDjtkfZzghyEFy,'kaniee@gmail.com')