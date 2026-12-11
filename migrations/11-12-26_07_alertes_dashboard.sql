PRAGMA foreign_keys = ON;

ALTER TABLE Stock
ADD COLUMN seuilAlerte INTEGER NOT NULL DEFAULT 5 CHECK (seuilAlerte >= 0);

ALTER TABLE Panier
ADD COLUMN dateEcheance TEXT;

UPDATE Panier
SET dateEcheance = datetime(daty, '+1 day')
WHERE dateEcheance IS NULL;

CREATE INDEX idx_stock_qte_seuil
ON Stock(qte, seuilAlerte);

CREATE INDEX idx_panier_echeance_statut
ON Panier(deleted_at, dateEcheance, idStatut);

CREATE TRIGGER set_panier_date_echeance
AFTER INSERT ON Panier
FOR EACH ROW
WHEN NEW.dateEcheance IS NULL
BEGIN
    UPDATE Panier
    SET dateEcheance = datetime(NEW.daty, '+1 day')
    WHERE id = NEW.id;
END;
