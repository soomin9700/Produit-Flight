PRAGMA foreign_keys = ON;

BEGIN TRANSACTION;

INSERT INTO Role (id, libelle) VALUES
    (1, 'Administrateur'),
    (2, 'Client'),
    (3, 'Gestionnaire');

INSERT INTO Categorie (id, libelle) VALUES
    (1, 'Informatique'),
    (2, 'Téléphones'),
    (3, 'Accessoires');

INSERT INTO etat (id, libelle) VALUES
    (1, 'Disponible'),
    (2, 'Indisponible');

INSERT INTO StatutCommande (id, code, libelle) VALUES
    (1, 'attente', 'En attente'),
    (2, 'confirmee', 'Confirmée'),
    (3, 'preparation', 'En préparation'),
    (4, 'expediee', 'Expédiée'),
    (5, 'livree', 'Livrée'),
    (6, 'annulee', 'Annulée');

INSERT INTO EtatEmail (id, code, libelle) VALUES
    (1, 'actif', 'Adresse active'),
    (2, 'attente_admin', 'En attente de validation admin'),
    (3, 'attente_confirmation', 'En attente de confirmation'),
    (4, 'remplace', 'Adresse remplacée'),
    (5, 'refuse', 'Demande refusée');

-- Comptes locaux de démonstration; les mots de passe sont hachés.
-- admin@example.com: Admin123!
-- gestionnaire@example.com: Gestionnaire123!
-- client@example.com et client2@example.com: Client123!
INSERT INTO Utilisateur (id, idRole, nom, email, motDePasse, email_verified_at) VALUES
    (1, 1, 'Administrateur', 'admin@example.com',
     '$2y$10$Mmo1/MjzSDibeClzPHdETOgLg0OA2vQLp893YWzZYytHNWBxnLDXa', CURRENT_TIMESTAMP),
    (2, 2, 'Client de démonstration', 'client@example.com',
     '$2y$10$iWaU7/U2iejLmIoeggHbyO0I0bx6RQZWuHKZQCgIZtD6yZCj3bZ9G', CURRENT_TIMESTAMP),
    (3, 3, 'Gestionnaire', 'gestionnaire@example.com',
     '$2y$10$1BowPc..zGQYUqCofnBnGuNrgRgSq6DRQaJIJvap52HUXFuOg4K6S', CURRENT_TIMESTAMP),
    (4, 2, 'Client 2', 'client2@example.com',
     '$2y$10$iWaU7/U2iejLmIoeggHbyO0I0bx6RQZWuHKZQCgIZtD6yZCj3bZ9G', CURRENT_TIMESTAMP);

INSERT INTO Produit (id, libelle, idCategorie, PU, idEtat, img, description) VALUES
    (1, 'Ordinateur portable HP', 1, 2500000, 1,
     'images/produits/pc-portable-hp.jpg',
     'Ordinateur portable HP performant, idéal pour les travaux bureautiques, les études, la navigation Internet et les tâches quotidiennes.'),
    (2, 'Souris sans fil', 3, 45000, 1,
     'images/produits/souris-sans-fil.jpeg',
     'Souris sans fil pratique et ergonomique, offrant une utilisation confortable et une grande liberté de mouvement au quotidien.'),
    (3, 'Clavier mécanique', 3, 120000, 1,
     'images/produits/clavier-mecanique.jpg',
     'Clavier mécanique conçu pour une frappe précise et réactive. Adapté au travail, à la programmation et aux jeux vidéo.'),
    (4, 'Samsung Galaxy A15', 2, 950000, 1,
     'images/produits/samsung-galaxy-a15.jpg',
     'Samsung Galaxy A15, un smartphone polyvalent adapté à la communication, aux applications, à la navigation et au divertissement.'),
    (5, 'Écouteurs Bluetooth', 3, 85000, 1,
     'images/produits/ecouteur-bluetooth.jpeg',
     'Écouteurs Bluetooth sans fil offrant une écoute pratique pour profiter de la musique, des appels et des contenus multimédias.'),
    (6, 'Ordinateur bureau', 1, 2000000, 1,
     'images/produits/ordinateur-bureau.jpg',
     'Ordinateur de bureau adapté aux activités professionnelles et personnelles, idéal pour la bureautique, la gestion et les tâches quotidiennes.'),
    (7, 'Ordinateur bureau', 1, 2, 1,
     'images/produits/ordinateur-bureau.jpg',
     'Ordinateur de bureau proposé à petit prix, adapté aux besoins informatiques de base et aux tâches quotidiennes.');

INSERT INTO Produit_etat (idProduit, idEtat) VALUES
    (1, 1), (2, 1), (3, 1), (4, 1), (5, 1), (6, 1), (7, 1);

INSERT INTO Historique (idProduit, PU) VALUES
    (1, 2500000),
    (2, 45000),
    (3, 120000),
    (4, 950000),
    (5, 85000),
    (6, 2000000),
    (7, 2);

-- Stocks de démonstration; les produits 1 et 4 déclenchent l'alerte de stock bas.
INSERT INTO Stock (idProduit, qte, seuilAlerte) VALUES
    (1, 2, 5),
    (2, 30, 5),
    (3, 12, 5),
    (4, 4, 5),
    (5, 20, 5),
    (6, 9, 5),
    (7, 12, 5);

INSERT INTO UserPreference (idUtilisateur, language, notifications_enabled) VALUES
    (1, 'fr', 1),
    (2, 'fr', 1),
    (3, 'fr', 1),
    (4, 'fr', 1);

INSERT INTO HistoriqueEmail (idUtilisateur, email, idEtat, dateVerification)
SELECT id, email, 1, email_verified_at
FROM Utilisateur;

-- Commande de démonstration en attente, échue depuis un jour.
INSERT INTO Panier (id, idUtilisateur, daty, idStatut)
VALUES (1, 2, datetime('now', '-2 days'), 1);

INSERT INTO Panier_Produit (idPanier, idProduit, qte, PU)
VALUES (1, 2, 1, 45000);

INSERT INTO HistoriqueStatutCommande
    (idPanier, ancienStatutId, nouveauStatutId, idUtilisateur, dateChangement)
VALUES
    (1, NULL, 1, 2, datetime('now', '-2 days'));

COMMIT;
