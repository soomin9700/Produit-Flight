<?php

namespace app\models;

use PDO;

class AuditLog
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function enregistrer(
        string $action,
        ?int $utilisateurId = null,
        ?string $typeCible = null,
        ?int $cibleId = null,
        ?string $details = null
    ): void {
        // Les appels applicatifs fournissent des codes d’action et des détails fixes,
        // jamais les mots de passe, jetons, ni le contenu brut des formulaires.
        $stmt = $this->db->prepare('INSERT INTO AuditLog
            (idUtilisateur, Action, typeCible, idCible, details)
            VALUES (:user, :action, :target_type, :target_id, :details)');
        $stmt->execute([
            'user' => $utilisateurId,
            'action' => $action,
            'target_type' => $typeCible,
            'target_id' => $cibleId,
            'details' => $details,
        ]);
    }

    public function rechercher(array $filtres, int $limite, int $offset): array
    {
        [$where, $params] = $this->conditions($filtres);
        $stmt = $this->db->prepare("SELECT a.id, a.idUtilisateur, a.date, a.Action, a.typeCible,
                a.idCible, a.details, u.nom AS nomUtilisateur
            FROM AuditLog a LEFT JOIN Utilisateur u ON u.id = a.idUtilisateur
            WHERE {$where} ORDER BY a.date DESC, a.id DESC LIMIT :limite OFFSET :offset");
        foreach ($params as $name => $value) {
            $stmt->bindValue($name, $value);
        }
        $stmt->bindValue(':limite', $limite, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function compter(array $filtres): int
    {
        [$where, $params] = $this->conditions($filtres);
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM AuditLog a WHERE {$where}");
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

    public function utilisateurs(): array
    {
        $stmt = $this->db->prepare("SELECT u.id, u.nom FROM Utilisateur u
            UNION
            SELECT a.idCible AS id, '[Utilisateur supprimé]' AS nom FROM AuditLog a
            WHERE a.typeCible = 'Utilisateur' AND a.idCible IS NOT NULL
              AND NOT EXISTS (SELECT 1 FROM Utilisateur u WHERE u.id = a.idCible)
            ORDER BY nom COLLATE NOCASE, id");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    private function conditions(array $filtres): array
    {
        $clauses = ['1 = 1'];
        $params = [];
        if ($filtres['action'] !== '') {
            $clauses[] = 'a.Action LIKE :action';
            $params[':action'] = '%' . $filtres['action'] . '%';
        }
        if ($filtres['utilisateur'] > 0) {
            $clauses[] = '(a.idUtilisateur = :utilisateur_acteur OR (a.typeCible = \'Utilisateur\' AND a.idCible = :utilisateur_cible))';
            $params[':utilisateur_acteur'] = $filtres['utilisateur'];
            $params[':utilisateur_cible'] = $filtres['utilisateur'];
        }
        if ($filtres['dateDebut'] !== '') {
            $clauses[] = "date(a.date) >= date(:date_debut)";
            $params[':date_debut'] = $filtres['dateDebut'];
        }
        if ($filtres['dateFin'] !== '') {
            $clauses[] = "date(a.date) <= date(:date_fin)";
            $params[':date_fin'] = $filtres['dateFin'];
        }
        return [implode(' AND ', $clauses), $params];
    }
}
