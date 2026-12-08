<?php

namespace app\controllers;

use app\models\Categories;
use app\models\Etat;
use app\models\Produit;
use flight\Engine;
use Flight;

class ProduitController
{
    private const DEFAULT_PRODUCT_IMAGE = 'images/objets/obj_14_1_1770711159.jpg';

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

        try {
            $image = $this->storeUploadedImage() ?? ($product['img'] ?: self::DEFAULT_PRODUCT_IMAGE);
        } catch (\InvalidArgumentException $exception) {
            $this->renderEditForm($id, $values, $exception->getMessage());
            return;
        }

        (new Produit(Flight::db()))->update($id, [
            'libelle' => $values['libelle'],
            'PU' => $price,
            'idCategorie' => $categoryId,
            'idEtat' => $stateId,
            'img' => $image,
        ]);

        Flight::redirect('/produits/' . $id);
    }

    public function createForm(): void
    {
        $this->app->render('admin/produit-edit', [
            'produit' => null,
            'categories' => (new Categories(Flight::db()))->getAll(),
            'etats' => (new Etat(Flight::db()))->getAll(),
        ]);
    }

    public function create(): void
    {
        $request = $this->app->request();
        $libelle = trim($request->data['libelle'] ?? '');
        $idCategorie = 1;
        $PU = filter_var($request->data['PU'] ?? '', FILTER_VALIDATE_FLOAT);
        $idEtat = 1;
        $description = $request->data['description'] ?? '';
        $values = [
            'libelle' => $libelle,
            'PU' => $request->data['PU'] ?? '',
            'idCategorie' => $request->data['idCategorie'] ?? '',
            'idEtat' => $request->data['idEtat'] ?? '',
        ];

        if ((new Produit(Flight::db()))->existsBy('libelle', $libelle)) {
            $this->renderCreateForm($values, 'Un produit avec ce nom existe déjà.');
            return;
        }

        if ($PU === false || $PU < 0) {
            $this->renderCreateForm($values, 'Le prix doit être supérieur ou égal à zéro.');
            return;
        }

        try {
            $img = $this->storeUploadedImage() ?? self::DEFAULT_PRODUCT_IMAGE;
        } catch (\InvalidArgumentException $exception) {
            $this->renderCreateForm($values, $exception->getMessage());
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

    public function supprimer(int $id): void
    {
        $product = $this->findProduct($id);
        if ($product === null) {
            Flight::halt(404, 'Produit introuvable.');
        }

        $etats = (new Etat(Flight::db()))->getAll();
        $idIndisponible = null;
        foreach ($etats as $etat) {
            if (mb_strtolower(trim((string) ($etat['libelle'] ?? ''))) === 'indisponible') {
                $idIndisponible = (int) $etat['id'];
                break;
            }
        }

        if ($idIndisponible === null) {
            Flight::halt(500, 'État "Indisponible" introuvable.');
        }

        (new Produit(Flight::db()))->update($id, ['idEtat' => $idIndisponible]);
        Flight::redirect('/produits/' . $id);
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

    private function renderCreateForm(array $values = [], ?string $error = null): void
    {
        $this->app->render('admin/produit-edit', [
            'produit' => null,
            'categories' => (new Categories(Flight::db()))->getAll(),
            'etats' => (new Etat(Flight::db()))->getAll(),
            'values' => $values,
            'error' => $error,
        ]);
    }

    private function storeUploadedImage(): ?string
    {
        $file = $_FILES['img'] ?? null;
        if ($file === null || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
            throw new \InvalidArgumentException('Le téléversement de l’image a échoué.');
        }

        $temporaryPath = $file['tmp_name'] ?? '';
        if (!is_uploaded_file($temporaryPath) || filesize($temporaryPath) > 5 * 1024 * 1024) {
            throw new \InvalidArgumentException('L’image doit faire moins de 5 Mo.');
        }

        $mimeType = (new \finfo(FILEINFO_MIME_TYPE))->file($temporaryPath);
        $extensions = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/gif' => 'gif',
            'image/webp' => 'webp',
        ];
        if (!isset($extensions[$mimeType]) || getimagesize($temporaryPath) === false) {
            throw new \InvalidArgumentException('Choisissez une image JPEG, PNG, GIF ou WebP valide.');
        }

        $directory = dirname(__DIR__, 2) . '/public/images/produits';
        if (!is_dir($directory) && !mkdir($directory, 0755, true) && !is_dir($directory)) {
            throw new \RuntimeException('Impossible de créer le dossier de stockage des images.');
        }

        $filename = 'p' . bin2hex(random_bytes(8)) . '.' . $extensions[$mimeType];
        if (!move_uploaded_file($temporaryPath, $directory . '/' . $filename)) {
            throw new \RuntimeException('Impossible d’enregistrer l’image du produit.');
        }

        return 'images/produits/' . $filename;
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