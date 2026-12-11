<?php

namespace app\models;

class Produit extends BaseModel
{
    protected $table = 'Produit';
    protected $pk = 'id';

    public function getAllCpl(){
        $query = "SELECT p.*, c.libelle AS categorie_nom, e.libelle AS etat_nom
                  FROM Produit p
                  JOIN Categorie c ON p.idCategorie = c.id
                  LEFT JOIN Etat e ON p.idEtat = e.id
                  WHERE p.deleted_at IS NULL";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getByIdCpl($id){
        $query = "SELECT p.*, c.libelle AS categorie_nom, e.libelle AS etat_nom
                  FROM Produit p
                  JOIN Categorie c ON p.idCategorie = c.id
                  LEFT JOIN Etat e ON p.idEtat = e.id
                  WHERE p.id = :id AND p.deleted_at IS NULL";
        $stmt = $this->db->prepare($query);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function getTrash(): array
    {
        $query = "SELECT p.*, c.libelle AS categorie_nom, e.libelle AS etat_nom
                  FROM Produit p
                  JOIN Categorie c ON p.idCategorie = c.id
                  LEFT JOIN Etat e ON p.idEtat = e.id
                  WHERE p.deleted_at IS NOT NULL
                  ORDER BY p.deleted_at DESC, p.id DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getDeletedByIdCpl(int $id): array
    {
        $query = "SELECT p.*, c.libelle AS categorie_nom, e.libelle AS etat_nom
                  FROM Produit p
                  JOIN Categorie c ON p.idCategorie = c.id
                  LEFT JOIN Etat e ON p.idEtat = e.id
                  WHERE p.id = :id AND p.deleted_at IS NOT NULL";
        $stmt = $this->db->prepare($query);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(\PDO::FETCH_ASSOC) ?: [];
    }

    public function softDelete(int $id): int
    {
        $stmt = $this->db->prepare(
            'UPDATE Produit SET deleted_at = CURRENT_TIMESTAMP WHERE id = ? AND deleted_at IS NULL'
        );
        $stmt->execute([$id]);
        return $stmt->rowCount();
    }

    public function restore(int $id): int
    {
        $stmt = $this->db->prepare(
            'UPDATE Produit SET deleted_at = NULL WHERE id = ? AND deleted_at IS NOT NULL'
        );
        $stmt->execute([$id]);
        return $stmt->rowCount();
    }

    public function deletePermanently(int $id): int
    {
        $stmt = $this->db->prepare('DELETE FROM Panier_Produit WHERE idProduit = ?');
        $stmt->execute([$id]);

        $stmt = $this->db->prepare('DELETE FROM Produit_etat WHERE idProduit = ?');
        $stmt->execute([$id]);

        $stmt = $this->db->prepare('DELETE FROM Historique WHERE idProduit = ?');
        $stmt->execute([$id]);

        $stmt = $this->db->prepare('DELETE FROM Produit WHERE id = ? AND deleted_at IS NOT NULL');
        $stmt->execute([$id]);
        return $stmt->rowCount();
    }

    public function rechercheProduit($searchTerm = '' , $idCategorie = null, $idEtat = null , $prixMin = null, $prixMax = null){ 
        $sql = "SELECT p.*, c.libelle AS categorie_nom, e.libelle AS etat_nom
                FROM Produit p
                JOIN Categorie c ON p.idCategorie = c.id
                LEFT JOIN Etat e ON p.idEtat = e.id
                WHERE p.deleted_at IS NULL";

        if(!empty($searchTerm)){
            $sql .= " AND (p.libelle LIKE '%$searchTerm%' OR p.description LIKE '%$searchTerm%')";
        }
        if(!empty($idCategorie)){
            $sql .= " AND p.idCategorie = $idCategorie";
        }
        if(!empty($idEtat)){
            $sql .= " AND p.idEtat = $idEtat";
        }
        if(!empty($prixMin)){
            $sql .= " AND p.PU >= $prixMin";
        }
        if(!empty($prixMax)){
            $sql .= " AND p.PU <= $prixMax";
        }
        if(!empty($prixMin) && !empty($prixMax)){
            $sql .= " AND p.PU BETWEEN $prixMin AND $prixMax";
        
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

}