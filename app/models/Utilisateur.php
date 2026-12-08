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

    public function getProfile(int $id): array
    {
        $query = 'SELECT Utilisateur.id, Utilisateur.nom, Utilisateur.email, Role.libelle AS role
            FROM Utilisateur
            LEFT JOIN Role ON Role.id = Utilisateur.idRole
            WHERE Utilisateur.id = :id';
        $stmt = $this->db->prepare($query);
        $stmt->execute(['id' => $id]);

        return $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
    }

    public function emailExistsForOtherUser(string $email, int $userId): bool
    {
        $query = 'SELECT 1 FROM Utilisateur WHERE email = :email AND id != :id LIMIT 1';
        $stmt = $this->db->prepare($query);
        $stmt->execute(['email' => $email, 'id' => $userId]);

        return $stmt->fetchColumn() !== false;
    }

    public function updateProfile(int $id, string $name, string $email): void
    {
        $query = 'UPDATE Utilisateur SET nom = :nom, email = :email WHERE id = :id';
        $stmt = $this->db->prepare($query);
        $stmt->execute(['nom' => $name, 'email' => $email, 'id' => $id]);
    }

    public function changePassword(int $id, string $currentPassword, string $newPassword): bool
    {
        $query = 'SELECT motDePasse FROM Utilisateur WHERE id = :id';
        $stmt = $this->db->prepare($query);
        $stmt->execute(['id' => $id]);
        $passwordHash = $stmt->fetchColumn();

        if (!is_string($passwordHash) || !password_verify($currentPassword, $passwordHash)) {
            return false;
        }

        $query = 'UPDATE Utilisateur SET motDePasse = :password WHERE id = :id';
        $stmt = $this->db->prepare($query);
        $stmt->execute([
            'password' => password_hash($newPassword, PASSWORD_DEFAULT),
            'id' => $id,
        ]);

        return true;
    }

    public function getClients(): array
    {
        $query = 'SELECT u.id, u.nom, u.email, COUNT(p.id) AS nombre_paniers
            FROM Utilisateur u
            LEFT JOIN Panier p ON p.idUtilisateur = u.id
            WHERE u.idRole = 2
            GROUP BY u.id, u.nom, u.email
            ORDER BY u.nom ASC';
        $stmt = $this->db->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getClientById(int $id): array
    {
        $query = 'SELECT u.id, u.nom, u.email
            FROM Utilisateur u
            WHERE u.id = :id AND u.idRole = 2
            LIMIT 1';
        $stmt = $this->db->prepare($query);
        $stmt->execute(['id' => $id]);

        return $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
    }

}