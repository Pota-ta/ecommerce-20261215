CREATE DATABASE IF NOT EXISTS ecommerce
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE ecommerce;

CREATE TABLE IF NOT EXISTS categorie (

    id INT AUTO_INCREMENT PRIMARY KEY,

    nom VARCHAR(100) NOT NULL

);

INSERT INTO categorie (nom)
SELECT 'Men''s'
WHERE NOT EXISTS (
    SELECT 1 FROM categorie WHERE nom = 'Men''s'
);

INSERT INTO categorie (nom)
SELECT 'Women''s'
WHERE NOT EXISTS (
    SELECT 1 FROM categorie WHERE nom = 'Women''s'
);

INSERT INTO categorie (nom)
SELECT 'Kid''s'
WHERE NOT EXISTS (
    SELECT 1 FROM categorie WHERE nom = 'Kid''s'
);