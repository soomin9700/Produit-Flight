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
        $sql = "WITH RECURSIVE Mois(date_mois) AS (
                SELECT date('now', 'start of month', '-4 months')

                UNION ALL

                SELECT date(date_mois, '+1 month')
                FROM Mois
                WHERE date_mois < date('now', 'start of month')
            )
            SELECT
                strftime('%Y-%m', Mois.date_mois) AS mois,
                COALESCE(SUM(pp.qte * pp.PU), 0) AS chiffre_affaires
            FROM Mois
            LEFT JOIN Panier p
                ON strftime('%Y-%m', p.daty) = strftime('%Y-%m', Mois.date_mois)
            LEFT JOIN Panier_Produit pp
                ON pp.idPanier = p.id
            GROUP BY Mois.date_mois
            ORDER BY Mois.date_mois ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getProdStat(){
        $sql = "SELECT
                pr.libelle AS produit,
                COALESCE(SUM(pp.qte), 0) AS quantite_vendue
            FROM Produit pr
            LEFT JOIN Panier_Produit pp
                ON pp.idProduit = pr.id
            GROUP BY pr.id, pr.libelle
            ORDER BY quantite_vendue DESC;";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}