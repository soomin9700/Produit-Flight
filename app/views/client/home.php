<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produits - Vente</title>
    <link rel="stylesheet" href="/css/admin.css">
</head>
<body>
    <div class="admin-shell">
        <?php require __DIR__ . '/../inc/sidebar.php'; ?>

        <main class="admin-content" id="produits">
            <p class="admin-eyebrow">CATALOGUE</p>

            <form action="/client/recherche" method="GET" class="admin-search-form" style="display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 20px;">
                <input
                    type="text"
                    name="search"
                    placeholder="Rechercher un produit..."
                    value="<?= htmlspecialchars($_GET['search'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                >

                <select name="idCategorie" aria-label="Filtrer par catégorie">
                    <option value="">Toutes les catégories</option>
                    <?php foreach ($categories as $categorie): ?>
                        <option value="<?= (int) $categorie['id'] ?>" <?= (string) ($_GET['idCategorie'] ?? '') === (string) $categorie['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($categorie['libelle'], ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <select name="idEtat" aria-label="Filtrer par état">
                    <option value="">Tous les états</option>
                    <?php foreach ($etats as $etat): ?>
                        <option value="<?= (int) $etat['id'] ?>" <?= (string) ($_GET['idEtat'] ?? '') === (string) $etat['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($etat['libelle'], ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <input
                    type="number"
                    name="prixMin"
                    placeholder="Prix min"
                    step="0.01"
                    min="0"
                    value="<?= htmlspecialchars($_GET['prixMin'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                >

                <input
                    type="number"
                    name="prixMax"
                    placeholder="Prix max"
                    step="0.01"
                    min="0"
                    value="<?= htmlspecialchars($_GET['prixMax'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                >

                <button type="submit" class="admin-button admin-button-primary">Rechercher</button>
                <a href="/client/recherche" class="admin-button">Réinitialiser</a>
            </form>

            <?php if (!empty($flash)): ?>
                <p class="cart-message <?= $flash['type'] === 'error' ? 'cart-message-error' : 'cart-message-success' ?>" role="alert">
                    <?= htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8') ?>
                </p>
            <?php endif; ?>

            <?php if (!empty($produits)): ?>
                <div class="admin-grid">
                    <?php foreach ($produits as $produit): ?>
                        <?php $idProduit = (int) $produit['id']; ?>
                        <?php $imageUrl = !empty($produit['img']) ? '/' . ltrim($produit['img'], '/') : '/images/objets/obj_14_1_1770711159.jpg'; ?>
                        <div class="admin-card">
                            <div class="card-image">
                                <img width="100%" style="border-radius: 8px;" src="<?= htmlspecialchars($imageUrl, ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($produit['libelle'], ENT_QUOTES, 'UTF-8') ?>" class="admin-card-image">
                            </div>
                            <div class="card-detail">
                                <h2 class="admin-card-title"><?= htmlspecialchars($produit['libelle'], ENT_QUOTES, 'UTF-8') ?></h2>
                                <p class="admin-card-description"><?= htmlspecialchars($produit['categorie_nom'], ENT_QUOTES, 'UTF-8') ?></p>
                                <p class="admin-card-price">Prix: <?= htmlspecialchars((string) $produit['PU'], ENT_QUOTES, 'UTF-8') ?> Ar</p>

                                <?php if (!empty($quantites[$idProduit])): ?>
                                    <p class="cart-card-quantity">Dans le panier : <?= (int) $quantites[$idProduit] ?></p>
                                <?php endif; ?>

                                <div class="product-card-actions">
                                    <a class="admin-button admin-button-primary" href="/produits/<?= $idProduit ?>">Voir le détail</a>

                                    <form action="/client/panier/ajouter" method="POST" class="product-add-form">
                                        <input type="hidden" name="idProduit" value="<?= $idProduit ?>">
                                        <input type="hidden" name="return" value="<?= htmlspecialchars($_SERVER['REQUEST_URI'] ?? '/client/produits', ENT_QUOTES, 'UTF-8') ?>">
                                        <button type="submit" class="product-add-button" aria-label="Ajouter <?= htmlspecialchars($produit['libelle'], ENT_QUOTES, 'UTF-8') ?> au panier" title="Ajouter au panier">+</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <nav class="pagination" aria-label="Pagination des produits">
                    <span class="pagination-info">
                        Page <?= (int) $page ?> sur <?= (int) $pages ?> — <?= (int) $total ?> produit<?= $total > 1 ? 's' : '' ?>
                    </span>

                    <?php
                    $currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '/client/produits', PHP_URL_PATH) ?: '/client/produits';
                    $pageUrl = function (int $target) use ($currentPath): string {
                        $params = $_GET;
                        if ($target > 1) {
                            $params['page'] = $target;
                        } else {
                            unset($params['page']);
                        }

                        $query = http_build_query($params);

                        return $currentPath . ($query !== '' ? '?' . $query : '');
                    };
                    ?>

                    <?php if ($page > 1): ?>
                        <a class="admin-button" href="<?= htmlspecialchars($pageUrl($page - 1), ENT_QUOTES, 'UTF-8') ?>">Précédent</a>
                    <?php endif; ?>

                    <?php if ($page < $pages): ?>
                        <a class="admin-button" href="<?= htmlspecialchars($pageUrl($page + 1), ENT_QUOTES, 'UTF-8') ?>">Suivant</a>
                    <?php endif; ?>
                </nav>
            <?php else: ?>
                <p>Aucun produit disponible.</p>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>
