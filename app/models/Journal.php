<?php

namespace app\models;

class Journal extends BaseModel
{
    protected $table = 'Journal';
    protected $pk = 'id';

    public function enregistrer(
        string $action,
        string $typeEntite,
        int $idEntite,
        string $libelleEntite,
        int $idUtilisateur
    ): void {
        $stmt = $this->db->prepare(
            'INSERT INTO Journal (action, type_entite, id_entite, libelle_entite, id_utilisateur)
             VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->execute([$action, $typeEntite, $idEntite, $libelleEntite, $idUtilisateur]);
    }
}
