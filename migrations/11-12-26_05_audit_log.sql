PRAGMA foreign_keys = ON;

CREATE TABLE IF NOT EXISTS AuditLog (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    idUtilisateur INTEGER,
    date TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    Action TEXT NOT NULL,
    typeCible TEXT,
    idCible INTEGER,
    details TEXT,
    FOREIGN KEY (idUtilisateur) REFERENCES Utilisateur(id) ON DELETE SET NULL
);

CREATE INDEX IF NOT EXISTS idx_auditlog_date ON AuditLog(date DESC, id DESC);
CREATE INDEX IF NOT EXISTS idx_auditlog_action ON AuditLog(Action);
CREATE INDEX IF NOT EXISTS idx_auditlog_user ON AuditLog(idUtilisateur, idCible);
