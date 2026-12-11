PRAGMA foreign_keys = ON;

BEGIN TRANSACTION;

CREATE TABLE Role (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    libelle TEXT NOT NULL UNIQUE
);

CREATE TABLE Utilisateur (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    idRole INTEGER NOT NULL,
    nom TEXT NOT NULL,
    email TEXT NOT NULL UNIQUE,
    motDePasse TEXT NOT NULL,
    email_verified_at TEXT,
    FOREIGN KEY (idRole) REFERENCES Role(id)
);

CREATE TABLE Categorie (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    libelle TEXT NOT NULL UNIQUE
);

CREATE TABLE etat (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    libelle TEXT NOT NULL UNIQUE
);

CREATE TABLE StatutCommande (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    code TEXT NOT NULL UNIQUE,
    libelle TEXT NOT NULL UNIQUE
);

CREATE TABLE Produit (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    libelle TEXT NOT NULL,
    idCategorie INTEGER NOT NULL,
    PU DOUBLE NOT NULL CHECK (PU >= 0),
    daty TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    img VARCHAR(50),
    idEtat INTEGER,
    description TEXT,
    deleted_at TEXT,
    FOREIGN KEY (idCategorie) REFERENCES Categorie(id)
);

CREATE TABLE Produit_etat (
    idProduit INTEGER NOT NULL,
    idEtat INTEGER NOT NULL,
    daty TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (idProduit, idEtat),
    FOREIGN KEY (idProduit) REFERENCES Produit(id),
    FOREIGN KEY (idEtat) REFERENCES etat(id)
);

CREATE TABLE Panier (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    idUtilisateur INTEGER NOT NULL,
    daty TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    deleted_at TEXT,
    idStatut INTEGER REFERENCES StatutCommande(id),
    dateEcheance TEXT,
    FOREIGN KEY (idUtilisateur) REFERENCES Utilisateur(id)
);

CREATE TABLE Panier_Produit (
    idPanier INTEGER NOT NULL,
    idProduit INTEGER NOT NULL,
    qte INTEGER NOT NULL CHECK (qte > 0),
    PU DOUBLE NOT NULL CHECK (PU >= 0),
    PRIMARY KEY (idPanier, idProduit),
    FOREIGN KEY (idPanier) REFERENCES Panier(id),
    FOREIGN KEY (idProduit) REFERENCES Produit(id)
);

CREATE TABLE Historique (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    idProduit INTEGER NOT NULL,
    PU DOUBLE NOT NULL CHECK (PU >= 0),
    daty TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (idProduit) REFERENCES Produit(id)
);

CREATE TABLE Journal (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    action TEXT NOT NULL,
    type_entite TEXT NOT NULL,
    id_entite INTEGER NOT NULL,
    libelle_entite TEXT NOT NULL,
    id_utilisateur INTEGER NOT NULL,
    daty TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE password_reset_tokens (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    token_hash TEXT NOT NULL UNIQUE,
    expires_at TEXT NOT NULL,
    used_at TEXT,
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES Utilisateur(id) ON DELETE CASCADE
);

CREATE TABLE password_reset_attempts (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    ip_hash TEXT NOT NULL,
    email_hash TEXT NOT NULL,
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE EtatEmail (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    code TEXT NOT NULL UNIQUE,
    libelle TEXT NOT NULL
);

CREATE TABLE HistoriqueEmail (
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

CREATE TABLE HistoriqueStatutCommande (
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

CREATE TABLE Stock (
    idProduit INTEGER NOT NULL,
    qte INTEGER NOT NULL CHECK (qte >= 0),
    seuilAlerte INTEGER NOT NULL DEFAULT 5 CHECK (seuilAlerte >= 0),
    PRIMARY KEY (idProduit),
    FOREIGN KEY (idProduit) REFERENCES Produit(id)
);

-- Present in the tracked database, although no migration currently creates it.
CREATE TABLE UserPreference (
    idUtilisateur INTEGER PRIMARY KEY,
    language TEXT NOT NULL DEFAULT 'fr'
        CHECK (language IN ('fr', 'en')),
    notifications_enabled INTEGER NOT NULL DEFAULT 1
        CHECK (notifications_enabled IN (0, 1)),
    updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (idUtilisateur) REFERENCES Utilisateur(id) ON DELETE CASCADE
);

CREATE TABLE AuditLog (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    idUtilisateur INTEGER,
    date TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    Action TEXT NOT NULL,
    typeCible TEXT,
    idCible INTEGER,
    details TEXT,
    FOREIGN KEY (idUtilisateur) REFERENCES Utilisateur(id) ON DELETE SET NULL
);

CREATE INDEX idx_produit_deleted_at ON Produit(deleted_at);
CREATE INDEX idx_panier_deleted_at ON Panier(deleted_at);
CREATE INDEX idx_password_reset_tokens_user ON password_reset_tokens(user_id);
CREATE INDEX idx_password_reset_attempts_created
    ON password_reset_attempts(created_at);
CREATE INDEX idx_user_email_history_user
    ON HistoriqueEmail(idUtilisateur, dateCreation);
CREATE INDEX idx_user_email_history_state
    ON HistoriqueEmail(idEtat, dateCreation);
CREATE INDEX idx_historique_statut_commande
    ON HistoriqueStatutCommande(idPanier, dateChangement, id);
CREATE INDEX idx_stock_qte_seuil ON Stock(qte, seuilAlerte);
CREATE INDEX idx_panier_echeance_statut
    ON Panier(deleted_at, dateEcheance, idStatut);
CREATE INDEX idx_auditlog_date ON AuditLog(date DESC, id DESC);
CREATE INDEX idx_auditlog_action ON AuditLog(Action);
CREATE INDEX idx_auditlog_user ON AuditLog(idUtilisateur, idCible);

CREATE TRIGGER set_panier_date_echeance
AFTER INSERT ON Panier
FOR EACH ROW
WHEN NEW.dateEcheance IS NULL
BEGIN
    UPDATE Panier
    SET dateEcheance = datetime(NEW.daty, '+1 day')
    WHERE id = NEW.id;
END;

COMMIT;
