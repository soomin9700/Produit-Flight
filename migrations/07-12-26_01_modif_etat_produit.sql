PRAGMA foreign_keys = OFF;

BEGIN TRANSACTION;

CREATE TEMP TABLE Produit_etat_migration AS
SELECT id AS idProduit, idEtat
FROM Produit
WHERE idEtat IS NOT NULL;

-- 1. Créer une nouvelle table sans idEtat
CREATE TABLE Produit_new (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    libelle TEXT NOT NULL,
    idCategorie INTEGER NOT NULL,
    PU DOUBLE NOT NULL CHECK (PU >= 0),
    daty TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (idCategorie) REFERENCES Categorie(id)
);

-- 2. Copier les anciennes données
INSERT INTO Produit_new (id, libelle, idCategorie, PU, daty)
SELECT id, libelle, idCategorie, PU, daty
FROM Produit;

-- 3. Supprimer l'ancienne table
DROP TABLE Produit;

-- 4. Renommer la nouvelle table
ALTER TABLE Produit_new RENAME TO Produit;

COMMIT;

PRAGMA foreign_keys = ON;


CREATE TABLE Produit_etat (
    idProduit INTEGER NOT NULL,
    idEtat INTEGER NOT NULL,
    daty TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (idProduit, idEtat),
    FOREIGN KEY (idProduit) REFERENCES Produit(id),
    FOREIGN KEY (idEtat) REFERENCES etat(id)
);

INSERT INTO Produit_etat (idProduit, idEtat)
SELECT idProduit, idEtat
FROM Produit_etat_migration;

DROP TABLE Produit_etat_migration;