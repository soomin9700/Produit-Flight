<?php

namespace app\api\v1;

use app\models\Panier;
use Flight;

class CommandeControllerV1
{
    private const CHAMPS_MODIFIABLES = ['idUtilisateur', 'daty', 'idStatut', 'dateEcheance', 'montant'];

    public static function lister(): void
    {
        Flight::json((new Panier(Flight::db()))->getAllCpl());
    }

    public static function lire(int $id): void
    {
        $commande = (new Panier(Flight::db()))->getByIdCpl($id);
        if (!$commande) {
            Flight::json(['error' => 'Commande introuvable'], 404);
            return;
        }

        Flight::json($commande);
    }

    public static function creer(): void
    {
        $data = self::lireJson();
        if ($data === null) {
            return;
        }

        if (!isset($data['idUtilisateur']) || !is_numeric($data['idUtilisateur']) || (int) $data['idUtilisateur'] < 1) {
            Flight::json(['error' => 'Le champ idUtilisateur est obligatoire et doit être un entier positif'], 400);
            return;
        }

        $data = self::filtrerChamps($data);
        try {
            $id = (new Panier(Flight::db()))->create($data);
        } catch (\Throwable $e) {
            Flight::json(['error' => 'Création impossible. Vérifie les identifiants utilisateur et statut.'], 400);
            return;
        }

        Flight::response()->status(201);
        Flight::response()->header('Location', "/api/v1/commandes/$id");
        Flight::json(['id' => (int) $id, 'message' => 'Commande créée']);
    }

    public static function modifier(int $id): void
    {
        $model = new Panier(Flight::db());
        if (!$model->getById($id)) {
            Flight::json(['error' => 'Commande introuvable'], 404);
            return;
        }

        $data = self::lireJson();
        if ($data === null) {
            return;
        }
        $data = self::filtrerChamps($data);
        if ($data === []) {
            Flight::json(['error' => 'Aucun champ modifiable fourni'], 400);
            return;
        }

        if (isset($data['idUtilisateur']) && (!is_numeric($data['idUtilisateur']) || (int) $data['idUtilisateur'] < 1)) {
            Flight::json(['error' => 'idUtilisateur doit être un entier positif'], 400);
            return;
        }

        try {
            $model->update($id, $data);
        } catch (\Throwable $e) {
            Flight::json(['error' => 'Modification impossible. Vérifie les identifiants utilisateur et statut.'], 400);
            return;
        }

        Flight::json(['message' => 'Commande modifiée']);
    }

    public static function supprimer(int $id): void
    {
        $model = new Panier(Flight::db());
        if ($model->softDelete($id) !== 1) {
            Flight::json(['error' => 'Commande introuvable ou déjà supprimée'], 404);
            return;
        }

        Flight::response()->status(204);
    }

    private static function lireJson(): ?array
    {
        $data = json_decode(Flight::request()->getBody(), true);
        if (!is_array($data)) {
            Flight::json(['error' => 'Corps JSON invalide'], 400);
            return null;
        }

        foreach (array_keys($data) as $champ) {
            if (!in_array($champ, self::CHAMPS_MODIFIABLES, true)) {
                Flight::json(['error' => "Champ non autorisé : $champ"], 400);
                return null;
            }
        }

        return $data;
    }

    private static function filtrerChamps(array $data): array
    {
        return array_intersect_key($data, array_flip(self::CHAMPS_MODIFIABLES));
    }
}
