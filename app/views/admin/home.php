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
            <?php if (!empty($produits)): ?>
                <div class="admin-grid">
                    <?php foreach ($produits as $produit): ?>
                        <div class="admin-card">
                            <div class="card-image">
                                <img width="100%" style="border-radius: 8px;" src="/images/objets/obj_14_1_1770711159.jpg" alt="<?= htmlspecialchars($produit['libelle'], ENT_QUOTES, 'UTF-8') ?>" class="admin-card-image">
                            </div>
                             <div class="card-detail">
                                 
                                 <h2 class="admin-card-title"><?= htmlspecialchars($produit['libelle'], ENT_QUOTES, 'UTF-8') ?></h2>
                                 <p class="admin-card-description"><?= htmlspecialchars($produit['categorie_nom'], ENT_QUOTES, 'UTF-8') ?></p>
                                 <p class="admin-card-price">Prix: <?= htmlspecialchars($produit['PU'], ENT_QUOTES, 'UTF-8') ?> €</p>
                                 <a class="admin-button admin-button-primary" href="/produits/<?= (int) $produit['id'] ?>">Voir le détail</a>
                             </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p>Aucun produit disponible.</p>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>