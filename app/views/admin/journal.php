<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Journal d’audit</title>
    <link rel="stylesheet" href="/css/admin.css">
</head>
<body>
    <div class="admin-shell">
        <?php require __DIR__ . '/../inc/sidebar.php'; ?>
        <main class="admin-content">
            <p class="admin-eyebrow">ADMINISTRATION / SÉCURITÉ</p>
            <h1>Journal d’audit</h1>
            <form action="/admin/journal" method="get" class="order-search-form">
                <label class="order-search-field">Action
                    <input type="search" name="action" maxlength="80" value="<?= htmlspecialchars($filtres['action'], ENT_QUOTES, 'UTF-8') ?>" placeholder="Ex. ECHEC_CONNEXION">
                </label>
                <label class="order-search-field">Utilisateur
                    <select name="utilisateur">
                        <option value="0">Tous les utilisateurs</option>
                        <?php foreach ($utilisateurs as $utilisateur): ?>
                            <option value="<?= (int) $utilisateur['id'] ?>" <?= $filtres['utilisateur'] === (int) $utilisateur['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($utilisateur['nom'], ENT_QUOTES, 'UTF-8') ?> (#<?= (int) $utilisateur['id'] ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label class="order-search-field">Du
                    <input type="date" name="dateDebut" value="<?= htmlspecialchars($filtres['dateDebut'], ENT_QUOTES, 'UTF-8') ?>">
                </label>
                <label class="order-search-field">Au
                    <input type="date" name="dateFin" value="<?= htmlspecialchars($filtres['dateFin'], ENT_QUOTES, 'UTF-8') ?>">
                </label>
                <button class="admin-button admin-button-primary" type="submit">Filtrer</button>
                <a class="admin-button" href="/admin/journal">Effacer les filtres</a>
            </form>

            <?php if (empty($entrees)): ?>
                <p>Aucune entrée ne correspond aux filtres.</p>
            <?php else: ?>
                <div class="cart-table-wrapper"><table class="cart-table">
                    <thead><tr><th>Date</th><th>Action</th><th>Utilisateur</th><th>Cible</th><th>Détail</th></tr></thead>
                    <tbody><?php foreach ($entrees as $entree): ?>
                        <tr>
                            <td><?= htmlspecialchars($entree['date'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($entree['Action'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= $entree['nomUtilisateur'] !== null
                                ? htmlspecialchars($entree['nomUtilisateur'], ENT_QUOTES, 'UTF-8') . ' (#' . (int) $entree['idUtilisateur'] . ')'
                                : 'Système / utilisateur non identifié' ?></td>
                            <td><?= htmlspecialchars($entree['typeCible'] ?? '', ENT_QUOTES, 'UTF-8') ?><?= $entree['idCible'] !== null ? ' #' . (int) $entree['idCible'] : '' ?></td>
                            <td><?= htmlspecialchars($entree['details'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                        </tr>
                    <?php endforeach; ?></tbody>
                </table></div>
            <?php endif; ?>

            <nav class="pagination" aria-label="Pagination du journal">
                <span class="pagination-info">Page <?= (int) $page ?> sur <?= (int) $pages ?> — <?= (int) $total ?> entrée(s)</span>
                <?php
                    $urlForPage = function (int $target) use ($filtres): string {
                        $params = array_filter([
                            'action' => $filtres['action'],
                            'utilisateur' => $filtres['utilisateur'] ?: null,
                            'dateDebut' => $filtres['dateDebut'],
                            'dateFin' => $filtres['dateFin'],
                            'page' => $target > 1 ? $target : null,
                        ], static function ($value) { return $value !== null && $value !== ''; });
                        return '/admin/journal' . ($params ? '?' . http_build_query($params) : '');
                    };
                ?>
                <?php if ($page > 1): ?><a class="admin-button" href="<?= htmlspecialchars($urlForPage($page - 1), ENT_QUOTES, 'UTF-8') ?>">Précédent</a><?php endif; ?>
                <?php if ($page < $pages): ?><a class="admin-button" href="<?= htmlspecialchars($urlForPage($page + 1), ENT_QUOTES, 'UTF-8') ?>">Suivant</a><?php endif; ?>
            </nav>
        </main>
    </div>
</body>
</html>
