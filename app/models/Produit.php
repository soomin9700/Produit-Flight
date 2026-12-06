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
                  LEFT JOIN Etat e ON p.idEtat = e.id";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getByIdCpl($id){
        $query = "SELECT p.*, c.libelle AS categorie_nom, e.libelle AS etat_nom
                  FROM Produit p
                  JOIN Categorie c ON p.idCategorie = c.id
                  LEFT JOIN Etat e ON p.idEtat = e.id
                  WHERE p.id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }
}