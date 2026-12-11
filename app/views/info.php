<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon profil - Vente</title>
    <link rel="stylesheet" href="/css/admin.css">
</head>
<body>
    <div class="admin-shell">
        <?php require __DIR__ . '/inc/sidebar.php'; ?>

        <main class="admin-content">
            <p class="admin-eyebrow">COMPTE</p>
            <h1>Mon profil</h1>

            <?php if (!empty($flash)): ?>
                <p class="<?= $flash['type'] === 'error' ? 'form-error' : 'form-success' ?>" role="status">
                    <?= htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8') ?>
                </p>
            <?php endif; ?>

            <?php if (empty($user)): ?>
                <p class="form-error" role="alert">Impossible de trouver votre profil. Veuillez vous reconnecter.</p>
            <?php else: ?>
                <section class="profile-section">
                    <h2>Informations personnelles</h2>
                    <p>Adresse active : <?= htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8') ?></p>
                    <?php if (!empty($pendingEmail)): ?>
                        <p role="status">
                            <?= htmlspecialchars($pendingEmail['email'], ENT_QUOTES, 'UTF-8') ?> —
                            <?= htmlspecialchars($pendingEmail['etatLibelle'], ENT_QUOTES, 'UTF-8') ?>.
                        </p>
                        <?php if ($pendingEmail['etat'] === 'attente_confirmation'): ?>
                            <form method="post" action="/profile/email-renvoi">
                                <button class="admin-button" type="submit">Renvoyer le lien de confirmation</button>
                            </form>
                        <?php endif; ?>
                    <?php endif; ?>
                    <form class="product-form" method="post" action="/profile">
                        <label>
                            Nom
                            <input
                                type="text"
                                name="nom"
                                autocomplete="name"
                                required
                                value="<?= htmlspecialchars($values['nom'] ?? $user['nom'], ENT_QUOTES, 'UTF-8') ?>"
                            >
                        </label>
                        <?php if (!empty($profileErrors['nom'])): ?>
                            <p class="form-error" role="alert"><?= htmlspecialchars($profileErrors['nom'], ENT_QUOTES, 'UTF-8') ?></p>
                        <?php endif; ?>

                        <label>
                            Adresse e-mail
                            <input
                                type="email"
                                name="email"
                                autocomplete="email"
                                required
                                value="<?= htmlspecialchars($values['email'] ?? $user['email'], ENT_QUOTES, 'UTF-8') ?>"
                            >
                        </label>
                        <?php if (!empty($profileErrors['email'])): ?>
                            <p class="form-error" role="alert"><?= htmlspecialchars($profileErrors['email'], ENT_QUOTES, 'UTF-8') ?></p>
                        <?php endif; ?>

                        <label>
                            Rôle
                            <input type="text" value="<?= htmlspecialchars($user['role'] ?? '', ENT_QUOTES, 'UTF-8') ?>" disabled>
                        </label>

                        <button class="admin-button admin-button-primary" type="submit">Enregistrer les modifications</button>
                    </form>
                    <p>Un changement d’adresse reste en attente de l’approbation d’un administrateur, puis de la confirmation du lien envoyé à la nouvelle adresse. L’adresse active reste inchangée jusque-là.</p>
                </section>

                <section class="profile-section">
                    <h2>Modifier le mot de passe</h2>
                    <form class="product-form" method="post" action="/profile/password">
                        <label>
                            Mot de passe actuel
                            <input type="password" name="current_password" autocomplete="current-password" required>
                        </label>
                        <?php if (!empty($passwordErrors['current_password'])): ?>
                            <p class="form-error" role="alert"><?= htmlspecialchars($passwordErrors['current_password'], ENT_QUOTES, 'UTF-8') ?></p>
                        <?php endif; ?>

                        <label>
                            Nouveau mot de passe (8 caractères minimum)
                            <input type="password" name="new_password" autocomplete="new-password" minlength="8" required>
                        </label>
                        <?php if (!empty($passwordErrors['new_password'])): ?>
                            <p class="form-error" role="alert"><?= htmlspecialchars($passwordErrors['new_password'], ENT_QUOTES, 'UTF-8') ?></p>
                        <?php endif; ?>

                        <label>
                            Confirmer le nouveau mot de passe
                            <input type="password" name="confirm_password" autocomplete="new-password" minlength="8" required>
                        </label>
                        <?php if (!empty($passwordErrors['confirm_password'])): ?>
                            <p class="form-error" role="alert"><?= htmlspecialchars($passwordErrors['confirm_password'], ENT_QUOTES, 'UTF-8') ?></p>
                        <?php endif; ?>

                        <button class="admin-button admin-button-primary" type="submit">Modifier le mot de passe</button>
                    </form>
                </section>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>
