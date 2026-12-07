<?php

namespace app\models;

use PDO;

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

    /**
     * Recherche paginée utilisée par le catalogue client.
     */
    public function rechercheProduitPaginated(
        $searchTerm = '',
        $idCategorie = null,
        $idEtat = null,
        $prixMin = null,
        $prixMax = null,
        int $limit = 10,
        int $offset = 0
    ): array {
        [$where, $params] = $this->buildRechercheWhere($searchTerm, $idCategorie, $idEtat, $prixMin, $prixMax);

        $sql = "SELECT p.*, c.libelle AS categorie_nom, e.libelle AS etat_nom
                FROM Produit p
                JOIN Categorie c ON p.idCategorie = c.id
                LEFT JOIN Etat e ON p.idEtat = e.id"
            . $where
            . " ORDER BY p.id ASC LIMIT :limit OFFSET :offset";

        $stmt = $this->db->prepare($sql);
        foreach ($params as $name => $value) {
            $stmt->bindValue($name, $value, is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
        }
        $stmt->bindValue(':limit', max(1, $limit), PDO::PARAM_INT);
        $stmt->bindValue(':offset', max(0, $offset), PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Compte le nombre de produits correspondant aux filtres.
     */
    public function compterRechercheProduit(
        $searchTerm = '',
        $idCategorie = null,
        $idEtat = null,
        $prixMin = null,
        $prixMax = null
    ): int {
        [$where, $params] = $this->buildRechercheWhere($searchTerm, $idCategorie, $idEtat, $prixMin, $prixMax);

        $sql = "SELECT COUNT(*)
                FROM Produit p
                JOIN Categorie c ON p.idCategorie = c.id
                LEFT JOIN Etat e ON p.idEtat = e.id"
            . $where;

        $stmt = $this->db->prepare($sql);
        foreach ($params as $name => $value) {
            $stmt->bindValue($name, $value, is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
        }
        $stmt->execute();

        return (int) $stmt->fetchColumn();
    }

    private function buildRechercheWhere(
        $searchTerm,
        $idCategorie,
        $idEtat,
        $prixMin,
        $prixMax
    ): array {
        $conditions = [];
        $params = [];

        $searchTerm = trim((string) $searchTerm);
        if ($searchTerm !== '') {
            $conditions[] = "(p.libelle LIKE :searchLibelle OR p.description LIKE :searchDescription)";
            $params[':searchLibelle'] = '%' . $searchTerm . '%';
            $params[':searchDescription'] = '%' . $searchTerm . '%';
        }

        if ($idCategorie !== null && $idCategorie !== '' && filter_var($idCategorie, FILTER_VALIDATE_INT) !== false) {
            $conditions[] = "p.idCategorie = :idCategorie";
            $params[':idCategorie'] = (int) $idCategorie;
        }

        if ($idEtat !== null && $idEtat !== '' && filter_var($idEtat, FILTER_VALIDATE_INT) !== false) {
            $conditions[] = "p.idEtat = :idEtat";
            $params[':idEtat'] = (int) $idEtat;
        }

        if ($prixMin !== null && $prixMin !== '' && is_numeric($prixMin)) {
            $conditions[] = "p.PU >= :prixMin";
            $params[':prixMin'] = (float) $prixMin;
        }

        if ($prixMax !== null && $prixMax !== '' && is_numeric($prixMax)) {
            $conditions[] = "p.PU <= :prixMax";
            $params[':prixMax'] = (float) $prixMax;
        }

        $where = empty($conditions) ? '' : ' WHERE ' . implode(' AND ', $conditions);

        return [$where, $params];
    }
}