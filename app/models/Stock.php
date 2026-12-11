<?php

namespace app\models;

class Stock extends BaseModel
{
    protected $table = 'Stock';
    protected $pk = 'idProduit';

    private const LOW_STOCK_CONDITION = 'COALESCE(s.qte, 0) <= COALESCE(s.seuilAlerte, 5)';

    public function getLowStockProducts(): array
    {
        $stmt = $this->db->query(
            "SELECT p.*, c.libelle AS categorie_nom, e.libelle AS etat_nom,
                    COALESCE(s.qte, 0) AS stock_qte,
                    COALESCE(s.seuilAlerte, 5) AS seuilAlerte
             FROM Produit p
             JOIN Categorie c ON c.id = p.idCategorie
             LEFT JOIN Etat e ON e.id = p.idEtat
             LEFT JOIN Stock s ON s.idProduit = p.id
             WHERE p.deleted_at IS NULL AND " . self::LOW_STOCK_CONDITION . "
             ORDER BY stock_qte ASC, p.libelle COLLATE NOCASE"
        );

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function countLowStockProducts(): int
    {
        $stmt = $this->db->query(
            "SELECT COUNT(*)
             FROM Produit p
             LEFT JOIN Stock s ON s.idProduit = p.id
             WHERE p.deleted_at IS NULL AND " . self::LOW_STOCK_CONDITION
        );

        return (int) $stmt->fetchColumn();
    }
}
