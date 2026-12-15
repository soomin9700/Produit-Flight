<?php

use app\api\v1\CommandeControllerV1;
require_once __DIR__ . '/Reponse.php';


Flight::group('/api/v1', function () {
    Flight::route('GET /commandes', [CommandeControllerV1::class, 'lister']);
    Flight::route('GET /commandes/@id', [CommandeControllerV1::class, 'lire']);

    

});

// Flight::group('/api', function () {
    Flight::map('notFound', function () {
        if (str_starts_with(Flight::request()->url, '/api')) {
            Reponse::erreur('Route introuvable', 404);
        } else {
            Flight::notFound();
        }
    });
// });
    Flight::route('GET /commandes',      [CommandeControllerV1::class, 'lister']);
    Flight::route('GET /commandes/@id',  [CommandeControllerV1::class, 'lire']);
    Flight::route('POST /commandes',     [CommandeControllerV1::class, 'creer']);
    Flight::route('PUT /commandes/@id',  [CommandeControllerV1::class, 'modifier']);
    Flight::route('DELETE /commandes/@id',  [CommandeControllerV1::class, 'supprimer']);
});
