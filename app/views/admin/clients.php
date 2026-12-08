<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clients - Vente</title>
    <link rel="stylesheet" href="/css/admin.css">
</head>
<body>
    <div class="admin-shell">
        <?php require __DIR__ . '/../inc/sidebar.php'; ?>

        <main class="admin-content">
            <p class="admin-eyebrow">ADMINISTRATION / CLIENTS</p>
            <h1>Clients</h1>

            <?php if (empty($clients)): ?>
                <p>Aucun client trouvé.</p>
            <?php else: ?>
                <div class="cart-table-wrapper">
                    <table class="cart-table">
                        <thead>
                            <tr>
                                <th scope="col">Client</th>
                                <th scope="col">Email</th>
                                <th scope="col">Paniers</th>
                                <th scope="col">Détail</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($clients as $client): ?>
                                <tr>
                                    <td><?= htmlspecialchars($client['nom'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($client['email'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= (int) ($client['nombre_paniers'] ?? 0) ?></td>
                                    <td>
                                        <a class="admin-button admin-button-primary" href="/admin/paniers?idUtilisateur=<?= (int) $client['id'] ?>">
                                            Voir les paniers
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>
