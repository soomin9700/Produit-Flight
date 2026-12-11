PRAGMA foreign_keys = ON;

CREATE TABLE IF NOT EXISTS UserPreference (
    idUtilisateur INTEGER PRIMARY KEY,
    language TEXT NOT NULL DEFAULT 'fr'
        CHECK (language IN ('fr', 'en')),
    notifications_enabled INTEGER NOT NULL DEFAULT 1
        CHECK (notifications_enabled IN (0, 1)),
    updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (idUtilisateur) REFERENCES Utilisateur(id) ON DELETE CASCADE
);

INSERT OR IGNORE INTO UserPreference (idUtilisateur)
SELECT id FROM Utilisateur;
