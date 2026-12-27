CREATE DATABASE IF NOT EXISTS pharmacie_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE pharmacie_db;

CREATE TABLE medicaments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    categorie VARCHAR(50) NOT NULL,
    description TEXT,
    prix DECIMAL(10, 2) NOT NULL,
    stock INT NOT NULL DEFAULT 0,
    ordonnance BOOLEAN DEFAULT FALSE
);

CREATE TABLE commandes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom_client VARCHAR(100) NOT NULL,
    telephone VARCHAR(20) NOT NULL,
    adresse VARCHAR(255) NOT NULL,
    date_commande DATETIME DEFAULT CURRENT_TIMESTAMP,
    total DECIMAL(10, 2) NOT NULL,
    statut VARCHAR(30) DEFAULT 'En attente'
);

CREATE TABLE details_commande (
    id INT AUTO_INCREMENT PRIMARY KEY,
    commande_id INT NOT NULL,
    medicament_id INT NOT NULL,
    quantite INT NOT NULL,
    prix_unitaire DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (commande_id) REFERENCES commandes(id) ON DELETE CASCADE,
    FOREIGN KEY (medicament_id) REFERENCES medicaments(id) ON DELETE CASCADE
);

INSERT INTO medicaments (nom, categorie, description, prix, stock, ordonnance) VALUES
('Paracétamol 500mg', 'Douleur & Fièvre', 'Soulage la fièvre et les maux de tête.', 50.00, 100, FALSE),
('Vitamine C 1000mg', 'Vitamines', 'Comprimés effervescents pour l’énergie.', 150.00, 40, FALSE),
('Amoxicilline 500mg', 'Antibiotique', 'Traitement des infections bactériennes.', 200.00, 30, TRUE),
('Sérum physiologique', 'Hygiène & Soins', 'Nettoyage du nez et des yeux.', 80.00, 60, FALSE);