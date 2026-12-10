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

        <main class="admin-content shop-content" id="produits">
            <section class="shop-hero">
                <div class="shop-hero-copy">
                    <p class="admin-eyebrow">LA BOUTIQUE</p>
                    <h1>De belles trouvailles, au quotidien.</h1>
                    <p>Parcourez notre sélection et trouvez le produit qui vous correspond.</p>
                </div>
                <a class="shop-hero-link" href="/client/panier">
                    Voir mon panier
                    <span aria-hidden="true">→</span>
                </a>
            </section>

            <?php if (!empty($flash)): ?>
                <p class="cart-message <?= $flash['type'] === 'error' ? 'cart-message-error' : 'cart-message-success' ?>" role="alert">
                    <?= htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8') ?>
                </p>
            <?php endif; ?>

            <form action="/client/recherche" method="GET" class="shop-filter-form">
                <label class="shop-filter-field shop-filter-search">
                    <span>Rechercher</span>
                    <input
                        type="search"
                        name="search"
                        placeholder="Nom ou description..."
                        value="<?= htmlspecialchars($_GET['search'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                    >
                </label>

                <label class="shop-filter-field">
                    <span>Catégorie</span>
                    <select name="idCategorie">
                        <option value="">Toutes</option>
                        <?php foreach ($categories as $categorie): ?>
                            <option value="<?= (int) $categorie['id'] ?>" <?= (string) ($_GET['idCategorie'] ?? '') === (string) $categorie['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($categorie['libelle'], ENT_QUOTES, 'UTF-8') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </label>

                <label class="shop-filter-field">
                    <span>État</span>
                    <select name="idEtat">
                        <option value="">Tous</option>
                        <?php foreach ($etats as $etat): ?>
                            <option value="<?= (int) $etat['id'] ?>" <?= (string) ($_GET['idEtat'] ?? '') === (string) $etat['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($etat['libelle'], ENT_QUOTES, 'UTF-8') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </label>

                <label class="shop-filter-field">
                    <span>Prix min. (Ar)</span>
                    <input
                        type="number"
                        name="prixMin"
                        placeholder="0"
                        step="0.01"
                        min="0"
                        value="<?= htmlspecialchars($_GET['prixMin'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                    >
                </label>

                <label class="shop-filter-field">
                    <span>Prix max. (Ar)</span>
                    <input
                        type="number"
                        name="prixMax"
                        placeholder="Sans limite"
                        step="0.01"
                        min="0"
                        value="<?= htmlspecialchars($_GET['prixMax'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                    >
                </label>

                <div class="shop-filter-actions">
                    <a href="/client/recherche" class="shop-reset-link">Réinitialiser</a>
                    <button type="submit" class="admin-button admin-button-primary">Filtrer les produits</button>
                </div>
            </form>

            <section class="shop-list-panel" aria-labelledby="shop-results-title">
                <div class="shop-results-heading">
                    <div>
                        <p class="admin-eyebrow">À DÉCOUVRIR</p>
                        <h2 id="shop-results-title">Nos produits</h2>
                    </div>
                    <?php if (!empty($produits)): ?>
                        <span class="shop-results-count"><?= (int) $total ?> article<?= $total > 1 ? 's' : '' ?></span>
                    <?php endif; ?>
                </div>

                <?php if (!empty($produits)): ?>
                    <div class="shop-product-grid">
                        <?php foreach ($produits as $produit): ?>
                            <?php $idProduit = (int) $produit['id']; ?>
                            <?php $imageUrl = !empty($produit['img']) ? '/' . ltrim($produit['img'], '/') : '/images/objets/default.png'; ?>
                            <article class="shop-card">
                                <a class="shop-card-visual" href="/produits/<?= $idProduit ?>" aria-label="Découvrir <?= htmlspecialchars($produit['libelle'], ENT_QUOTES, 'UTF-8') ?>">
                                    <img src="<?= htmlspecialchars($imageUrl, ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($produit['libelle'], ENT_QUOTES, 'UTF-8') ?>" class="shop-card-image">
                                    <?php if (!empty($produit['categorie_nom'])): ?>
                                        <span class="shop-card-category"><?= htmlspecialchars($produit['categorie_nom'], ENT_QUOTES, 'UTF-8') ?></span>
                                    <?php endif; ?>
                                </a>
                                <div class="shop-card-body">
                                    <h3 class="shop-card-title"><?= htmlspecialchars($produit['libelle'], ENT_QUOTES, 'UTF-8') ?></h3>
                                    <?php if (!empty($produit['description'])): ?>
                                        <p class="shop-card-description"><?= htmlspecialchars($produit['description'], ENT_QUOTES, 'UTF-8') ?></p>
                                    <?php endif; ?>
                                    <p class="shop-card-price">
                                        <span>Prix</span>
                                        <strong><?= number_format((float) $produit['PU'], 0, ',', ' ') ?> Ar</strong>
                                    </p>

                                    <?php if (!empty($quantites[$idProduit])): ?>
                                        <p class="cart-card-quantity">Dans le panier : <?= (int) $quantites[$idProduit] ?></p>
                                    <?php endif; ?>

                                    <div class="shop-card-actions">
                                        <a class="shop-details-button" href="/produits/<?= $idProduit ?>">Détails</a>
                                        <form action="/client/panier/ajouter" method="POST" class="product-add-form">
                                            <input type="hidden" name="idProduit" value="<?= $idProduit ?>">
                                            <input type="hidden" name="return" value="<?= htmlspecialchars($_SERVER['REQUEST_URI'] ?? '/client/produits', ENT_QUOTES, 'UTF-8') ?>">
                                            <button type="submit" class="shop-add-button" aria-label="Ajouter <?= htmlspecialchars($produit['libelle'], ENT_QUOTES, 'UTF-8') ?> au panier" title="Ajouter au panier">
                                                <span aria-hidden="true">+</span>
                                                <span>Ajouter</span>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </article>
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
                    <div class="shop-empty-state">
                        <h2>Aucun produit trouvé</h2>
                        <p>Essayez de modifier vos filtres pour découvrir d’autres articles.</p>
                        <a class="admin-button admin-button-primary" href="/client/recherche">Voir tous les produits</a>
                    </div>
                <?php endif; ?>
            </section>
        </main>
    </div>
</body>
</html>
