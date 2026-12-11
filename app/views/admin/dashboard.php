<!DOCTYPE html>
<html lang="<?= htmlspecialchars(app_language(), ENT_QUOTES, 'UTF-8') ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars(t('dashboard.title'), ENT_QUOTES, 'UTF-8') ?> - Vente</title>
    <link rel="stylesheet" href="/css/admin.css">
</head>
<body>
    <div class="admin-shell">
        <?php require __DIR__ . '/../inc/sidebar.php'; ?>

        <main class="admin-content">
            <p class="admin-eyebrow"><?= htmlspecialchars(t('dashboard.eyebrow'), ENT_QUOTES, 'UTF-8') ?></p>
            <h1><?= htmlspecialchars(t('dashboard.title'), ENT_QUOTES, 'UTF-8') ?></h1>

            <form action="/dashboard" method="get" class="order-search-form">
                <label class="order-search-field">
                    <?= htmlspecialchars(t('dashboard.from'), ENT_QUOTES, 'UTF-8') ?>
                    <input type="date" name="date1" value="<?= htmlspecialchars($date1, ENT_QUOTES, 'UTF-8') ?>" required>
                </label>
                <label class="order-search-field">
                    <?= htmlspecialchars(t('dashboard.to'), ENT_QUOTES, 'UTF-8') ?>
                    <input type="date" name="date2" value="<?= htmlspecialchars($date2, ENT_QUOTES, 'UTF-8') ?>" required>
                </label>
                <label class="order-search-field">
                    <?= htmlspecialchars(t('dashboard.client'), ENT_QUOTES, 'UTF-8') ?>
                    <input type="search" name="client" value="<?= htmlspecialchars($client, ENT_QUOTES, 'UTF-8') ?>" placeholder="<?= htmlspecialchars(t('dashboard.client_placeholder'), ENT_QUOTES, 'UTF-8') ?>">
                </label>
                <button type="submit" class="admin-button admin-button-primary"><?= htmlspecialchars(t('dashboard.filter_kpis'), ENT_QUOTES, 'UTF-8') ?></button>
                <a class="admin-button" href="/dashboard"><?= htmlspecialchars(t('dashboard.today'), ENT_QUOTES, 'UTF-8') ?></a>
            </form>

            <?php if (!empty($error)): ?>
                <p class="form-error" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>

            <?php if (!empty($notificationsEnabled)): ?>
            <section class="dashboard-alerts" aria-label="<?= htmlspecialchars(t('dashboard.alerts'), ENT_QUOTES, 'UTF-8') ?>">
                <?php $lowStockCount = (int) $alerts['low_stock']; ?>
                <?php $overdueOrderCount = (int) $alerts['overdue_orders']; ?>
                <a class="dashboard-alert-card" href="/produits?stockBas=1">
                    <span class="dashboard-alert-icon" aria-hidden="true">&#9888;</span>
                    <span>
                        <strong><?= htmlspecialchars(t('dashboard.low_stock'), ENT_QUOTES, 'UTF-8') ?></strong>
                        <span>
                            <?= $lowStockCount === 0
                                ? htmlspecialchars(t('dashboard.low_stock_none'), ENT_QUOTES, 'UTF-8')
                                : htmlspecialchars(sprintf(
                                    t($lowStockCount === 1 ? 'dashboard.low_stock_one' : 'dashboard.low_stock_many'),
                                    $lowStockCount
                                ), ENT_QUOTES, 'UTF-8') ?>
                        </span>
                    </span>
                </a>
                <a class="dashboard-alert-card" href="/admin/paniers?retard=1">
                    <span class="dashboard-alert-icon" aria-hidden="true">&#9888;</span>
                    <span>
                        <strong><?= htmlspecialchars(t('dashboard.overdue'), ENT_QUOTES, 'UTF-8') ?></strong>
                        <span>
                            <?= $overdueOrderCount === 0
                                ? htmlspecialchars(t('dashboard.overdue_none'), ENT_QUOTES, 'UTF-8')
                                : htmlspecialchars(sprintf(
                                    t($overdueOrderCount === 1 ? 'dashboard.overdue_one' : 'dashboard.overdue_many'),
                                    $overdueOrderCount
                                ), ENT_QUOTES, 'UTF-8') ?>
                        </span>
                    </span>
                </a>
            </section>
            <?php endif; ?>

            <section class="kpi-grid" aria-label="<?= htmlspecialchars(t('dashboard.kpis'), ENT_QUOTES, 'UTF-8') ?>">
                <article class="kpi-card">
                    <h2><?= htmlspecialchars(t('dashboard.kpi.orders'), ENT_QUOTES, 'UTF-8') ?></h2>
                    <p><?= (int) $kpis['nombre_commandes'] ?></p>
                </article>
                <article class="kpi-card">
                    <h2><?= htmlspecialchars(t('dashboard.kpi.revenue'), ENT_QUOTES, 'UTF-8') ?></h2>
                    <p><?= number_format((float) $kpis['chiffre_affaires'], 0, ',', ' ') ?> Ar</p>
                </article>
                <article class="kpi-card">
                    <h2><?= htmlspecialchars(t('dashboard.kpi.average'), ENT_QUOTES, 'UTF-8') ?></h2>
                    <p><?= number_format((float) $kpis['panier_moyen'], 0, ',', ' ') ?> Ar</p>
                </article>
                <article class="kpi-card">
                    <h2><?= htmlspecialchars(t('dashboard.kpi.items'), ENT_QUOTES, 'UTF-8') ?></h2>
                    <p><?= (int) $kpis['quantite_vendue'] ?></p>
                </article>
            </section>

            <div class="admin-page-header dashboard-orders-header">
                <div>
                    <p class="admin-eyebrow"><?= htmlspecialchars(t('dashboard.filtered_orders'), ENT_QUOTES, 'UTF-8') ?></p>
                    <h2><?= htmlspecialchars(t('dashboard.recent_orders'), ENT_QUOTES, 'UTF-8') ?></h2>
                </div>
                <a class="admin-button admin-button-primary" href="/dashboard/commandes"><?= htmlspecialchars(t('dashboard.view_today'), ENT_QUOTES, 'UTF-8') ?></a>
            </div>

            <?php if (empty($orders)): ?>
                <p><?= htmlspecialchars(t('dashboard.no_orders'), ENT_QUOTES, 'UTF-8') ?></p>
            <?php else: ?>
                <div class="cart-table-wrapper">
                    <table class="cart-table">
                        <thead>
                            <tr>
                                <th scope="col"><?= htmlspecialchars(t('dashboard.table.number'), ENT_QUOTES, 'UTF-8') ?></th>
                                <th scope="col"><?= htmlspecialchars(t('dashboard.table.customer'), ENT_QUOTES, 'UTF-8') ?></th>
                                <th scope="col"><?= htmlspecialchars(t('dashboard.table.date'), ENT_QUOTES, 'UTF-8') ?></th>
                                <th scope="col"><?= htmlspecialchars(t('dashboard.table.items'), ENT_QUOTES, 'UTF-8') ?></th>
                                <th scope="col"><?= htmlspecialchars(t('dashboard.table.amount'), ENT_QUOTES, 'UTF-8') ?></th>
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
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <p class="pagination-info">
                    <?= htmlspecialchars(sprintf(
                        t(count($orders) === 1 ? 'dashboard.orders_pagination_one' : 'dashboard.orders_pagination_many'),
                        count($orders),
                        (int) $total
                    ), ENT_QUOTES, 'UTF-8') ?>
                </p>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>
