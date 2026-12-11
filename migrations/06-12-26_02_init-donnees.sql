PRAGMA foreign_keys = ON;

-- ROLES
INSERT INTO Role (libelle) VALUES
('Administrateur'),
('Client');


INSERT INTO Categorie (libelle) VALUES
('Informatique'),
('Téléphones'),
('Accessoires');

-- ETATS
INSERT INTO etat (libelle) VALUES
('Disponible'),
('Indisponible');

-- PRODUITS
INSERT INTO Produit (libelle, idCategorie, PU, idEtat) VALUES
('Ordinateur portable HP', 1, 2500000, 1),
('Souris sans fil', 3, 45000, 1),
('Clavier mécanique', 3, 120000, 1),
('Samsung Galaxy A15', 2, 950000, 1),
('Écouteurs Bluetooth', 3, 85000, 1),
('Ordinateur bureau', 1, 2000000, 1),
('Ordinateur bureau', 1, 2, 1);

-- HISTORIQUE DES PRIX INITIAUX
INSERT INTO Historique (idProduit, PU) VALUES
(1, 2500000),
(2, 45000),
(3, 120000),
(4, 950000),
(5, 85000),
(6, 2000000),
(7, 2);