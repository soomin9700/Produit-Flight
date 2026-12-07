<?php

namespace app\controllers;

use app\models\Categories;
use app\models\Etat;
use app\models\Produit;
use flight\Engine;
use Flight;

class ProduitController
{
    protected Engine $app;

    public function __construct(Engine $app)
    {
        $this->app = $app;
    }

    public function index(): void
    {
        $products = (new Produit(Flight::db()))->getAllCpl();
        $this->app->render('admin/home', [
            'produits' => $products,
            'categories' => (new Categories(Flight::db()))->getAll(),
            'etats' => (new Etat(Flight::db()))->getAll(),
        ]);
    }

    public function show(int $id): void
    {
        $product = $this->findProduct($id);
        if ($product === null) {
            Flight::halt(404, 'Produit introuvable.');
        }

        $this->app->render('admin/produit-detail', ['produit' => $product]);
    }

    public function edit(int $id): void
    {
        $this->renderEditForm($id);
    }

    public function update(int $id): void
    {
        $product = $this->findProduct($id);
        if ($product === null) {
            Flight::halt(404, 'Produit introuvable.');
        }

        $request = $this->app->request();
        $values = [
            'libelle' => trim($request->data['libelle'] ?? ''),
            'PU' => trim($request->data['PU'] ?? ''),
            'idCategorie' => $request->data['idCategorie'] ?? '',
            'idEtat' => $request->data['idEtat'] ?? '',
        ];

        $categoryId = filter_var($values['idCategorie'], FILTER_VALIDATE_INT);
        $stateId = $values['idEtat'] === '' ? null : filter_var($values['idEtat'], FILTER_VALIDATE_INT);
        $price = filter_var($values['PU'], FILTER_VALIDATE_FLOAT);
        $categories = (new Categories(Flight::db()))->getAll();
        $states = (new Etat(Flight::db()))->getAll();
        $validCategoryIds = array_column($categories, 'id');
        $validStateIds = array_column($states, 'id');

        if (
            $values['libelle'] === '' ||
            $price === false || $price < 0 ||
            $categoryId === false || !in_array($categoryId, $validCategoryIds) ||
            ($stateId !== null && ($stateId === false || !in_array($stateId, $validStateIds)))
        ) {
            $this->renderEditForm($id, $values, 'Vérifiez le nom, le prix, la catégorie et l’état du produit.');
            return;
        }

        (new Produit(Flight::db()))->update($id, [
            'libelle' => $values['libelle'],
            'PU' => $price,
            'idCategorie' => $categoryId,
            'idEtat' => $stateId,
        ]);

        Flight::redirect('/produits/' . $id);
    }

    public function createForm ():void {
        $this->app->render('admin/produit-edit', [
            'produit' =>  null,
            'categories' => (new Categories(Flight::db()))->getAll(),
            'etats' => (new Etat(Flight::db()))->getAll(),
        ]);

    }

    public function create():void {
        $request = $this->app->request();
        $libelle = $request->data['libelle'] ?? '';
        $idCategorie = 1;
        $PU = $request->data['PU'];
        $img = $request->data['img'] ?? '';
        $idEtat = 1;
        $description = $request->data['description'] ?? '';

        if ((new Produit(Flight::db()))->existsBy('libelle', $libelle)) {
            $this->app->render('admin/produit-edit', [
                'produit' => null,
                'categories' => (new Categories(Flight::db()))->getAll(),
                'etats' => (new Etat(Flight::db()))->getAll(),
                'error' => 'Un produit avec ce nom existe déjà.',
            ]);

            return;
        }

        if ($PU<0) {
            $this->app->render('admin/produit-edit', [
                'produit' => null,
                'categories' => (new Categories(Flight::db()))->getAll(),
                'etats' => (new Etat(Flight::db()))->getAll(),
                'error' => 'Le prix doit être supérieur ou égal à zéro.',
            ]);
            return;
        }

        (new Produit((Flight::db())))->create([
            'libelle' => $libelle,
            'idCategorie' => $idCategorie,
            'PU' => $PU,
            'img' => $img,
            'idEtat' => $idEtat,
            'description' => $description
        ]);

        Flight::redirect('/produits/');

    }

    private function findProduct(int $id): ?array
    {
        $product = (new Produit(Flight::db()))->getByIdCpl($id);
        return is_array($product) ? $product : null;
    }

    private function renderEditForm(int $id, array $values = [], ?string $error = null): void
    {
        $product = $this->findProduct($id);
        if ($product === null) {
            Flight::halt(404, 'Produit introuvable.');
        }

        $this->app->render('admin/produit-edit', [
            'produit' => $product,
            'categories' => (new Categories(Flight::db()))->getAll(),
            'etats' => (new Etat(Flight::db()))->getAll(),
            'values' => $values,
            'error' => $error,
        ]);
    }

    public function recherche(): void
    {
        $request = $this->app->request();
        $searchTerm = trim($request->query['search'] ?? '');
        $idCategorie = $request->query['idCategorie'] ?? null;
        $idEtat = $request->query['idEtat'] ?? null;
        $prixMin = $request->query['prixMin'] ?? null;
        $prixMax = $request->query['prixMax'] ?? null;

        $products = (new Produit(Flight::db()))->rechercheProduit($searchTerm, $idCategorie, $idEtat, $prixMin, $prixMax);
        $this->app->render('admin/home', [
            'produits' => $products,
            'categories' => (new Categories(Flight::db()))->getAll(),
            'etats' => (new Etat(Flight::db()))->getAll(),
        ]);
    }
}