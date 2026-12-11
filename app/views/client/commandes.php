<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes commandes - Vente</title>
    <link rel="stylesheet" href="/css/admin.css">
</head>
<body>
    <div class="admin-shell">
        <?php require __DIR__ . '/../inc/sidebar.php'; ?>

        <main class="admin-content">
            <p class="admin-eyebrow">ESPACE CLIENT / COMMANDES</p>
            <div class="admin-page-header">
                <div>
                    <h1>Mes commandes</h1>
                    <p>Consultez l’historique de vos commandes et leur contenu.</p>
                </div>
            </div>

            <form action="/client/commandes" method="GET" class="order-search-form">
                <label class="order-search-field">
                    Du
                    <input type="date" name="date1" value="<?= htmlspecialchars($date1 ?? '', ENT_QUOTES, 'UTF-8') ?>">
                </label>
                <label class="order-search-field">
                    Au
                    <input type="date" name="date2" value="<?= htmlspecialchars($date2 ?? '', ENT_QUOTES, 'UTF-8') ?>">
                </label>
                <button type="submit" class="admin-button admin-button-primary">Rechercher</button>
                <a class="admin-button" href="/client/commandes">Réinitialiser</a>
            </form>

            <?php if (!empty($error)): ?>
                <p class="form-error" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>

            <?php if (empty($paniers)): ?>
                <section class="cart-empty-state">
                    <h2>Aucune commande trouvée</h2>
                    <p>Les commandes validées depuis votre panier apparaîtront ici.</p>
                    <a class="admin-button admin-button-primary" href="/client/produits">Découvrir les produits</a>
                </section>
            <?php else: ?>
                <div class="cart-table-wrapper">
                    <table class="cart-table">
                        <thead>
                            <tr>
                                <th scope="col">N° commande</th>
                                <th scope="col">Date</th>
                                <th scope="col">Détail</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($paniers as $panier): ?>
                                <tr>
                                    <td>#<?= (int) $panier['id'] ?></td>
                                    <td><?= htmlspecialchars($panier['daty'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td>
                                        <a class="admin-button admin-button-primary" href="/client/commandes/<?= (int) $panier['id'] ?>">
                                            Voir ma commande
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <nav class="pagination" aria-label="Pagination de mes commandes">
                    <span class="pagination-info">
                        Page <?= (int) $page ?> sur <?= (int) $pages ?> — <?= (int) $total ?> commande<?= $total > 1 ? 's' : '' ?>
                    </span>
                    <?php
                    $pageUrl = function (int $target): string {
                        $params = $_GET;
                        if ($target > 1) {
                            $params['page'] = $target;
                        } else {
                            unset($params['page']);
                        }

                        $query = http_build_query($params);
                        return '/client/commandes' . ($query !== '' ? '?' . $query : '');
                    };
                    ?>
                    <?php if ($page > 1): ?>
                        <a class="admin-button" href="<?= htmlspecialchars($pageUrl($page - 1), ENT_QUOTES, 'UTF-8') ?>">Précédent</a>
                    <?php endif; ?>
                    <?php if ($page < $pages): ?>
                        <a class="admin-button" href="<?= htmlspecialchars($pageUrl($page + 1), ENT_QUOTES, 'UTF-8') ?>">Suivant</a>
                    <?php endif; ?>
                </nav>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>
