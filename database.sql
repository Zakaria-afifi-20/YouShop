-- Active: 1797872508008@@127.0.0.1@3306@youshop
CREATE DATABASE YouShop;

CREATE TABLE produit (
         id INT AUTO_INCREMENT PRIMARY KEY,
         nom VARCHAR (50),
         img VARCHAR (255),
         quantite INT (11)
);

CREATE table tag (
      id INT AUTO_INCREMENT PRIMARY KEY,
      nom VARCHAR (50)
);

CREATE TABLE categorie (
     id INT AUTO_INCREMENT PRIMARY KEY,
     nom VARCHAR (50)
);

CREATE table tags (
 id_produit INT NOT NULL,
 id_tag INT NOT NULL,
 PRIMARY key (id_produit , id_tag),
 constraint fk_tags_produit FOREIGN KEY (id_produit) REFERENCES produit(id),
 constraint fk_tags_tag FOREIGN KEY (id_tag) REFERENCES tag(id)

);

ALTER Table produit 
    ADD COLUMN id_categorie int NOT NULL,
    ADD constraint fk_categorie FOREIGN key (id_categorie) REFERENCES categorie(id);


INSERT INTO categorie (nom) VALUES
    ('Ordinateurs'),
    ('Smartphones'),
    ('Audio'),
    ('Gaming'),
    ('Accessoires');



    INSERT INTO tag (nom) VALUES
    ('Nouveau'),
    ('Promo'),
    ('5G'),
    ('USB-C'),
    ('Sans fil'),
    ('OLED'),
    ('Rapide'),
    ('Compact'),
    ('RGB'),
    ('Batterie longue'),
    ('Pro'),
    ('Bluetooth'),
    ('Aluminium'),
    ('Gaming'),
    ('Best-seller');


INSERT INTO produit (nom, img, quantite, id_categorie) VALUES
    ('Laptop Ultrabook 14', 'laptop_14.jpg', 15, 1),
    ('PC Gamer RTX', 'pc_gamer.jpg', 8, 4),
    ('Smartphone Pro Max', 'phone_pro.jpg', 25, 2),
    ('Smartphone Lite 5G', 'phone_lite.jpg', 40, 2),
    ('Casque ANC Studio', 'casque_anc.jpg', 18, 3),
    ('Ecouteurs True Wireless', 'tws_earbuds.jpg', 50, 3),
    ('Clavier Mecanique RGB', 'clavier_rgb.jpg', 30, 4),
    ('Souris Sans Fil Pro', 'souris_pro.jpg', 35, 4),
    ('Chargeur GaN 65W', 'chargeur_65w.jpg', 60, 5),
    ('Hub USB-C 7-en-1', 'hub_usbc.jpg', 22, 5);


ALTER TABLE produit
Add column prix int not null ;
