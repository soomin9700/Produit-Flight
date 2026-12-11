<?php

namespace app\controllers;

use app\models\Categories;
use app\models\Etat;
use app\models\Produit;
use flight\Engine;
use app\models\Panier;
use app\models\PanierProduit;
use Flight;

class CommandeController
{
    private const PAGE_SIZE = 10;

    protected Engine $app;

    public function __construct(Engine $app)
    {
        $this->app = $app;
    }

    public function index(): void
    {
        $role = (int) ($_SESSION['user']['idRole'] ?? 0);
        if ($role !== 1 && $role !== 2) {
            Flight::halt(403, 'Accès interdit.');
        }

        $request = $this->app->request();
        $date1 = trim($request->query['date1'] ?? '');
        $date2 = trim($request->query['date2'] ?? '');
        if ($role === 2) {
            $idUtilisateur = filter_var($_SESSION['user']['id'] ?? null, FILTER_VALIDATE_INT);
            if ($idUtilisateur === false || $idUtilisateur <= 0) {
                Flight::halt(403, 'Session client invalide.');
            }
        } else {
            $idUtilisateur = filter_var($request->query['idUtilisateur'] ?? null, FILTER_VALIDATE_INT);
            $idUtilisateur = ($idUtilisateur !== false && $idUtilisateur > 0) ? $idUtilisateur : null;
        }
        $error = null;

        if (
            ($date1 !== '' && !$this->isValidDate($date1)) ||
            ($date2 !== '' && !$this->isValidDate($date2))
        ) {
            $error = 'Veuillez saisir des dates valides.';
        } elseif ($date1 !== '' && $date2 !== '' && $date1 > $date2) {
            $error = 'La date de début doit précéder ou être égale à la date de fin.';
        }

        $panierModel = new Panier(Flight::db());
        $dateDebut = $date1 !== '' ? $date1 : null;
        $dateFin = $date2 !== '' ? $date2 : null;
        $total = $error === null
            ? $panierModel->countRecherche($dateDebut, $dateFin, $idUtilisateur)
            : 0;
        $pages = max(1, (int) ceil($total / self::PAGE_SIZE));
        $page = max(1, filter_var($request->query['page'] ?? 1, FILTER_VALIDATE_INT) ?: 1);
        $page = min($page, $pages);
        $paniers = $error === null
            ? $panierModel->recherche($dateDebut, $dateFin, $idUtilisateur, self::PAGE_SIZE, ($page - 1) * self::PAGE_SIZE)
            : [];

        $selectedClient = null;
        if ($idUtilisateur !== null) {
            $selectedClient = (new \app\models\Utilisateur(Flight::db()))->getClientById($idUtilisateur);
        }

        $this->app->render($role === 2 ? 'client/commandes' : 'admin/paniers', [
            'paniers' => $paniers,
            'date1' => $date1,
            'date2' => $date2,
            'error' => $error,
            'page' => $page,
            'pages' => $pages,
            'total' => $total,
            'idUtilisateur' => $idUtilisateur,
            'selectedClient' => $selectedClient,
        ]);
    }

    public function show(int $id): void
    {
        $role = (int) ($_SESSION['user']['idRole'] ?? 0);
        if ($role !== 1 && $role !== 2) {
            Flight::halt(403, 'Accès interdit.');
        }

        $panierModel = new Panier(Flight::db());
        if ($role === 2) {
            $userId = filter_var($_SESSION['user']['id'] ?? null, FILTER_VALIDATE_INT);
            if ($userId === false || $userId <= 0) {
                Flight::halt(403, 'Session client invalide.');
            }
            $panier = $panierModel->getByIdForUser($id, $userId);
        } else {
            $panier = $panierModel->getByIdCpl($id);
        }

        if (empty($panier)) {
            Flight::halt(404, 'Commande introuvable.');
        }

        $produits = (new PanierProduit(Flight::db()))->getByPanierId($id);
        $this->app->render($role === 2 ? 'client/commande-detail' : 'admin/panier-detail', [
            'panier' => $panier,
            'produits' => $produits,
        ]);
    }

    private function isValidDate(string $date): bool
    {
        $parsed = \DateTimeImmutable::createFromFormat('!Y-m-d', $date);
        return $parsed !== false && $parsed->format('Y-m-d') === $date;
    }
}
