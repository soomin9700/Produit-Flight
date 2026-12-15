<?php

namespace app\api\v1;

use \app\models\Panier;

use \Flight;



class CommandeControllerV1
{
    public static function lister(): void
    {
        $liste = (new Panier(Flight::db()))->getAllCpl();
        Flight::json($liste);

    }

    // Lire une commande par son ID

    public static function lire(int $id): void
    {
        $commande = (new Panier(Flight::db()))->getByIdCpl($id);
        if ($commande) {
            Flight::json($commande);
        } else {
            Flight::json(['error' => 'Commande not found'], 404);
        }
    }
}