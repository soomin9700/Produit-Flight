<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Demandes de changement d’e-mail</title>
    <link rel="stylesheet" href="/css/admin.css">
</head>
<body>
    <div class="admin-shell">
        <?php require __DIR__ . '/../inc/sidebar.php'; ?>
        <main class="admin-content">
            <p class="admin-eyebrow">ADMINISTRATION / COMPTES</p>
            <h1>Demandes de changement d’e-mail</h1>
            <?php if (!empty($_SESSION['email_change_flash'])): ?>
                <p role="status"><?= htmlspecialchars($_SESSION['email_change_flash'], ENT_QUOTES, 'UTF-8') ?></p>
                <?php unset($_SESSION['email_change_flash']); ?>
            <?php endif; ?>
            <?php if (empty($requests)): ?>
                <p>Aucune demande en attente.</p>
            <?php else: ?>
                <div class="cart-table-wrapper"><table class="cart-table">
                    <thead><tr><th>Utilisateur</th><th>Adresse actuelle</th><th>Nouvelle adresse</th><th>Demandée le</th><th>Décision</th></tr></thead>
                    <tbody><?php foreach ($requests as $request): ?>
                        <tr>
                            <td><?= htmlspecialchars($request['nom'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($request['emailActuel'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($request['email'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($request['dateCreation'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td>
                                <form method="post" action="/admin/emails/<?= (int) $request['id'] ?>/valider" style="display:inline">
                                    <button class="admin-button admin-button-primary" type="submit">Approuver</button>
                                </form>
                                <form method="post" action="/admin/emails/<?= (int) $request['id'] ?>/refuser" style="display:inline">
                                    <button class="admin-button" type="submit">Refuser</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?></tbody>
                </table></div>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>
