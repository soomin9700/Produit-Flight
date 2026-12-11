PRAGMA foreign_keys = ON;


CREATE TABLE IF NOT EXISTS Stock (
    idProduit INTEGER NOT NULL,
    qte INTEGER NOT NULL CHECK (qte >= 0),

    PRIMARY KEY (idProduit),
    FOREIGN KEY (idProduit) REFERENCES Produit(id)
);