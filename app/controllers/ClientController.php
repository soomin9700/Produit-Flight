<?php

namespace app\controllers;

use app\models\Categories;
use app\models\Etat;
use app\models\Panier;
use app\models\PanierProduit;
use app\models\Produit;
use Flight;
use flight\Engine;
use Throwable;

class ClientController
{
    private const CART_KEY = 'panier_temp';
    private const FLASH_KEY = 'panier_flash';
    private const PAGE_SIZE = 10;

    protected Engine $app;

    public function __construct(Engine $app)
    {
        $this->app = $app;
    }


    /**
     * liste filtrée et paginée des produits pour les clients.
     * Utilise exactement la même méthode de recherche que l'admin.
     */
    public function recherche(): void
    {
        $request = $this->app->request();

        $searchTerm = trim($request->query['search'] ?? '');
        $idCategorie = $request->query['idCategorie'] ?? null;
        $idEtat = $request->query['idEtat'] ?? null;
        $prixMin = $request->query['prixMin'] ?? null;
        $prixMax = $request->query['prixMax'] ?? null;

        $produits = (new Produit(Flight::db()))->rechercheProduit(
            $searchTerm,
            $idCategorie,
            $idEtat,
            $prixMin,
            $prixMax
        );

        $total = count($produits);
        $pages = max(1, (int) ceil($total / self::PAGE_SIZE));
        $page = max(1, (int) ($request->query['page'] ?? 1));
        if ($page > $pages) {
            $page = $pages;
        }

        $produits = array_slice($produits, ($page - 1) * self::PAGE_SIZE, self::PAGE_SIZE);

        $this->app->render('client/home', [
            'produits' => $produits,
            'categories' => (new Categories(Flight::db()))->getAll(),
            'etats' => (new Etat(Flight::db()))->getAll(),
            'page' => $page,
            'pages' => $pages,
            'total' => $total,
            'quantites' => $this->getQuantites(),
            'flash' => $this->consumeFlash(),
        ]);
    }

    /**
     * affiche le panier temporaire
     */
    public function panier(): void
    {
        $items = [];
        $total = 0.0;

        foreach ($this->getPanier() as $item) {
            $qte = (int) ($item['qte'] ?? 0);
            if ($qte <= 0) {
                continue;
            }

            $pu = (float) ($item['PU'] ?? 0);
            $montant = $qte * $pu;
            $total += $montant;

            $items[] = [
                'idProduit' => (int) ($item['idProduit'] ?? 0),
                'libelle' => $item['libelle'] ?? '',
                'PU' => $pu,
                'qte' => $qte,
                'montant' => $montant,
            ];
        }

        $this->app->render('client/panier', [
            'items' => $items,
            'total' => $total,
            'flash' => $this->consumeFlash(),
        ]);
    }

    /**
     * ajoute un produit au panier temporaire.
     * Si le produit est déjà présent, seule la quantité augmente.
     */
    public function ajouter(): void
    {
        $request = $this->app->request();
        $return = $this->safeReturn($request->data['return'] ?? null);
        $idProduit = filter_var($request->data['idProduit'] ?? null, FILTER_VALIDATE_INT);

        if ($idProduit === false || $idProduit <= 0) {
            $this->flash('error', 'Produit invalide.');
            Flight::redirect($return);
            return;
        }

        $produit = (new Produit(Flight::db()))->getByIdCpl($idProduit);
        if (!is_array($produit) || empty($produit)) {
            $this->flash('error', 'Produit introuvable.');
            Flight::redirect($return);
            return;
        }

        $panier = $this->getPanier();

        if (isset($panier[$idProduit])) {
            $panier[$idProduit]['qte'] = (int) $panier[$idProduit]['qte'] + 1;
        } else {
            $panier[$idProduit] = [
                'idProduit' => $idProduit,
                'libelle' => $produit['libelle'],
                'PU' => (float) $produit['PU'],
                'qte' => 1,
            ];
        }

        $_SESSION[self::CART_KEY] = $panier;

        $this->flash('success', 'Produit ajouté au panier.');
        Flight::redirect($return);
    }

    /**
     * augmente la quantité d'un produit du panier
     */
    public function incrementer(): void
    {
        $request = $this->app->request();
        $idProduit = filter_var($request->data['idProduit'] ?? null, FILTER_VALIDATE_INT);

        if ($idProduit !== false && $idProduit > 0) {
            $panier = $this->getPanier();
            if (isset($panier[$idProduit])) {
                $panier[$idProduit]['qte'] = (int) $panier[$idProduit]['qte'] + 1;
                $_SESSION[self::CART_KEY] = $panier;
            }
        }

        Flight::redirect('/client/panier');
    }

    /**
     * diminue la quantité d'un produit du panier.
     * La quantité ne peut jamais être négative : à zéro, le produit est retiré.
     */
    public function decrementer(): void
    {
        $request = $this->app->request();
        $idProduit = filter_var($request->data['idProduit'] ?? null, FILTER_VALIDATE_INT);

        if ($idProduit !== false && $idProduit > 0) {
            $panier = $this->getPanier();
            if (isset($panier[$idProduit])) {
                $panier[$idProduit]['qte'] = (int) $panier[$idProduit]['qte'] - 1;

                if ($panier[$idProduit]['qte'] <= 0) {
                    unset($panier[$idProduit]);
                }

                $_SESSION[self::CART_KEY] = $panier;
            }
        }

        Flight::redirect('/client/panier');
    }

    /**
     * retire complètement un produit du panier
     */
    public function supprimer(): void
    {
        $request = $this->app->request();
        $idProduit = filter_var($request->data['idProduit'] ?? null, FILTER_VALIDATE_INT);

        if ($idProduit !== false && $idProduit > 0) {
            $panier = $this->getPanier();
            if (isset($panier[$idProduit])) {
                unset($panier[$idProduit]);
                $_SESSION[self::CART_KEY] = $panier;
                (new \app\models\AuditLog(Flight::db()))->enregistrer(
                    'SUPPRESSION_LOGIQUE',
                    isset($_SESSION['user']['id']) ? (int) $_SESSION['user']['id'] : null,
                    'PanierTemporaire',
                    (int) $idProduit
                );
            }
        }

        Flight::redirect('/client/panier');
    }

    /**
     * valide le panier temporaire et l'enregistre en base
     */
    public function valider(): void
    {
        $panier = $this->getPanier();
        $items = [];
        $produits = new Produit(Flight::db());

        foreach ($panier as $item) {
            $qte = (int) ($item['qte'] ?? 0);
            $pu = (float) ($item['PU'] ?? 0);
            $idProduit = filter_var($item['idProduit'] ?? null, FILTER_VALIDATE_INT);

            if ($qte <= 0) {
                continue;
            }

            if ($idProduit === false || $idProduit <= 0 || empty($produits->getByIdCpl($idProduit))) {
                $this->flash('error', 'Un produit de votre panier n’est plus disponible.');
                Flight::redirect('/client/panier');
                return;
            }

            if ($pu < 0) {
                $this->flash('error', 'Le prix d’un produit ne peut pas être négatif.');
                Flight::redirect('/client/panier');
                return;
            }

            $items[] = [
                'idProduit' => $idProduit,
                'qte' => $qte,
                'PU' => $pu,
            ];
        }

        if (empty($items)) {
            $this->flash('error', 'Votre panier est vide.');
            Flight::redirect('/client/panier');
            return;
        }

        $db = Flight::db();

        try {
            $db->beginTransaction();

            $idPanier = (int) (new Panier($db))->create([
                'idUtilisateur' => (int) ($_SESSION['user']['id'] ?? 0),
            ]);

            (new Panier($db))->initializeStatus(
                $idPanier,
                (int) ($_SESSION['user']['id'] ?? 0)
            );

            $panierProduitModel = new PanierProduit($db);

            foreach ($items as $item) {
                if ($item['idProduit'] <= 0 || $item['qte'] <= 0) {
                    throw new \RuntimeException('Ligne de panier invalide.');
                }

                $panierProduitModel->create([
                    'idPanier' => $idPanier,
                    'idProduit' => $item['idProduit'],
                    'qte' => $item['qte'],
                    'PU' => $item['PU'],
                ]);
            }

            $db->commit();
            unset($_SESSION[self::CART_KEY]);

            $this->flash('success', 'Votre panier a été validé et enregistré.');
        } catch (Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }

            $this->flash('error', 'Impossible de valider le panier. Veuillez réessayer.');
        }

        Flight::redirect('/client/panier');
    }

    private function getPanier(): array
    {
        if (!isset($_SESSION[self::CART_KEY]) || !is_array($_SESSION[self::CART_KEY])) {
            return [];
        }

        return $_SESSION[self::CART_KEY];
    }

    private function getQuantites(): array
    {
        $quantites = [];

        foreach ($this->getPanier() as $idProduit => $item) {
            $qte = (int) ($item['qte'] ?? 0);
            if ($qte > 0) {
                $quantites[(int) $idProduit] = $qte;
            }
        }

        return $quantites;
    }

    private function flash(string $type, string $message): void
    {
        $_SESSION[self::FLASH_KEY] = [
            'type' => $type,
            'message' => $message,
        ];
    }

    private function consumeFlash(): ?array
    {
        if (empty($_SESSION[self::FLASH_KEY])) {
            return null;
        }

        $flash = $_SESSION[self::FLASH_KEY];
        unset($_SESSION[self::FLASH_KEY]);

        return $flash;
    }

    private function safeReturn($return): string
    {
        if (!is_string($return) || strpos($return, '/client/produits') !== 0) {
            return '/client/produits';
        }

        return $return;
    }

}
