<?php

namespace app\models;

use PDO;

class PanierProduit extends BaseModel
{
    protected $table = 'Panier_Produit';
    protected $pk = ['idPanier', 'idProduit'];

    public function getById($id): array
    {
        if (!$this->hasCompositeId($id)) {
            return [];
        }

        $sql = "SELECT * FROM {$this->table} WHERE idPanier = ? AND idProduit = ? LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id['idPanier'], $id['idProduit']]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
    }

    public function update($id, array $data): int
    {
        if (!$this->hasCompositeId($id) || empty($data)) {
            return 0;
        }

        $cols = array_keys($data);
        $sets = array_map(function ($column) { return "{$column} = ?"; }, $cols);
        $sql = "UPDATE {$this->table} SET " . implode(',', $sets)
            . ' WHERE idPanier = ? AND idProduit = ?';
        $params = array_merge(array_values($data), [$id['idPanier'], $id['idProduit']]);
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->rowCount();
    }

    public function delete($id): int
    {
        if (!$this->hasCompositeId($id)) {
            return 0;
        }

        $sql = "DELETE FROM {$this->table} WHERE idPanier = ? AND idProduit = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id['idPanier'], $id['idProduit']]);
        $deleted = $stmt->rowCount();
        if ($deleted > 0) {
            $actorId = isset($_SESSION['user']['id']) ? (int) $_SESSION['user']['id'] : null;
            (new AuditLog($this->db))->enregistrer(
                'SUPPRESSION_DEFINITIVE',
                $actorId,
                'Panier_Produit',
                (int) $id['idProduit'],
                'idPanier ' . (int) $id['idPanier']
            );
        }
        return $deleted;
    }

    public function exists($id): bool
    {
        if (!$this->hasCompositeId($id)) {
            return false;
        }

        $sql = "SELECT 1 FROM {$this->table} WHERE idPanier = ? AND idProduit = ? LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id['idPanier'], $id['idProduit']]);
        return $stmt->fetchColumn() !== false;
    }

    private function hasCompositeId($id): bool
    {
        return is_array($id) && isset($id['idPanier'], $id['idProduit']);
    }

    public function getByPanierId($idPanier): array
    {
        $sql = "SELECT pp.*, p.libelle AS produit_libelle
                FROM {$this->table} pp
                JOIN Produit p ON pp.idProduit = p.id
                WHERE pp.idPanier = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$idPanier]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
