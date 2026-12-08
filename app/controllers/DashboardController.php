<?php

namespace app\controllers;

use app\models\Categories;
use app\models\Etat;
use app\models\Produit;
use flight\Engine;
use app\models\Panier;
use app\models\PanierProduit;
use Flight;

class DashboardController {
    protected Engine $app;

    public function __construct(Engine $app)
    {
        $this->app = $app;
    }


    public function index(): void
    {
        $statDay = (new Panier(Flight::db()))->getStatDay();
        $statVenteMois = (new Panier(Flight::db()))->getStatVenteMois();
        $prodStat = (new Panier(Flight::db()))->getProdStat();
        $nonce = $this->app->get('csp_nonce');

        $this->app->render('admin/dashboard', [
            'nonce' => $nonce,
            'statDay' => $statDay,
            'statVenteMois' => $statVenteMois,
            'prodStat' => $prodStat
        ]);
    }

}
