-- create database

CREATE DATABASE IF NOT EXISTS animal_shelter
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE animal_shelter;

-- create tables

CREATE TABLE species (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(80) NOT NULL UNIQUE,
    description VARCHAR(255) NOT NULL DEFAULT ''
);

CREATE TABLE animals (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    species_id INT NOT NULL,
    age_years INT NOT NULL DEFAULT 0,
    status ENUM('Available', 'On Hold', 'Adopted') NOT NULL DEFAULT 'Available',
    description VARCHAR(255) NOT NULL DEFAULT '',
    CONSTRAINT fk_animals_species FOREIGN KEY (species_id)
        REFERENCES species(id) ON UPDATE CASCADE ON DELETE RESTRICT
);

CREATE TABLE adopters (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(120) NOT NULL,
    email VARCHAR(160) NOT NULL UNIQUE,
    phone VARCHAR(40) NOT NULL DEFAULT ''
);

CREATE TABLE adoptions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    animal_id INT NOT NULL,
    adopter_id INT NOT NULL,
    adoption_date DATE NOT NULL,
    notes VARCHAR(255) NOT NULL DEFAULT '',
    CONSTRAINT fk_adoptions_animal FOREIGN KEY (animal_id)
        REFERENCES animals(id) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_adoptions_adopter FOREIGN KEY (adopter_id)
        REFERENCES adopters(id) ON UPDATE CASCADE ON DELETE RESTRICT
);

-- samples for each table

INSERT INTO species (name, description) VALUES
('Dog', 'Domestic dogs'),
('Cat', 'Domestic cats'),
('Rabbit', 'Domestic rabbits');

INSERT INTO animals (name, species_id, age_years, status, description) VALUES
('Milo', 1, 2, 'Available', 'Friendly and energetic.'),
('Luna', 2, 1, 'Available', 'Quiet and affectionate.'),
('Clover', 3, 3, 'On Hold', 'Enjoys a calm environment.');

INSERT INTO adopters (full_name, email, phone) VALUES
('Alex Morgan', 'alex@example.com', '555-0101'),
('Jamie Lee', 'jamie@example.com', '555-0102');
