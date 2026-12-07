-- UTILISATEURS DE DEMONSTRATION (mot de passe : Admin123! / Client123!)
PRAGMA foreign_keys = ON;

INSERT OR IGNORE INTO Utilisateur (idRole, nom, email, motDePasse)
SELECT id, 'Administrateur', 'admin@example.com', '$2y$10$Mmo1/MjzSDibeClzPHdETOgLg0OA2vQLp893YWzZYytHNWBxnLDXa'
FROM Role
WHERE libelle = 'Administrateur';

INSERT OR IGNORE INTO Utilisateur (idRole, nom, email, motDePasse)
SELECT id, 'Client de démonstration', 'client@example.com', '$2y$10$iWaU7/U2iejLmIoeggHbyO0I0bx6RQZWuHKZQCgIZtD6yZCj3bZ9G'
FROM Role
WHERE libelle = 'Client';

