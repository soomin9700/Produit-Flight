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
                    <h1><?= !empty($showTrash) ? 'Corbeille de mes commandes' : 'Mes commandes' ?></h1>
                    <p><?= !empty($showTrash)
                        ? 'Vous pouvez consulter et restaurer vos commandes. Les administrateurs peuvent également les consulter.'
                        : 'Consultez l’historique de vos commandes et leur contenu.' ?></p>
                </div>
                <a class="admin-button" href="/client/commandes<?= !empty($showTrash) ? '' : '?corbeille=1' ?>">
                    <?= !empty($showTrash) ? 'Mes commandes actives' : 'Voir ma corbeille' ?>
                </a>
            </div>

            <?php if (!empty($flash)): ?>
                <p class="<?= $flash['type'] === 'error' ? 'form-error' : 'form-success' ?>" role="status">
                    <?= htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8') ?>
                </p>
            <?php endif; ?>

            <form action="/client/commandes" method="GET" class="order-search-form">
                <?php if (!empty($showTrash)): ?>
                    <input type="hidden" name="corbeille" value="1">
                <?php endif; ?>
                <label class="order-search-field">
                    Du
                    <input type="date" name="date1" value="<?= htmlspecialchars($date1 ?? '', ENT_QUOTES, 'UTF-8') ?>">
                </label>
                <label class="order-search-field">
                    Au
                    <input type="date" name="date2" value="<?= htmlspecialchars($date2 ?? '', ENT_QUOTES, 'UTF-8') ?>">
                </label>
                <button type="submit" class="admin-button admin-button-primary">Rechercher</button>
                <a class="admin-button" href="/client/commandes<?= !empty($showTrash) ? '?corbeille=1' : '' ?>">Réinitialiser</a>
            </form>

            <?php if (!empty($error)): ?>
                <p class="form-error" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>

            <?php if (empty($paniers)): ?>
                <section class="cart-empty-state">
                    <h2><?= !empty($showTrash) ? 'Votre corbeille est vide' : 'Aucune commande trouvée' ?></h2>
                    <?php if (empty($showTrash)): ?>
                        <p>Les commandes validées depuis votre panier apparaîtront ici.</p>
                        <a class="admin-button admin-button-primary" href="/client/produits">Découvrir les produits</a>
                    <?php endif; ?>
                </section>
            <?php else: ?>
                <div class="cart-table-wrapper">
                    <table class="cart-table">
                        <thead>
                            <tr>
                                <th scope="col">N° commande</th>
                                <th scope="col">Date</th>
                                <th scope="col">Actions</th>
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
                                        <?php if (!empty($showTrash) && (int) ($_SESSION['user']['idRole'] ?? 0) === 2): ?>
                                            <form action="/client/commandes/<?= (int) $panier['id'] ?>/restaurer" method="POST">
                                                <button class="admin-button admin-button-primary" type="submit">Restaurer</button>
                                            </form>
                                        <?php elseif (empty($showTrash) && (int) ($_SESSION['user']['idRole'] ?? 0) === 2): ?>
                                            <form action="/client/commandes/<?= (int) $panier['id'] ?>/corbeille" method="POST">
                                                <button class="admin-button" type="submit">Mettre dans la corbeille</button>
                                            </form>
                                        <?php endif; ?>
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
