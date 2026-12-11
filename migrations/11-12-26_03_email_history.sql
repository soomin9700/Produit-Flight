PRAGMA foreign_keys = ON;

ALTER TABLE Utilisateur ADD COLUMN email_verified_at TEXT;

CREATE TABLE IF NOT EXISTS EtatEmail (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    code TEXT NOT NULL UNIQUE,
    libelle TEXT NOT NULL
);

INSERT OR IGNORE INTO EtatEmail (code, libelle) VALUES
    ('actif', 'Adresse active'),
    ('attente_admin', 'En attente de validation admin'),
    ('attente_confirmation', 'En attente de confirmation'),
    ('remplace', 'Adresse remplacée'),
    ('refuse', 'Demande refusée');

CREATE TABLE IF NOT EXISTS HistoriqueEmail (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    idUtilisateur INTEGER NOT NULL,
    email TEXT NOT NULL,
    idEtat INTEGER NOT NULL,
    empreinteJeton TEXT UNIQUE,
    expirationJeton TEXT,
    dateCreation TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    dateVerification TEXT,
    validePar INTEGER,
    dateValidation TEXT,
    FOREIGN KEY (idUtilisateur) REFERENCES Utilisateur(id) ON DELETE CASCADE,
    FOREIGN KEY (idEtat) REFERENCES EtatEmail(id),
    FOREIGN KEY (validePar) REFERENCES Utilisateur(id)
);

CREATE INDEX IF NOT EXISTS idx_user_email_history_user
    ON HistoriqueEmail(idUtilisateur, dateCreation);
CREATE INDEX IF NOT EXISTS idx_user_email_history_state
    ON HistoriqueEmail(idEtat, dateCreation);


UPDATE Utilisateur SET email_verified_at = CURRENT_TIMESTAMP WHERE email_verified_at IS NULL;

INSERT INTO HistoriqueEmail (idUtilisateur, email, idEtat, dateVerification)
SELECT u.id, u.email, s.id, u.email_verified_at
FROM Utilisateur u
JOIN EtatEmail s ON s.code = 'actif'
WHERE NOT EXISTS (
    SELECT 1 FROM HistoriqueEmail h WHERE h.idUtilisateur = u.id AND h.email = u.email AND h.idEtat = s.id
);
