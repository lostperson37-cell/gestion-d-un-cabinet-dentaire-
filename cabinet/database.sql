CREATE DATABASE IF NOT EXISTS cabinet CHARACTER SET utf8mb4;
USE cabinet;
CREATE TABLE utilisateurs (id INT AUTO_INCREMENT PRIMARY KEY, email VARCHAR(120) NOT NULL UNIQUE,
 mot_de_passe_hash VARCHAR(255) NOT NULL, role ENUM('secretaire','praticien') NOT NULL);
CREATE TABLE patients (id INT AUTO_INCREMENT PRIMARY KEY, nom VARCHAR(80) NOT NULL, prenom VARCHAR(80) NOT NULL,
 date_naissance DATE, telephone VARCHAR(20), email VARCHAR(120));
CREATE TABLE praticiens (id INT AUTO_INCREMENT PRIMARY KEY, nom VARCHAR(80) NOT NULL, specialite VARCHAR(80));
CREATE TABLE soins (id INT AUTO_INCREMENT PRIMARY KEY, libelle VARCHAR(120) NOT NULL, tarif DECIMAL(8,2) NOT NULL);
CREATE TABLE rendez_vous (id INT AUTO_INCREMENT PRIMARY KEY, patient_id INT NOT NULL, praticien_id INT NOT NULL,
 date_rdv DATETIME NOT NULL, motif VARCHAR(200), statut ENUM('prevu','realise','annule') DEFAULT 'prevu',
 FOREIGN KEY (patient_id) REFERENCES patients(id), FOREIGN KEY (praticien_id) REFERENCES praticiens(id));
CREATE TABLE rendez_vous_soins (rdv_id INT NOT NULL, soin_id INT NOT NULL, PRIMARY KEY (rdv_id, soin_id),
 FOREIGN KEY (rdv_id) REFERENCES rendez_vous(id), FOREIGN KEY (soin_id) REFERENCES soins(id));
