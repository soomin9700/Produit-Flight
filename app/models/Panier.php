<?php

namespace app\models;

class Panier extends BaseModel
{
    protected $table = 'Panier';
    protected $pk = 'id';


    public static function valider(array $data): array
    {
        $erreurs = [];
        if (empty($data['idUtilisateur']))
            $erreurs['idUtilisateur'] = 'obligatoire';
        if (!isset($data['montant']) || $data['montant'] < 0)
            $erreurs['montant'] = 'entier positif attendu';
        // TODO : statut parmi une liste autorisée, date au format AAAA-MM-JJ
        return $erreurs;
    }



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
        $query = "SELECT p.*, u.nom AS utilisateur_nom, s.libelle AS statut_commande
                  FROM Panier p
                  JOIN Utilisateur u ON p.idUtilisateur = u.id
                  LEFT JOIN StatutCommande s ON s.id = p.idStatut
                  WHERE p.id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$id]);
        return $stmt->fetch() ?: [];
    }

    public function getStatusHistory(int $orderId): array
    {
        $stmt = $this->db->prepare("SELECT h.dateChangement, ancien.libelle AS ancienStatut,
                nouveau.libelle AS nouveauStatut, u.nom AS utilisateur
            FROM HistoriqueStatutCommande h
            LEFT JOIN StatutCommande ancien ON ancien.id = h.ancienStatutId
            JOIN StatutCommande nouveau ON nouveau.id = h.nouveauStatutId
            JOIN Utilisateur u ON u.id = h.idUtilisateur
            WHERE h.idPanier = :id
            ORDER BY h.dateChangement ASC, h.id ASC");
        $stmt->execute(['id' => $orderId]);
        return $stmt->fetchAll();
    }

    public function getAllowedNextStatuses(int $orderId): array
    {
        $stmt = $this->db->prepare("SELECT s.code FROM Panier p
            JOIN StatutCommande s ON s.id = p.idStatut WHERE p.id = :id");
        $stmt->execute(['id' => $orderId]);
        $current = $stmt->fetchColumn();
        if ($current === false) {
            return [];
        }

        $transitions = [
            'attente' => ['confirmee', 'annulee'],
            'confirmee' => ['preparation', 'annulee'],
            'preparation' => ['expediee'],
            'expediee' => ['livree'],
            'livree' => [],
            'annulee' => [],
        ];
        $nextCodes = $transitions[$current] ?? [];
        if ($nextCodes === []) {
            return [];
        }

        $placeholders = implode(',', array_fill(0, count($nextCodes), '?'));
        $options = $this->db->prepare("SELECT id, code, libelle FROM StatutCommande WHERE code IN ({$placeholders}) ORDER BY id");
        $options->execute($nextCodes);
        return $options->fetchAll();
    }

    public function initializeStatus(int $orderId, int $userId): void
    {
        $stmt = $this->db->prepare("SELECT id FROM StatutCommande WHERE code = 'attente'");
        $stmt->execute();
        $statusId = (int) $stmt->fetchColumn();
        if ($statusId <= 0) {
            throw new \RuntimeException('Le statut initial de commande est introuvable.');
        }

        $update = $this->db->prepare('UPDATE Panier SET idStatut = :status WHERE id = :id');
        $update->execute(['status' => $statusId, 'id' => $orderId]);
        $history = $this->db->prepare('INSERT INTO HistoriqueStatutCommande
            (idPanier, ancienStatutId, nouveauStatutId, idUtilisateur)
            VALUES (:order, NULL, :status, :user)');
        $history->execute(['order' => $orderId, 'status' => $statusId, 'user' => $userId]);
    }

    public function changeStatus(int $orderId, int $targetStatusId, int $userId): bool
    {
        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare("SELECT s.id, s.code FROM Panier p
                JOIN StatutCommande s ON s.id = p.idStatut WHERE p.id = :id");
            $stmt->execute(['id' => $orderId]);
            $current = $stmt->fetch();
            if (!$current) {
                $this->db->rollBack();
                return false;
            }

            $allowed = $this->getAllowedNextStatuses($orderId);
            $targetAllowed = false;
            foreach ($allowed as $option) {
                if ((int) $option['id'] === $targetStatusId) {
                    $targetAllowed = true;
                    break;
                }
            }
            if (!$targetAllowed) {
                $this->db->rollBack();
                return false;
            }

            $update = $this->db->prepare('UPDATE Panier SET idStatut = :target WHERE id = :id AND idStatut = :current');
            $update->execute(['target' => $targetStatusId, 'id' => $orderId, 'current' => $current['id']]);
            if ($update->rowCount() !== 1) {
                $this->db->rollBack();
                return false;
            }

            $history = $this->db->prepare('INSERT INTO HistoriqueStatutCommande
                (idPanier, ancienStatutId, nouveauStatutId, idUtilisateur)
                VALUES (:order, :old, :new, :user)');
            $history->execute([
                'order' => $orderId,
                'old' => $current['id'],
                'new' => $targetStatusId,
                'user' => $userId,
            ]);
            $this->db->commit();
            return true;
        } catch (\Throwable $error) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $error;
        }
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

    public function getByIdForUser(int $id, int $userId): array
    {
        $query = "SELECT p.*, u.nom AS utilisateur_nom
                  FROM Panier p
                  JOIN Utilisateur u ON p.idUtilisateur = u.id
                  WHERE p.id = ? AND p.idUtilisateur = ?
                  LIMIT 1";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$id, $userId]);

        return $stmt->fetch() ?: [];
    }

    public function getTrash(): array
    {
        $query = "SELECT p.*, u.nom AS utilisateur_nom, s.libelle AS statut_commande
                  FROM Panier p
                  JOIN Utilisateur u ON p.idUtilisateur = u.id
                  LEFT JOIN StatutCommande s ON s.id = p.idStatut
                  WHERE p.deleted_at IS NOT NULL
                  ORDER BY p.deleted_at DESC, p.id DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function getDeletedByIdCpl(int $id): array
    {
        $query = "SELECT p.*, u.nom AS utilisateur_nom, s.libelle AS statut_commande
                  FROM Panier p
                  JOIN Utilisateur u ON p.idUtilisateur = u.id
                  LEFT JOIN StatutCommande s ON s.id = p.idStatut
                  WHERE p.id = ? AND p.deleted_at IS NOT NULL
                  LIMIT 1";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$id]);

        return $stmt->fetch() ?: [];
    }

    public function softDelete(int $id): int
    {
        $stmt = $this->db->prepare(
            'UPDATE Panier SET deleted_at = CURRENT_TIMESTAMP WHERE id = ? AND deleted_at IS NULL'
        );
        $stmt->execute([$id]);

        return $stmt->rowCount();
    }

    public function softDeleteForUser(int $id, int $userId): int
    {
        $stmt = $this->db->prepare(
            'UPDATE Panier
             SET deleted_at = CURRENT_TIMESTAMP
             WHERE id = ? AND idUtilisateur = ? AND deleted_at IS NULL'
        );
        $stmt->execute([$id, $userId]);

        return $stmt->rowCount();
    }

    public function restore(int $id): int
    {
        $stmt = $this->db->prepare(
            'UPDATE Panier SET deleted_at = NULL WHERE id = ? AND deleted_at IS NOT NULL'
        );
        $stmt->execute([$id]);

        return $stmt->rowCount();
    }

    public function restoreForUser(int $id, int $userId): int
    {
        $stmt = $this->db->prepare(
            'UPDATE Panier SET deleted_at = NULL WHERE id = ? AND idUtilisateur = ? AND deleted_at IS NOT NULL'
        );
        $stmt->execute([$id, $userId]);

        return $stmt->rowCount();
    }

    public function deletePermanently(int $id): int
    {
        $stmt = $this->db->prepare('DELETE FROM Panier_Produit WHERE idPanier = ?');
        $stmt->execute([$id]);

        $stmt = $this->db->prepare('DELETE FROM HistoriqueStatutCommande WHERE idPanier = ?');
        $stmt->execute([$id]);

        $stmt = $this->db->prepare('DELETE FROM Panier WHERE id = ? AND deleted_at IS NOT NULL');
        $stmt->execute([$id]);

        return $stmt->rowCount();
    }

    public function recherche(
        $date1 = null,
        $date2 = null,
        $idUtilisateur = null,
        int $limit = 0,
        int $offset = 0,
        ?bool $deleted = null,
        bool $onlyOverdue = false
    ): array {
        $sql = "SELECT p.*, u.nom AS utilisateur_nom, s.libelle AS statut_commande
                FROM Panier p
                JOIN Utilisateur u ON p.idUtilisateur = u.id
                LEFT JOIN StatutCommande s ON s.id = p.idStatut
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
        if ($deleted !== null) {
            $sql .= $deleted ? ' AND p.deleted_at IS NOT NULL' : ' AND p.deleted_at IS NULL';
        }
        if ($onlyOverdue) {
            $sql .= $this->overdueOrdersCondition();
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

    public function countRecherche(
        $date1 = null,
        $date2 = null,
        $idUtilisateur = null,
        ?bool $deleted = null,
        bool $onlyOverdue = false
    ): int {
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
        if ($deleted !== null) {
            $sql .= $deleted ? ' AND p.deleted_at IS NOT NULL' : ' AND p.deleted_at IS NULL';
        }
        if ($onlyOverdue) {
            $sql .= $this->overdueOrdersCondition();
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

    public function countOverdueOrders(): int
    {
        $stmt = $this->db->query(
            'SELECT COUNT(*) FROM Panier p WHERE 1 = 1' . $this->overdueOrdersCondition()
        );

        return (int) $stmt->fetchColumn();
    }

    private function overdueOrdersCondition(): string
    {
        return " AND p.deleted_at IS NULL
                 AND p.dateEcheance IS NOT NULL
                 AND p.dateEcheance <= CURRENT_TIMESTAMP
                 AND NOT EXISTS (
                     SELECT 1
                     FROM StatutCommande statut_final
                     WHERE statut_final.id = p.idStatut
                       AND statut_final.code IN ('livree', 'annulee')
                 )";
    }

    public function getDashboardKpis(?string $date1, ?string $date2, string $client = ''): array
    {
        list($where, $params) = $this->buildDashboardFilters($date1, $date2, $client);
        $sql = "SELECT
                    COUNT(*) AS nombre_commandes,
                    COALESCE(SUM(commandes.chiffre_affaires), 0) AS chiffre_affaires,
                    COALESCE(AVG(commandes.chiffre_affaires), 0) AS panier_moyen,
                    COALESCE(SUM(commandes.quantite_vendue), 0) AS quantite_vendue
                FROM (
                    SELECT
                        p.id,
                        COALESCE(SUM(pp.qte * pp.PU), 0) AS chiffre_affaires,
                        COALESCE(SUM(pp.qte), 0) AS quantite_vendue
                    FROM Panier p
                    JOIN Utilisateur u ON p.idUtilisateur = u.id
                    LEFT JOIN Panier_Produit pp ON pp.idPanier = p.id
                    WHERE {$where}
                    GROUP BY p.id
                ) AS commandes";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetch() ?: [
            'nombre_commandes' => 0,
            'chiffre_affaires' => 0,
            'panier_moyen' => 0,
            'quantite_vendue' => 0,
        ];
    }

    public function rechercheDashboard(
        ?string $date1,
        ?string $date2,
        string $client = '',
        int $limit = 0,
        int $offset = 0
    ): array {
        list($where, $params) = $this->buildDashboardFilters($date1, $date2, $client);
        $sql = "SELECT
                    p.id,
                    p.daty,
                    u.nom AS utilisateur_nom,
                    COALESCE(SUM(pp.qte * pp.PU), 0) AS chiffre_affaires,
                    COALESCE(SUM(pp.qte), 0) AS quantite_vendue
                FROM Panier p
                JOIN Utilisateur u ON p.idUtilisateur = u.id
                LEFT JOIN Panier_Produit pp ON pp.idPanier = p.id
                WHERE {$where}
                GROUP BY p.id, p.daty, u.nom
                ORDER BY p.daty DESC, p.id DESC";
        if ($limit > 0) {
            $sql .= ' LIMIT ? OFFSET ?';
            $params[] = $limit;
            $params[] = max(0, $offset);
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    public function countDashboard(?string $date1, ?string $date2, string $client = ''): int
    {
        list($where, $params) = $this->buildDashboardFilters($date1, $date2, $client);
        $sql = "SELECT COUNT(*)
                FROM Panier p
                JOIN Utilisateur u ON p.idUtilisateur = u.id
                WHERE {$where}";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return (int) $stmt->fetchColumn();
    }

    private function buildDashboardFilters(?string $date1, ?string $date2, string $client): array
    {
        $where = '1 = 1';
        $params = [];

        if ($date1 !== null) {
            $where .= ' AND p.daty >= ?';
            $params[] = $date1 . ' 00:00:00';
        }
        if ($date2 !== null) {
            $where .= ' AND p.daty <= ?';
            $params[] = $date2 . ' 23:59:59';
        }
        if ($client !== '') {
            $where .= ' AND u.nom LIKE ?';
            $params[] = '%' . $client . '%';
        }

        return [$where, $params];
    }

    public function getStatDay()
    {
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

    public function getStatVenteMois()
    {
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

    public function getProdStat()
    {
        $sql = "SELECT
                pr.libelle AS produit,
                COALESCE(SUM(pp.qte), 0) AS quantite_vendue
            FROM Produit pr
            LEFT JOIN Panier_Produit pp
                ON pp.idProduit = pr.id
            GROUP BY pr.id, pr.libelle
            ORDER BY quantite_vendue DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
