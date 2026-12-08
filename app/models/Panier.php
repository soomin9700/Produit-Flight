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

    public function getStatDay(){
        $sql = "WITH Jours(numero, jour) AS (
                VALUES
                    (0, 'Dimanche'),
                    (1, 'Lundi'),
                    (2, 'Mardi'),
                    (3, 'Mercredi'),
                    (4, 'Jeudi'),
                    (5, 'Vendredi'),
                    (6, 'Samedi')
            )
            SELECT
                Jours.jour,
                COUNT(Panier.id) AS nombre_panier
            FROM Jours
            LEFT JOIN Panier
                ON CAST(strftime('%w', Panier.daty) AS INTEGER) = Jours.numero
            GROUP BY Jours.numero, Jours.jour
            ORDER BY Jours.numero";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getStatVenteMois(){
        $sql = "SELECT
                strftime('%Y-%m', p.daty) AS mois,
                SUM(pp.qte * pp.PU) AS chiffre_affaires
            FROM Panier p
            JOIN Panier_Produit pp ON pp.idPanier = p.id
            WHERE p.daty >= date('now', 'start of month', '-4 months')
            GROUP BY strftime('%Y-%m', p.daty)
            ORDER BY mois ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getProdStat(){
        $sql = "SELECT
                pr.libelle AS produit,
                SUM(pp.qte) AS quantite_vendue
            FROM Panier_Produit pp
            JOIN Produit pr ON pp.idProduit = pr.id
            GROUP BY pp.idProduit
            ORDER BY quantite_vendue DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}