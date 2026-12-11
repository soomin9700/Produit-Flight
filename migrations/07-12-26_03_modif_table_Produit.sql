ALTER TABLE Produit
ADD COLUMN idEtat INTEGER;

UPDATE Produit
SET idEtat = (
    SELECT pe.idEtat
    FROM Produit_etat pe
    WHERE pe.idProduit = Produit.id
    ORDER BY pe.daty DESC
    LIMIT 1
)
WHERE EXISTS (
    SELECT 1
    FROM Produit_etat pe
    WHERE pe.idProduit = Produit.id
);

