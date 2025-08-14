CREATE DATABASE IF NOT EXISTS mvc_sale;
USE mvc_sale;

CREATE TABLE IF NOT EXISTS produits (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(255),
    prix DECIMAL(10,2)
);

INSERT INTO produits (nom, prix) VALUES
('Stylo', 1.50),
('Cahier', 2.30),
('Ordinateur', 750.00);
