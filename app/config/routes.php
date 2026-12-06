<?php

use app\controllers\ApiExampleController;
use app\middlewares\SecurityHeadersMiddleware;
use flight\Engine;
use flight\net\Router;
use app\controllers\Authentification;
use app\models\Users;
use app\models\Categories;
use app\models\Objets;
use app\models\Echanges;
use app\models\Notifications;
use app\models\Photos;



// Helper : vérifier si l'utilisateur est connecté, sinon rediriger
function requireLogin() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (empty($_SESSION['user'])) {
        Flight::redirect('/login');
        return false;
    }
    return $_SESSION['user'];
}

$router->group('', function(Router $router) use ($app) {

	$router->get('/', function() use ($app) {
		$auth = new Authentification($app);
		$auth->index();
	});


	
}, [ SecurityHeadersMiddleware::class ]);