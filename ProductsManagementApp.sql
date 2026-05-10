CREATE DATABASE gestion_Produits;
USE gestion_produits;


CREATE TABLE products(
    id_product INT PRIMARY KEY AUTO_INCREMENT,
    name_product VARCHAR(50) NOT NULL,
    description TEXT NOT NULL,
    quantity INT NOT NULL,
    price float NOT NULL,
    id_category INT NOT NULL,
    FOREIGN KEY(id_category) REFERENCES category(id_category));


CREATE TABLE category(
    id_category INT PRIMARY KEY AUTO_INCREMENT,
    code VARCHAR(20) NOT NULL,
    libelle VARCHAR(100) NOT NULL);