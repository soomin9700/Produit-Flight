ALTER TABLE Panier ADD COLUMN deleted_at TEXT;

CREATE INDEX idx_panier_deleted_at ON Panier(deleted_at);
