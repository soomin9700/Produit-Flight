<?php

namespace app\models;

class Panier extends BaseModel
{
    protected $table = 'Panier';
    protected $pk = 'id';



    public function getAllCpl()
    {
        $query = "SELECT p.*, u.nom AS utilisateur_nom
                  FROM Panier p
                  JOIN Utilisateur u ON p.idUtilisateur = u.id";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getByIdCpl(int $id): array
    {
        $query = "SELECT p.*, u.nom AS utilisateur_nom
                  FROM Panier p
                  JOIN Utilisateur u ON p.idUtilisateur = u.id
                  WHERE p.id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$id]);
        return $stmt->fetch() ?: [];
    }

    public function getByUserId(int $userId): array
    {
        $query = "SELECT p.*, u.nom AS utilisateur_nom
                  FROM Panier p
                  JOIN Utilisateur u ON p.idUtilisateur = u.id
                  WHERE p.idUtilisateur = ?";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function recherche(
        $date1 = null,
        $date2 = null,
        $idUtilisateur = null,
        int $limit = 0,
        int $offset = 0
    ): array
    {
        $sql = "SELECT p.*, u.nom AS utilisateur_nom
                FROM Panier p
                JOIN Utilisateur u ON p.idUtilisateur = u.id
                WHERE 1=1";
        $params = [];

        if ($date1 !== null) {
            $sql .= " AND p.daty >= ?";
            $params[] = $date1 . ' 00:00:00';
        }
        if ($date2 !== null) {
            $sql .= " AND p.daty <= ?";
            $params[] = $date2 . ' 23:59:59';
        }
        if ($idUtilisateur !== null && $idUtilisateur !== '') {
            $sql .= " AND p.idUtilisateur = ?";
            $params[] = $idUtilisateur;
        }

        $sql .= " ORDER BY p.daty DESC";
        if ($limit > 0) {
            $sql .= " LIMIT ? OFFSET ?";
            $params[] = $limit;
            $params[] = max(0, $offset);
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function countRecherche($date1 = null, $date2 = null, $idUtilisateur = null): int
    {
        $sql = "SELECT COUNT(*)
                FROM Panier p
                WHERE 1=1";
        $params = [];

        if ($date1 !== null) {
            $sql .= " AND p.daty >= ?";
            $params[] = $date1 . ' 00:00:00';
        }
        if ($date2 !== null) {
            $sql .= " AND p.daty <= ?";
            $params[] = $date2 . ' 23:59:59';
        }
        if ($idUtilisateur !== null && $idUtilisateur !== '') {
            $sql .= " AND p.idUtilisateur = ?";
            $params[] = $idUtilisateur;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }
}