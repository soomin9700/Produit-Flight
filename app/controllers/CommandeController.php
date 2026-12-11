<?php

namespace app\controllers;

use app\models\Categories;
use app\models\Etat;
use app\models\Produit;
use flight\Engine;
use app\models\Panier;
use app\models\PanierProduit;
use app\models\Journal;
use Flight;
use Throwable;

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
        $showTrash = $role === 2 && ($request->query['corbeille'] ?? '') === '1';
        $showOverdue = $role === 1 && ($request->query['retard'] ?? '') === '1';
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
        $deletedFilter = $role === 2 ? $showTrash : ($showOverdue ? false : null);
        $total = $error === null
            ? $panierModel->countRecherche($dateDebut, $dateFin, $idUtilisateur, $deletedFilter, $showOverdue)
            : 0;
        $pages = max(1, (int) ceil($total / self::PAGE_SIZE));
        $page = max(1, filter_var($request->query['page'] ?? 1, FILTER_VALIDATE_INT) ?: 1);
        $page = min($page, $pages);
        $paniers = $error === null
            ? $panierModel->recherche(
                $dateDebut,
                $dateFin,
                $idUtilisateur,
                self::PAGE_SIZE,
                ($page - 1) * self::PAGE_SIZE,
                $deletedFilter,
                $showOverdue
            )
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
            'showTrash' => $showTrash,
            'showOverdue' => $showOverdue,
            'flash' => $this->consumeFlash(),
        ]);
    }

    public function moveToTrash(int $id): void
    {
        if ((int) ($_SESSION['user']['idRole'] ?? 0) !== 2) {
            Flight::halt(403, 'Accès interdit.');
        }

        $userId = filter_var($_SESSION['user']['id'] ?? null, FILTER_VALIDATE_INT);
        if ($userId === false || $userId <= 0) {
            Flight::halt(403, 'Session client invalide.');
        }

        $db = Flight::db();
        $db->beginTransaction();
        try {
            $updated = (new Panier($db))->softDeleteForUser($id, $userId);
            if ($updated === 1) {
                (new \app\models\Journal($db))->enregistrer(
                    'mise_en_corbeille',
                    'Panier',
                    $id,
                    'Commande #' . $id,
                    $userId
                );
            }
            $db->commit();
        } catch (Throwable $exception) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            throw $exception;
        }

        if ($updated !== 1) {
            Flight::halt(404, 'Commande introuvable.');
        }

        $this->flash('success', 'La commande a été déplacée dans votre corbeille.');
        Flight::redirect('/client/commandes?corbeille=1');
    }

    public function moveToTrashByAdmin(int $id): void
    {
        if ((int) ($_SESSION['user']['idRole'] ?? 0) !== 1) {
            Flight::halt(403, 'Accès interdit.');
        }

        $db = Flight::db();
        $db->beginTransaction();
        try {
            $updated = (new Panier($db))->softDelete($id);
            if ($updated === 1) {
                (new Journal($db))->enregistrer(
                    'mise_en_corbeille',
                    'Panier',
                    $id,
                    'Commande #' . $id,
                    (int) $_SESSION['user']['id']
                );
            }
            $db->commit();
        } catch (Throwable $exception) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            throw $exception;
        }

        if ($updated !== 1) {
            Flight::halt(404, 'Commande introuvable.');
        }

        $_SESSION['corbeille_flash'] = [
            'type' => 'success',
            'message' => 'La commande a été déplacée dans la corbeille.',
        ];
        Flight::redirect('/admin/corbeille');
    }

    public function restoreForClient(int $id): void
    {
        if ((int) ($_SESSION['user']['idRole'] ?? 0) !== 2) {
            Flight::halt(403, 'Accès interdit.');
        }

        $userId = filter_var($_SESSION['user']['id'] ?? null, FILTER_VALIDATE_INT);
        if ($userId === false || $userId <= 0) {
            Flight::halt(403, 'Session client invalide.');
        }

        $db = Flight::db();
        $db->beginTransaction();
        try {
            $updated = (new Panier($db))->restoreForUser($id, $userId);
            if ($updated === 1) {
                (new Journal($db))->enregistrer(
                    'restauration',
                    'Panier',
                    $id,
                    'Commande #' . $id,
                    $userId
                );
            }
            $db->commit();
        } catch (Throwable $exception) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            throw $exception;
        }

        if ($updated !== 1) {
            Flight::halt(404, 'Commande introuvable dans votre corbeille.');
        }

        $this->flash('success', 'La commande a été restaurée.');
        Flight::redirect('/client/commandes');
    }

    public function restoreForAdmin(int $id): void
    {
        if ((int) ($_SESSION['user']['idRole'] ?? 0) !== 1) {
            Flight::halt(403, 'Accès interdit.');
        }

        $db = Flight::db();
        $paniers = new Panier($db);
        $commande = $paniers->getDeletedByIdCpl($id);
        if (empty($commande)) {
            Flight::halt(404, 'Commande introuvable dans la corbeille.');
        }

        $db->beginTransaction();
        try {
            $updated = $paniers->restore($id);
            if ($updated === 1) {
                (new Journal($db))->enregistrer(
                    'restauration',
                    'Panier',
                    $id,
                    'Commande #' . $id,
                    (int) $_SESSION['user']['id']
                );
            }
            $db->commit();
        } catch (Throwable $exception) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            throw $exception;
        }

        if ($updated !== 1) {
            Flight::halt(404, 'Commande introuvable dans la corbeille.');
        }

        $_SESSION['corbeille_flash'] = [
            'type' => 'success',
            'message' => 'La commande a été restaurée.',
        ];
        Flight::redirect('/admin/corbeille');
    }

    public function deletePermanentlyForAdmin(int $id): void
    {
        if ((int) ($_SESSION['user']['idRole'] ?? 0) !== 1) {
            Flight::halt(403, 'Accès interdit.');
        }

        $db = Flight::db();
        $paniers = new Panier($db);
        $commande = $paniers->getDeletedByIdCpl($id);
        if (empty($commande)) {
            Flight::halt(404, 'Commande introuvable dans la corbeille.');
        }

        $db->beginTransaction();
        try {
            (new Journal($db))->enregistrer(
                'suppression_definitive',
                'Panier',
                $id,
                'Commande #' . $id,
                (int) $_SESSION['user']['id']
            );
            $deleted = $paniers->deletePermanently($id);
            if ($deleted === 1) {
                $db->commit();
            } else {
                $db->rollBack();
            }
        } catch (Throwable $exception) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            throw $exception;
        }

        if ($deleted !== 1) {
            Flight::halt(404, 'Commande introuvable dans la corbeille.');
        }

        $_SESSION['corbeille_flash'] = [
            'type' => 'success',
            'message' => 'La commande et ses lignes de détail ont été supprimées définitivement.',
        ];
        Flight::redirect('/admin/corbeille');
    }

    public function show(int $id): void
    {
        $panierModel = new Panier(Flight::db());
        $panier = $panierModel->getByIdCpl($id);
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
            'historiqueStatuts' => $panierModel->getStatusHistory($id),
            'statutsAutorises' => $panierModel->getAllowedNextStatuses($id),
        ]);
    }

    public function updateStatus(int $id): void
    {
        $targetStatusId = filter_var($this->app->request()->data['idStatut'] ?? null, FILTER_VALIDATE_INT);
        $userId = (int) ($_SESSION['user']['id'] ?? 0);

        if ($targetStatusId === false || $targetStatusId <= 0 ||
            !(new Panier(Flight::db()))->changeStatus($id, (int) $targetStatusId, $userId)) {
            $_SESSION['commande_flash'] = [
                'type' => 'error',
                'message' => 'Transition de statut invalide ou commande introuvable.',
            ];
        } else {
            $_SESSION['commande_flash'] = [
                'type' => 'success',
                'message' => 'Le statut de la commande a été mis à jour.',
            ];
        }
        Flight::redirect('/admin/paniers/' . $id);
    }

    private function isValidDate(string $date): bool
    {
        $parsed = \DateTimeImmutable::createFromFormat('!Y-m-d', $date);
        return $parsed !== false && $parsed->format('Y-m-d') === $date;
    }

    private function flash(string $type, string $message): void
    {
        $_SESSION['commande_flash'] = [
            'type' => $type,
            'message' => $message,
        ];
    }

    private function consumeFlash(): ?array
    {
        if (empty($_SESSION['commande_flash'])) {
            return null;
        }

        $flash = $_SESSION['commande_flash'];
        unset($_SESSION['commande_flash']);

        return $flash;
    }
}
