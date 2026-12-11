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
                    <h1>Corbeille</h1>
                    <p>Restaurer un produit le rend de nouveau accessible sans supprimer ses anciennes données liées. Les commandes restaurées redeviennent visibles dans l’historique concerné.</p>
                </div>
                <a class="admin-button" href="/produits">Retour aux produits</a>
            </div>

            <?php if (!empty($flash)): ?>
                <p class="<?= $flash['type'] === 'error' ? 'form-error' : 'form-success' ?>" role="status">
                    <?= htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8') ?>
                </p>
            <?php endif; ?>

            <?php if (!empty($produits)): ?>
                <h2>Produits</h2>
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
            <?php endif; ?>

            <?php if (!empty($commandes)): ?>
                <h2>Commandes clients</h2>
                <div class="admin-grid">
                    <?php foreach ($commandes as $commande): ?>
                        <article class="admin-card">
                            <div class="card-detail">
                                <h3 class="admin-card-title">Commande #<?= (int) $commande['id'] ?></h3>
                                <p class="admin-card-description">
                                    Client : <?= htmlspecialchars($commande['utilisateur_nom'], ENT_QUOTES, 'UTF-8') ?>
                                    · Créée le <?= htmlspecialchars($commande['daty'], ENT_QUOTES, 'UTF-8') ?>
                                </p>
                                <p class="admin-card-description">
                                    Statut : <?= htmlspecialchars($commande['statut_commande'] ?? 'Non défini', ENT_QUOTES, 'UTF-8') ?>
                                    · Dans la corbeille depuis <?= htmlspecialchars($commande['deleted_at'], ENT_QUOTES, 'UTF-8') ?>
                                </p>
                                <div class="product-actions">
                                    <a class="admin-button admin-button-primary" href="/admin/paniers/<?= (int) $commande['id'] ?>">
                                        Voir la commande
                                    </a>
                                    <form action="/admin/corbeille/commandes/<?= (int) $commande['id'] ?>/restaurer" method="POST">
                                        <button class="admin-button admin-button-primary" type="submit">Restaurer</button>
                                    </form>
                                    <form
                                        action="/admin/corbeille/commandes/<?= (int) $commande['id'] ?>/supprimer-definitivement"
                                        method="POST"
                                        data-confirm="Voulez-vous vraiment supprimer définitivement cette commande ? Ses lignes de commande et son historique des statuts seront également supprimés. Cette action est irréversible."
                                    >
                                        <button class="admin-button" type="submit">Supprimer définitivement</button>
                                    </form>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php if (empty($produits) && empty($commandes)): ?>
                <p>La corbeille est vide.</p>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>
