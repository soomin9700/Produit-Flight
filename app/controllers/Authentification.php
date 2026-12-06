<?php

namespace app\controllers;

use flight\Engine;
use app\models\Users;
use app\models\Categories;
use app\models\Notifications;
use app\models\Objets;
use app\models\Echanges;
use app\models\Photos;
use Flight;

class Authentification {

	protected Engine $app;

	public function __construct($app) {
		$this->app = $app;
	}

    public function index(){
        $this->app->render('Auth/login', [
            'title' => 'Authentification',
        ]);
    }

	
}