<?php

namespace app\controllers;

use app\models\Journal;
use app\models\Panier;
use app\models\Produit;
use flight\Engine;
use Flight;
use Throwable;

class CorbeilleController
{
    private const FLASH_KEY = 'corbeille_flash';

    protected Engine $app;

    public function __construct(Engine $app)
    {
        $this->app = $app;
    }

    public function index(): void
    {
        $flash = $_SESSION[self::FLASH_KEY] ?? null;
        unset($_SESSION[self::FLASH_KEY]);

        $this->app->render('admin/corbeille', [
            'produits' => (new Produit(Flight::db()))->getTrash(),
            'commandes' => (new Panier(Flight::db()))->getTrash(),
            'flash' => $flash,
            'cspNonce' => $this->app->get('csp_nonce'),
        ]);
    }

    public function supprimer(int $id): void
    {
        $produit = (new Produit(Flight::db()))->getByIdCpl($id);
        if (empty($produit)) {
            Flight::halt(404, 'Produit introuvable.');
        }

        if ((new Produit(Flight::db()))->softDelete($id) !== 1) {
            Flight::halt(404, 'Produit introuvable.');
        }

        $this->flash('success', 'Le produit a été déplacé dans la corbeille.');
        Flight::redirect('/admin/corbeille');
    }

    public function restaurer(int $id): void
    {
        $db = Flight::db();
        $produits = new Produit($db);
        $produit = $produits->getDeletedByIdCpl($id);
        if (empty($produit)) {
            Flight::halt(404, 'Produit introuvable dans la corbeille.');
        }

        $db->beginTransaction();
        try {
            if ($produits->restore($id) !== 1) {
                Flight::halt(404, 'Produit introuvable dans la corbeille.');
            }

            (new Journal($db))->enregistrer(
                'restauration',
                'Produit',
                $id,
                $produit['libelle'],
                (int) $_SESSION['user']['id']
            );
            $db->commit();
        } catch (Throwable $exception) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            throw $exception;
        }

        $this->flash('success', 'Le produit a été restauré. Ses lignes de commandes et son historique de prix sont conservés.');
        Flight::redirect('/admin/corbeille');
    }

    public function supprimerDefinitivement(int $id): void
    {
        $db = Flight::db();
        $produits = new Produit($db);
        $produit = $produits->getDeletedByIdCpl($id);
        if (empty($produit)) {
            Flight::halt(404, 'Produit introuvable dans la corbeille.');
        }

        $db->beginTransaction();
        try {
            (new Journal($db))->enregistrer(
                'suppression_definitive',
                'Produit',
                $id,
                $produit['libelle'],
                (int) $_SESSION['user']['id']
            );
            if ($produits->deletePermanently($id) !== 1) {
                Flight::halt(404, 'Produit introuvable dans la corbeille.');
            }
            $db->commit();
        } catch (Throwable $exception) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            throw $exception;
        }

        $this->flash('success', 'Le produit et ses données liées ont été supprimés définitivement.');
        Flight::redirect('/admin/corbeille');
    }

    private function flash(string $type, string $message): void
    {
        $_SESSION[self::FLASH_KEY] = [
            'type' => $type,
            'message' => $message,
        ];
    }
}
