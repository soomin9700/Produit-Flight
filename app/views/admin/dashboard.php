<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord - Vente</title>
    <link rel="stylesheet" href="/css/admin.css">
</head>
<body>
    <div class="admin-shell">
        <?php require __DIR__ . '/../inc/sidebar.php'; ?>

        <main class="admin-content">
            <p class="admin-eyebrow">SUIVI DE L’ACTIVITÉ</p>
            <h1>Tableau de bord</h1>

            <form action="/dashboard" method="get" class="order-search-form">
                <label class="order-search-field">
                    Du
                    <input type="date" name="date1" value="<?= htmlspecialchars($date1, ENT_QUOTES, 'UTF-8') ?>" required>
                </label>
                <label class="order-search-field">
                    Au
                    <input type="date" name="date2" value="<?= htmlspecialchars($date2, ENT_QUOTES, 'UTF-8') ?>" required>
                </label>
                <label class="order-search-field">
                    Client
                    <input type="search" name="client" value="<?= htmlspecialchars($client, ENT_QUOTES, 'UTF-8') ?>" placeholder="Nom du client">
                </label>
                <button type="submit" class="admin-button admin-button-primary">Filtrer les KPI</button>
                <a class="admin-button" href="/dashboard">Aujourd’hui</a>
            </form>

            <?php if (!empty($error)): ?>
                <p class="form-error" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>

            <section class="dashboard-alerts" aria-label="Alertes du tableau de bord">
                <?php $lowStockCount = (int) $alerts['low_stock']; ?>
                <?php $overdueOrderCount = (int) $alerts['overdue_orders']; ?>
                <a class="dashboard-alert-card" href="/produits?stockBas=1">
                    <span class="dashboard-alert-icon" aria-hidden="true">&#9888;</span>
                    <span>
                        <strong>Stock bas</strong>
                        <span>
                            <?= $lowStockCount === 0
                                ? 'Aucun produit sous son seuil.'
                                : $lowStockCount . ($lowStockCount === 1 ? ' produit à réapprovisionner.' : ' produits à réapprovisionner.') ?>
                        </span>
                    </span>
                </a>
                <a class="dashboard-alert-card" href="/admin/paniers?retard=1">
                    <span class="dashboard-alert-icon" aria-hidden="true">&#9888;</span>
                    <span>
                        <strong>Commandes en retard</strong>
                        <span>
                            <?= $overdueOrderCount === 0
                                ? 'Aucune échéance dépassée.'
                                : $overdueOrderCount . ($overdueOrderCount === 1 ? ' commande avec une échéance dépassée.' : ' commandes avec une échéance dépassée.') ?>
                        </span>
                    </span>
                </a>
            </section>

            <section class="kpi-grid" aria-label="Indicateurs pour la période choisie">
                <article class="kpi-card">
                    <h2>Commandes</h2>
                    <p><?= (int) $kpis['nombre_commandes'] ?></p>
                </article>
                <article class="kpi-card">
                    <h2>Chiffre d’affaires</h2>
                    <p><?= number_format((float) $kpis['chiffre_affaires'], 0, ',', ' ') ?> Ar</p>
                </article>
                <article class="kpi-card">
                    <h2>Panier moyen</h2>
                    <p><?= number_format((float) $kpis['panier_moyen'], 0, ',', ' ') ?> Ar</p>
                </article>
                <article class="kpi-card">
                    <h2>Articles vendus</h2>
                    <p><?= (int) $kpis['quantite_vendue'] ?></p>
                </article>
            </section>

            <div class="admin-page-header dashboard-orders-header">
                <div>
                    <p class="admin-eyebrow">COMMANDES FILTRÉES</p>
                    <h2>Commandes récentes</h2>
                </div>
                <a class="admin-button admin-button-primary" href="/dashboard/commandes">Voir les commandes du jour</a>
            </div>

            <?php if (empty($orders)): ?>
                <p>Aucune commande trouvée pour cette période.</p>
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
                    <?= count($orders) ?> commande<?= count($orders) > 1 ? 's' : '' ?> affichée<?= count($orders) > 1 ? 's' : '' ?> sur <?= (int) $total ?>.
                </p>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>
