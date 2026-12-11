<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Corbeille - Vente</title>
    <link rel="stylesheet" href="/css/admin.css">
    <script src="/js/corbeille.js" defer nonce="<?= htmlspecialchars((string) $cspNonce, ENT_QUOTES, 'UTF-8') ?>"></script>
</head>
<body>
    <div class="admin-shell">
        <?php require __DIR__ . '/../inc/sidebar.php'; ?>

        <main class="admin-content">
            <div class="admin-page-header">
                <div>
                    <p class="admin-eyebrow">CATALOGUE / CORBEILLE</p>
                    <h1>Produits supprimés</h1>
                    <p>La restauration réactive uniquement le produit. Ses commandes et son historique de prix sont conservés.</p>
                </div>
                <a class="admin-button" href="/produits">Retour aux produits</a>
            </div>

            <?php if (!empty($flash)): ?>
                <p class="<?= $flash['type'] === 'error' ? 'form-error' : 'form-success' ?>" role="status">
                    <?= htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8') ?>
                </p>
            <?php endif; ?>

            <?php if (!empty($produits)): ?>
                <div class="admin-grid">
                    <?php foreach ($produits as $produit): ?>
                        <article class="admin-card">
                            <div class="card-detail">
                                <h2 class="admin-card-title"><?= htmlspecialchars($produit['libelle'], ENT_QUOTES, 'UTF-8') ?></h2>
                                <p class="admin-card-description">
                                    <?= htmlspecialchars($produit['categorie_nom'], ENT_QUOTES, 'UTF-8') ?>
                                    · Supprimé le <?= htmlspecialchars($produit['deleted_at'], ENT_QUOTES, 'UTF-8') ?>
                                </p>
                                <p class="admin-card-price"><?= number_format((float) $produit['PU'], 0, ',', ' ') ?> Ar</p>

                                <div class="product-actions">
                                    <form action="/admin/corbeille/<?= (int) $produit['id'] ?>/restaurer" method="POST">
                                        <button class="admin-button admin-button-primary" type="submit">Restaurer</button>
                                    </form>
                                    <form
                                        action="/admin/corbeille/<?= (int) $produit['id'] ?>/supprimer-definitivement"
                                        method="POST"
                                        data-confirm="Voulez-vous vraiment supprimer définitivement ce produit ? Cette action supprimera aussi ses données liées et ne peut pas être annulée."
                                    >
                                        <button class="admin-button" type="submit">Supprimer définitivement</button>
                                    </form>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p>La corbeille est vide.</p>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>
