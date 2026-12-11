<?php

namespace app\controllers;

use flight\Engine;
use app\models\Utilisateur;
use app\models\AuditLog;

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
    public function login(): void{
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $request = $this->app->request();

        $email = trim($request->data['email'] ?? '');
        $password = $request->data['password'] ?? '';

        if ($email === '' || $password === '') {
            (new AuditLog(Flight::db()))->enregistrer('ECHEC_CONNEXION');
            $this->app->render('Auth/login', [
                'title' => 'Authentification',
                'email' => $email,
                'error' => 'Veuillez saisir votre email et votre mot de passe.',
            ]);
            return;
        }

        $users = new Utilisateur(Flight::db());
        $result = $users->authenticate($email, $password);

        if ($result['success']) {
            $user = $result['user'];
            if (empty($user['email_verified_at'])) {
                (new AuditLog(Flight::db()))->enregistrer(
                    'ECHEC_CONNEXION',
                    (int) $user['id'],
                    'Utilisateur',
                    (int) $user['id'],
                    'Adresse e-mail non confirmée'
                );
                $this->app->render('Auth/login', [
                    'title' => 'Authentification',
                    'email' => $email,
                    'error' => 'Votre adresse e-mail doit être confirmée avant de vous connecter.',
                ]);
                return;
            }
            unset($user['motDePasse']);
            session_regenerate_id(true);
            unset($_SESSION['panier_temp'], $_SESSION['panier_flash']);
            $_SESSION['user'] = $user;

            if ((int) $user['idRole'] === 2) {
                Flight::redirect('/client/produits');
                return;
            }

            Flight::redirect('/produits');
        } else {
            (new AuditLog(Flight::db()))->enregistrer('ECHEC_CONNEXION');
            $this->app->render('Auth/login', [
                'title' => 'Authentification',
                'email' => $email,
                'error' => 'Email ou mot de passe incorrect.',
            ]);
        }
    }

    public function logout(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();

        Flight::redirect('/login');
    }

	
}
