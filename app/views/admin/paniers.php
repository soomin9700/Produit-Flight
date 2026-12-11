<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Commandes - Vente</title>
    <link rel="stylesheet" href="/css/admin.css">
</head>
<body>
    <div class="admin-shell">
        <?php require __DIR__ . '/../inc/sidebar.php'; ?>

        <main class="admin-content">
            <p class="admin-eyebrow">ADMINISTRATION / COMMANDES</p>
            <div class="admin-page-header">
                <div>
                    <h1><?= !empty($showOverdue) ? 'Commandes en retard' : 'Commandes' ?><?= (!empty($selectedClient) && !empty($selectedClient['nom'])) ? ' — ' . htmlspecialchars($selectedClient['nom'], ENT_QUOTES, 'UTF-8') : '' ?></h1>
                    <?php if (!empty($selectedClient)): ?>
                        <p>Panier(s) du client : <?= htmlspecialchars($selectedClient['nom'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
                    <?php endif; ?>
                </div>
                <?php if (!empty($selectedClient)): ?>
                    <a class="admin-button" href="/admin/clients">Retour aux clients</a>
                <?php endif; ?>
            </div>

            <form action="/admin/paniers" method="GET" class="order-search-form">
                <?php if (!empty($showOverdue)): ?>
                    <input type="hidden" name="retard" value="1">
                <?php endif; ?>
                <?php if (!empty($idUtilisateur)): ?>
                    <input type="hidden" name="idUtilisateur" value="<?= (int) $idUtilisateur ?>">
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
                <a class="admin-button" href="<?= !empty($showOverdue) ? '/admin/paniers?retard=1' : '/admin/paniers' . (!empty($idUtilisateur) ? '?idUtilisateur=' . (int) $idUtilisateur : '') ?>">Réinitialiser</a>
            </form>

            <?php if (!empty($error)): ?>
                <p class="form-error" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>

            <?php if (empty($paniers)): ?>
                <p>Aucun panier trouvé pour cette période.</p>
            <?php else: ?>
                <div class="cart-table-wrapper">
                    <table class="cart-table">
                        <thead>
                            <tr>
                                <th scope="col">N° panier</th>
                                <th scope="col">Date</th>
                                <th scope="col">Échéance</th>
                                <th scope="col">Statut</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($paniers as $panier): ?>
                                <tr>
                                    <td>#<?= (int) $panier['id'] ?></td>
                                    <td><?= htmlspecialchars($panier['daty'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($panier['dateEcheance'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                                    <td>
                                        <?= htmlspecialchars($panier['statut_commande'] ?? 'Non défini', ENT_QUOTES, 'UTF-8') ?>
                                        <?php if (!empty($panier['deleted_at'])): ?>
                                            <span>(dans la corbeille)</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a class="admin-button admin-button-primary" href="/admin/paniers/<?= (int) $panier['id'] ?>">
                                            Voir les produits
                                        </a>
                                        <?php if (empty($panier['deleted_at'])): ?>
                                            <form action="/admin/paniers/<?= (int) $panier['id'] ?>/corbeille" method="POST">
                                                <button class="admin-button" type="submit">Mettre dans la corbeille</button>
                                            </form>
                                        <?php endif; ?>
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
                        return '/admin/paniers' . ($query !== '' ? '?' . $query : '');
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