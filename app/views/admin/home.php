<?php $canCreateProduct = (int) ($_SESSION['user']['idRole'] ?? 0) === 1; ?>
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
            <div class="admin-page-header">
                <div>
                    <p class="admin-eyebrow"><?= !empty($stockBas) ? 'ALERTE DE STOCK' : 'CATALOGUE' ?></p>
                    <?php if (!empty($stockBas)): ?>
                        <h1>Produits avec un stock bas</h1>
                    <?php endif; ?>
                </div>
                <?php if ($canCreateProduct): ?>
                    <div>
                        <?php if (!empty($stockBas)): ?>
                            <a class="admin-button" href="/produits">Tous les produits</a>
                        <?php endif; ?>
                        <a class="admin-button admin-button-primary" href="/produits/creer">Ajouter un produit</a>
                    </div>
                <?php endif; ?>
            </div>

            <?php if (!empty($stockBas) && !$canCreateProduct): ?>
                <a class="admin-button" href="/produits">Tous les produits</a>
            <?php endif; ?>

            <?php if (empty($stockBas)): ?>
            <form action="/recherche" method="GET" class="admin-search-form" style="display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 20px;">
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
                <a href="/recherche" class="admin-button">Réinitialiser</a>
            </form>
            <?php endif; ?>

            <?php if (!empty($produits)): ?>
                <div class="admin-grid">
                    <?php foreach ($produits as $produit): ?>
                        <?php $imageUrl = !empty($produit['img']) ? '/' . ltrim($produit['img'], '/') : '/images/objets/default.png'; ?>
                        <div class="admin-card">
                            <div class="card-image">
                                <img width="100%" style="border-radius: 8px;" src="<?= htmlspecialchars($imageUrl, ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($produit['libelle'], ENT_QUOTES, 'UTF-8') ?>" class="admin-card-image">
                            </div>
                            <div class="card-detail">
                                <h2 class="admin-card-title"><?= htmlspecialchars($produit['libelle'], ENT_QUOTES, 'UTF-8') ?></h2>
                                <p class="admin-card-description"><?= htmlspecialchars($produit['categorie_nom'], ENT_QUOTES, 'UTF-8') ?></p>
                                <?php if (!empty($stockBas)): ?>
                                    <p>Stock : <?= (int) $produit['stock_qte'] ?> / seuil <?= (int) $produit['seuilAlerte'] ?></p>
                                <?php endif; ?>
                                <p class="admin-card-price">Prix: <?= htmlspecialchars($produit['PU'], ENT_QUOTES, 'UTF-8') ?> €</p>
                                <a class="admin-button admin-button-primary" href="/produits/<?= (int) $produit['id'] ?>">Voir le détail</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p><?= !empty($stockBas) ? 'Aucun produit n’est sous son seuil de stock.' : 'Aucun produit disponible.' ?></p>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>