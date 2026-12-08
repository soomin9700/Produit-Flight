PRAGMA foreign_keys = ON;

INSERT OR IGNORE INTO Role (libelle) VALUES ('Gestionnaire');

INSERT OR IGNORE INTO Utilisateur (idRole, nom, email, motDePasse)
SELECT id, 'Gestionnaire', 'gestionnaire@example.com', '$2y$10$1BowPc..zGQYUqCofnBnGuNrgRgSq6DRQaJIJvap52HUXFuOg4K6S'
FROM Role
WHERE libelle = 'Gestionnaire';
