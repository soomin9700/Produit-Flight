<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Commandes du jour - Vente</title>
    <link rel="stylesheet" href="/css/admin.css">
</head>
<body>
    <div class="admin-shell">
        <?php require __DIR__ . '/../inc/sidebar.php'; ?>

        <main class="admin-content">
            <p class="admin-eyebrow">SUIVI DE L’ACTIVITÉ</p>
            <h1>Commandes du jour</h1>

            <form action="/dashboard/commandes" method="get" class="order-search-form">
                <label class="order-search-field">
                    Date
                    <input type="date" name="date" value="<?= htmlspecialchars($date, ENT_QUOTES, 'UTF-8') ?>" required>
                </label>
                <label class="order-search-field">
                    Client
                    <input type="search" name="client" value="<?= htmlspecialchars($client, ENT_QUOTES, 'UTF-8') ?>" placeholder="Nom du client">
                </label>
                <button type="submit" class="admin-button admin-button-primary">Filtrer</button>
                <a class="admin-button" href="/dashboard/commandes">Aujourd’hui</a>
            </form>

            <?php if (!empty($error)): ?>
                <p class="form-error" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>

            <?php if (empty($orders)): ?>
                <p>Aucune commande trouvée pour cette date.</p>
            <?php else: ?>
                <div class="cart-table-wrapper">
                    <table class="cart-table">
                        <thead>
                            <tr>
                                <th scope="col">N° commande</th>
                                <th scope="col">Client</th>
                                <th scope="col">Date</th>
                                <th scope="col">Articles</th>
                                <th scope="col">Montant</th>
                                <th scope="col">Détail</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($orders as $order): ?>
                                <tr>
                                    <td>#<?= (int) $order['id'] ?></td>
                                    <td><?= htmlspecialchars($order['utilisateur_nom'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($order['daty'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= (int) $order['quantite_vendue'] ?></td>
                                    <td><?= number_format((float) $order['chiffre_affaires'], 0, ',', ' ') ?> Ar</td>
                                    <td>
                                        <a class="admin-button" href="/admin/paniers/<?= (int) $order['id'] ?>">Voir le détail</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <nav class="pagination" aria-label="Pagination des commandes">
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
                        return '/dashboard/commandes' . ($query !== '' ? '?' . $query : '');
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
