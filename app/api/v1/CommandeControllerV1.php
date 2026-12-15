<?php

namespace app\api\v1;

use app\models\Panier;
use Flight;
use Reponse;

class CommandeControllerV1
{
    private const CHAMPS_MODIFIABLES = ['idUtilisateur', 'daty', 'idStatut', 'dateEcheance'];

    public static function lister(): void
    {
        Flight::json((new Panier(Flight::db()))->getAllCpl());
    }

    public static function lire(int $id): void
    {
        $commande = (new Panier(Flight::db()))->getByIdCpl($id);
        if (!$commande) {
            Reponse::erreur('Commande introuvable', 404);
            return;
        }

        Flight::json($commande);
    }

    public static function creer(): void
    {
        // $data = self::lireJson();
        $data = json_decode(Flight::request()->getBody(), true);
        if ($data === null) {
            return;
        }

        $erreurs = Panier::valider($data);

        if ($erreurs !== []) {
            $message = '';

            foreach ($erreurs as $champ => $erreur) {
                if ($message !== '') {
                    $message .= '; ';
                }

                $message .= $champ . ' : ' . $erreur;
            }

            Reponse::erreur($message, 400);
            return;
        }

        $data = self::filtrerChamps($data);
        $id = (new Panier(Flight::db()))->create($data);

        Flight::response()->status(201);
        Flight::response()->header('Location', "/api/v1/commandes/$id");
        Flight::json(['id' => (int) $id, 'message' => 'Commande créée']);
    }
    public static function modifier(int $id): void
    {
        $model = new Panier(Flight::db());
        if (!$model->getById($id)) {
            Reponse::erreur('Commande introuvable', 404);
            return;
        }

        $data = self::lireJson();
        if ($data === null) {
            return;
        }
        $data = self::filtrerChamps($data);
        if ($data === []) {
            Reponse::erreur('Aucun champ modifiable fourni', 400);
            return;
        }

        if (isset($data['idUtilisateur']) && (!is_numeric($data['idUtilisateur']) || (int) $data['idUtilisateur'] < 1)) {
            Reponse::erreur('idUtilisateur doit être un entier positif', 400);
            return;
        }

        try {
            $model->update($id, $data);
        } catch (\Throwable $e) {
            Reponse::erreur('Modification impossible. Vérifie les identifiants utilisateur et statut.', 400);
            return;
        }

        Flight::json(['message' => 'Commande modifiée']);
    }

    public static function supprimer(int $id): void
    {
        $model = new Panier(Flight::db());
        if ($model->softDelete($id) !== 1) {
            Reponse::erreur('Commande introuvable ou déjà supprimée', 404);
            return;
        }

        Flight::response()->status(204);
    }

    private static function lireJson(): ?array
    {
        $data = json_decode(Flight::request()->getBody(), true);
        if (!is_array($data)) {
            Reponse::erreur('Corps JSON invalide', 400);
            return null;
        }

        foreach (array_keys($data) as $champ) {
            if (!in_array($champ, self::CHAMPS_MODIFIABLES, true)) {
                Reponse::erreur("Champ non autorisé : $champ", 400);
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
