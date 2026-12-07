<?php

namespace app\controllers;

use flight\Engine;
use app\models\Utilisateur;
use app\models\Categories;
use app\models\Produit;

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
            unset($user['motDePasse']);
            session_regenerate_id(true);
            $_SESSION['user'] = $user;

            $categoriesModel = new Categories(Flight::db());
            $categories = $categoriesModel->getAll();
            $prod = (new Produit(Flight::db()))->getAllCpl();

            $this->app->render('admin/home', [
                'user' => $user,
                'categories' => $categories,
                'produits' => $prod,
                'etats' => (new \app\models\Etat(Flight::db()))->getAll(),
            ]);
        } else {
            $this->app->render('Auth/login', [
                'title' => 'Authentification',
                'email' => $email,
                'error' => 'Email ou mot de passe incorrect.',
            ]);
        }
    }

	
}