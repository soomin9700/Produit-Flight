<?php

namespace app\controllers;

use app\models\Utilisateur;
use Flight;
use flight\Engine;

class AdminClientController
{
    protected Engine $app;

    public function __construct(Engine $app)
    {
        $this->app = $app;
    }

    public function index(): void
    {
        $clients = (new Utilisateur(Flight::db()))->getClients();

        $this->app->render('admin/clients', [
            'clients' => $clients,
        ]);
    }
}
