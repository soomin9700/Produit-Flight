PRAGMA foreign_keys = ON;

CREATE TABLE IF NOT EXISTS StatutCommande (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    code TEXT NOT NULL UNIQUE,
    libelle TEXT NOT NULL UNIQUE
);

INSERT OR IGNORE INTO StatutCommande (code, libelle) VALUES
    ('attente', 'En attente'),
    ('confirmee', 'Confirmée'),
    ('preparation', 'En préparation'),
    ('expediee', 'Expédiée'),
    ('livree', 'Livrée'),
    ('annulee', 'Annulée');

ALTER TABLE Panier ADD COLUMN idStatut INTEGER REFERENCES StatutCommande(id);

UPDATE Panier
SET idStatut = (SELECT id FROM StatutCommande WHERE code = 'attente')
WHERE idStatut IS NULL;

CREATE TABLE IF NOT EXISTS HistoriqueStatutCommande (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    idPanier INTEGER NOT NULL,
    ancienStatutId INTEGER,
    nouveauStatutId INTEGER NOT NULL,
    idUtilisateur INTEGER NOT NULL,
    dateChangement TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (idPanier) REFERENCES Panier(id) ON DELETE CASCADE,
    FOREIGN KEY (ancienStatutId) REFERENCES StatutCommande(id),
    FOREIGN KEY (nouveauStatutId) REFERENCES StatutCommande(id),
    FOREIGN KEY (idUtilisateur) REFERENCES Utilisateur(id)
);

CREATE INDEX IF NOT EXISTS idx_historique_statut_commande
    ON HistoriqueStatutCommande(idPanier, dateChangement, id);

INSERT INTO HistoriqueStatutCommande (idPanier, ancienStatutId, nouveauStatutId, idUtilisateur, dateChangement)
SELECT p.id, NULL, p.idStatut, p.idUtilisateur, p.daty
FROM Panier p
WHERE NOT EXISTS (
    SELECT 1 FROM HistoriqueStatutCommande h WHERE h.idPanier = p.id
);
