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
        return $stmt->fetchAll();
    }

    public function getByIdCpl($id){
        $query = "SELECT p.*, c.libelle AS categorie_nom, e.libelle AS etat_nom
                  FROM Produit p
                  JOIN Categorie c ON p.idCategorie = c.id
                  LEFT JOIN Etat e ON p.idEtat = e.id
                  WHERE p.id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    
    public function rechercheProduit($searchTerm = '' , $idCategorie = null, $idEtat = null , $prixMin = null, $prixMax = null){ 
        $sql = "SELECT p.*, c.libelle AS categorie_nom, e.libelle AS etat_nom
                FROM Produit p
                JOIN Categorie c ON p.idCategorie = c.id
                LEFT JOIN Etat e ON p.idEtat = e.id
                WHERE 1=1";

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