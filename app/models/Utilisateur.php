<?php

namespace app\models;
// session_start();

use Flight;
use flight\database\PdoWrapper;
use PDO;
use app\controllers\Authentification;
use app\models\Categories;

class Utilisateur extends BaseModel
{
    protected $table = 'Utilisateur';
    protected $pk = 'id';
    protected $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function authenticate($email, $mdp) {
        $query = "SELECT * FROM Utilisateur WHERE email = :email ";
        $stmt = $this->db->prepare($query);
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($mdp, $user['motDePasse'])) {
            return ['success' => true, 'user' => $user];
        } else {
            return ['success' => false];
        }
    }



    public function getUtilisateur($email, $mdp) {
        $result = $this->authenticate($email, $mdp);
        return $result['success'] ? $result['user'] : false;
    }

    public function check($email, $mdp) {
        $result = $this->authenticate($email, $mdp);
        
        if ($result['success']) {
            $categories = new Categories(Flight::db());
            $categorie = $categories->getAll();
            Authentification::urlPage('home', $categorie);
        } else {
            Flight::render('login');
        }
    }

    public function getInfo($id): array {
        $utilisateur = $this->getById($id);

        if (empty($utilisateur)) {
            return [];
        }

        $role = (new Role(Flight::db()))->getById($utilisateur['idRole']);

        return [
            'nom' => $utilisateur['nom'],
            'email' => $utilisateur['email'],
            'role' => $role
        ];
    }

}