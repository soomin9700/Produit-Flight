<?php

use app\controllers\ApiExampleController;
use app\controllers\DashboardController;
use app\middlewares\SecurityHeadersMiddleware;
use app\middlewares\PostIdempotencyMiddleware;
use flight\Engine;
use flight\net\Router;
use app\controllers\Authentification;
use app\controllers\PasswordResetController;
use app\controllers\EmailVerificationController;
use app\controllers\AdminClientController;
use app\controllers\ClientController;
use app\controllers\CommandeController;
use app\controllers\CorbeilleController;
use app\controllers\ProduitController;
use app\controllers\ProfileController;
use app\controllers\AuditController;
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
    if (array_key_exists('email_verified_at', $_SESSION['user']) && empty($_SESSION['user']['email_verified_at'])) {
        unset($_SESSION['user']);
        Flight::redirect('/login');
        return false;
    }
    return $_SESSION['user'];
}

// function requireAdmin() {
// 	if (session_status() === PHP_SESSION_NONE) {
// 		session_start();
// 	}
// 	if (empty($_SESSION['user']) || $_SESSION['user']['idRole'] !== 1) {
// 		Flight::redirect('/login');
// 		return false;
// 	}
// 	return $_SESSION['user'];
// }

function requireRole($idRole) {
	if (session_status() === PHP_SESSION_NONE) {
		session_start();
	}
	if (
		empty($_SESSION['user']) ||
		(array_key_exists('email_verified_at', $_SESSION['user']) && empty($_SESSION['user']['email_verified_at'])) ||
		!in_array((int) $_SESSION['user']['idRole'], array_map('intval', (array) $idRole), true)
	) {
		Flight::redirect('/login');
		return false;
	}
	return $_SESSION['user'];
}



$router->group('', function(Router $router) use ($app) {

	$router->get('/', function() use ($app) {
		// $auth = new Authentification($app);
		// $auth->index();
		(new ClientController($app))->recherche();
	});

	$router->get('/login', function() use ($app) {
		$auth = new Authentification($app);
		$auth->index();
	});

	$router->get('/mot-de-passe-oublie', function() use ($app) {
		(new PasswordResetController($app))->requestForm();
	});

	$router->post('/mot-de-passe-oublie', function() use ($app) {
		(new PasswordResetController($app))->requestReset();
	});

	$router->get('/reinitialiser-mot-de-passe', function() use ($app) {
		(new PasswordResetController($app))->resetForm();
	});

	$router->post('/reinitialiser-mot-de-passe', function() use ($app) {
		(new PasswordResetController($app))->resetPassword();
	});

	$router->get('/verifier-email', function() use ($app) {
		(new EmailVerificationController($app))->verify();
	});

	$router->post('/login', function() use ($app) {
		$auth = new Authentification($app);
		$auth->login();
	});

	$router->post('/logout', function() use ($app) {
		$auth = new Authentification($app);
		$auth->logout();
	});

	$router->get('/produits', function() use ($app) {
		if (requireLogin() === false) {
			return;
		}
		(new ProduitController($app))->index();
	});


	$router->get('/client/produits', function() use ($app) {
		if (!requireRole(2)) {
			return;
		}
		(new ClientController($app))->recherche();
	});

	$router->get('/client/recherche', function() use ($app) {
		// if (requireRole(1) === false ) {
		// 	return;
		// }
		(new ClientController($app))->recherche();
	});

	$router->get('/client/panier', function() use ($app) {
		if (requireRole(2) === false) {
			return;
		}
		(new ClientController($app))->panier();
	});

	$router->get('/client/commandes', function() use ($app) {
		if (requireRole(2) === false) {
			return;
		}
		(new CommandeController($app))->index();
	});

	$router->get('/client/commandes/@id', function($id) use ($app) {
		if (requireRole(2) === false) {
			return;
		}
		(new CommandeController($app))->show((int) $id);
	});

	$router->post('/client/commandes/@id/corbeille', function($id) use ($app) {
		if (requireRole(2) === false) {
			return;
		}
		(new CommandeController($app))->moveToTrash((int) $id);
	});

	$router->post('/client/commandes/@id/restaurer', function($id) use ($app) {
		if (requireRole(2) === false) {
			return;
		}
		(new CommandeController($app))->restoreForClient((int) $id);
	});

	$router->get('/admin/clients', function() use ($app) {
		if (requireRole(1) === false) {
			return;
		}
		(new AdminClientController($app))->index();
	});

	$router->get('/admin/journal', function() use ($app) {
		if (requireRole(1) === false) {
			return;
		}
		(new AuditController($app))->index();
	});

	$router->get('/admin/emails', function() use ($app) {
		if (requireRole(1) === false) {
			return;
		}
		(new AdminClientController($app))->emailChanges();
	});

	$router->post('/admin/emails/@id/valider', function($id) use ($app) {
		if (requireRole(1) === false) {
			return;
		}
		(new AdminClientController($app))->reviewEmailChange((int) $id, true);
	});

	$router->post('/admin/emails/@id/refuser', function($id) use ($app) {
		if (requireRole(1) === false) {
			return;
		}
		(new AdminClientController($app))->reviewEmailChange((int) $id, false);
	});

	$router->get('/admin/paniers', function() use ($app) {
		if (requireRole(1) === false) {
			return;
		}
		(new CommandeController($app))->index();
	});

	$router->get('/admin/paniers/@id', function($id) use ($app) {
		if (requireRole(1) === false) {
			return;
		}
		(new CommandeController($app))->show((int) $id);
	});

	$router->post('/admin/paniers/@id/statut', function($id) use ($app) {
		if (requireRole(1) === false) {
			return;
		}
		(new CommandeController($app))->updateStatus((int) $id);
	});

	$router->post('/admin/paniers/@id/corbeille', function($id) use ($app) {
		if (requireRole(1) === false) {
			return;
		}
		(new CommandeController($app))->moveToTrashByAdmin((int) $id);
	});

	$router->post('/admin/corbeille/commandes/@id/restaurer', function($id) use ($app) {
		if (requireRole(1) === false) {
			return;
		}
		(new CommandeController($app))->restoreForAdmin((int) $id);
	});

	$router->post('/admin/corbeille/commandes/@id/supprimer-definitivement', function($id) use ($app) {
		if (requireRole(1) === false) {
			return;
		}
		(new CommandeController($app))->deletePermanentlyForAdmin((int) $id);
	});

	$router->get('/admin/corbeille', function() use ($app) {
		if (requireRole(1) === false) {
			return;
		}
		(new CorbeilleController($app))->index();
	});

	$router->post('/produits/@id/supprimer', function($id) use ($app) {
		if (requireRole(1) === false) {
			return;
		}
		(new CorbeilleController($app))->supprimer((int) $id);
	});

	$router->post('/admin/corbeille/@id/restaurer', function($id) use ($app) {
		if (requireRole(1) === false) {
			return;
		}
		(new CorbeilleController($app))->restaurer((int) $id);
	});

	$router->post('/admin/corbeille/@id/supprimer-definitivement', function($id) use ($app) {
		if (requireRole(1) === false) {
			return;
		}
		(new CorbeilleController($app))->supprimerDefinitivement((int) $id);
	});

	$router->post('/client/panier/ajouter', function() use ($app) {
		if (requireRole(2) === false) {
			return;
		}
		(new ClientController($app))->ajouter();
	});

	$router->post('/client/panier/incrementer', function() use ($app) {
		if (requireRole(2) === false) {
			return;
		}
		(new ClientController($app))->incrementer();
	});

	$router->post('/client/panier/decrementer', function() use ($app) {
		if (requireRole(2) === false) {
			return;
		}
		(new ClientController($app))->decrementer();
	});

	$router->post('/client/panier/supprimer', function() use ($app) {
		if (requireRole(2) === false) {
			return;
		}
		(new ClientController($app))->supprimer();
	});

	$router->post('/client/panier/valider', function() use ($app) {
		if (requireRole(2) === false) {
			return;
		}
		(new ClientController($app))->valider();
	});


	$router->get('/produits/creer', function() use ($app) {
		if (requireLogin() === false || requireRole(1) === false) {
			return;
		}
		(new ProduitController($app))->createForm();
	});

	$router->post('/produits/creer', function() use ($app) {
		if (requireLogin() === false || requireRole(1) === false) {
			return;
		}
		(new ProduitController($app))->create();
	});


	$router->get('/produits/@id/modifier', function($id) use ($app) {
		if (requireLogin() === false || requireRole([1, 3]) === false) {
			return;
		}
		(new ProduitController($app))->edit((int) $id);
	});

	$router->post('/produits/@id/modifier', function($id) use ($app) {
		if (requireLogin() === false || requireRole([1, 3]) === false) {
			return;
		}
		(new ProduitController($app))->update((int) $id);
	});

	$router->get('/produits/@id', function($id) use ($app) {
		// if (requireLogin() === false) {
		// 	return;
		// }
		(new ProduitController($app))->show((int) $id);
	});

	$router->get('/recherche', function() use ($app) {
		if (requireLogin() === false) {
			return;
		}
		(new ProduitController($app))->recherche();
	});

	$router->get('/dashboard', function() use ($app) {
		if (requireLogin() === false || requireRole(1) === false) {
			return;
		}
		(new DashboardController($app))->index();

	});

	$router->get('/dashboard/commandes', function() use ($app) {
		if (requireLogin() === false || requireRole(1) === false) {
			return;
		}
		(new DashboardController($app))->ordersToday();
	});

	$router->get('/statistiques', function() use ($app) {
		if (requireLogin() === false || requireRole([1, 3]) === false) {
			return;
		}
		(new DashboardController($app))->stats();
	});

	$router->get('/profile', function() use ($app) {
		if (requireLogin() === false) {
			return;
		}
		(new ProfileController($app))->show();
	});

	$router->post('/profile', function() use ($app) {
		if (requireLogin() === false) {
			return;
		}
		(new ProfileController($app))->update();
	});

	$router->post('/profile/preferences', function() use ($app) {
		if (requireLogin() === false) {
			return;
		}
		(new ProfileController($app))->updatePreferences();
	});

	$router->post('/profile/email-renvoi', function() use ($app) {
		if (requireLogin() === false) {
			return;
		}
		(new ProfileController($app))->resendEmailVerification();
	});

	$router->post('/profile/password', function() use ($app) {
		if (requireLogin() === false) {
			return;
		}
		(new ProfileController($app))->changePassword();
	});


	
}, [ SecurityHeadersMiddleware::class, PostIdempotencyMiddleware::class ]);
