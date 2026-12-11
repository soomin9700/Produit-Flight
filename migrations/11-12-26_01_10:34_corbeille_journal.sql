ALTER TABLE Produit ADD COLUMN deleted_at TEXT;

CREATE INDEX idx_produit_deleted_at ON Produit(deleted_at);

CREATE TABLE Journal (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    action TEXT NOT NULL,
    type_entite TEXT NOT NULL,
    id_entite INTEGER NOT NULL,
    libelle_entite TEXT NOT NULL,
    id_utilisateur INTEGER NOT NULL,
    daty TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);
