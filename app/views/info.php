<!DOCTYPE html>
<html lang="<?= htmlspecialchars(app_language(), ENT_QUOTES, 'UTF-8') ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars(t('profile.title'), ENT_QUOTES, 'UTF-8') ?> - Vente</title>
    <link rel="stylesheet" href="/css/admin.css">
</head>
<body>
    <div class="admin-shell">
        <?php require __DIR__ . '/inc/sidebar.php'; ?>

        <main class="admin-content">
            <p class="admin-eyebrow"><?= htmlspecialchars(t('profile.eyebrow'), ENT_QUOTES, 'UTF-8') ?></p>
            <h1><?= htmlspecialchars(t('profile.title'), ENT_QUOTES, 'UTF-8') ?></h1>

            <?php if (!empty($flash)): ?>
                <p class="<?= $flash['type'] === 'error' ? 'form-error' : 'form-success' ?>" role="status">
                    <?= htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8') ?>
                </p>
            <?php endif; ?>

            <?php if (empty($user)): ?>
                <p class="form-error" role="alert"><?= htmlspecialchars(t('profile.profile_missing'), ENT_QUOTES, 'UTF-8') ?></p>
            <?php else: ?>
                <section class="profile-section">
                    <h2><?= htmlspecialchars(t('profile.personal'), ENT_QUOTES, 'UTF-8') ?></h2>
                    <p><?= htmlspecialchars(t('profile.active_email'), ENT_QUOTES, 'UTF-8') ?> <?= htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8') ?></p>
                    <?php if (!empty($pendingEmail)): ?>
                        <p role="status">
                            <?= htmlspecialchars($pendingEmail['email'], ENT_QUOTES, 'UTF-8') ?> —
                            <?= htmlspecialchars($pendingEmail['etatLibelle'], ENT_QUOTES, 'UTF-8') ?>.
                        </p>
                        <?php if ($pendingEmail['etat'] === 'attente_confirmation'): ?>
                            <form method="post" action="/profile/email-renvoi">
                                <button class="admin-button" type="submit"><?= htmlspecialchars(t('profile.resend_verification'), ENT_QUOTES, 'UTF-8') ?></button>
                            </form>
                        <?php endif; ?>
                    <?php endif; ?>
                    <form class="product-form" method="post" action="/profile">
                        <label>
                            <?= htmlspecialchars(t('profile.name'), ENT_QUOTES, 'UTF-8') ?>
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
                            <?= htmlspecialchars(t('profile.email'), ENT_QUOTES, 'UTF-8') ?>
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
                            <?= htmlspecialchars(t('profile.role'), ENT_QUOTES, 'UTF-8') ?>
                            <input type="text" value="<?= htmlspecialchars($user['role'] ?? '', ENT_QUOTES, 'UTF-8') ?>" disabled>
                        </label>

                        <button class="admin-button admin-button-primary" type="submit"><?= htmlspecialchars(t('profile.save'), ENT_QUOTES, 'UTF-8') ?></button>
                    </form>
                    <p><?= htmlspecialchars(t('profile.email_note'), ENT_QUOTES, 'UTF-8') ?></p>
                </section>

                <section class="profile-section">
                    <h2><?= htmlspecialchars(t('profile.preferences_title'), ENT_QUOTES, 'UTF-8') ?></h2>
                    <form class="product-form" method="post" action="/profile/preferences">
                        <label>
                            <?= htmlspecialchars(t('profile.language'), ENT_QUOTES, 'UTF-8') ?>
                            <select name="language" required>
                                <option value="fr" <?= $preferences['language'] === 'fr' ? 'selected' : '' ?>><?= htmlspecialchars(t('language.fr'), ENT_QUOTES, 'UTF-8') ?></option>
                                <option value="en" <?= $preferences['language'] === 'en' ? 'selected' : '' ?>><?= htmlspecialchars(t('language.en'), ENT_QUOTES, 'UTF-8') ?></option>
                            </select>
                        </label>

                        <label>
                            <?= htmlspecialchars(t('profile.notifications'), ENT_QUOTES, 'UTF-8') ?>
                            <select name="notifications_enabled" required>
                                <option value="1" <?= (int) $preferences['notifications_enabled'] === 1 ? 'selected' : '' ?>><?= htmlspecialchars(t('profile.notifications_enabled'), ENT_QUOTES, 'UTF-8') ?></option>
                                <option value="0" <?= (int) $preferences['notifications_enabled'] === 0 ? 'selected' : '' ?>><?= htmlspecialchars(t('profile.notifications_disabled'), ENT_QUOTES, 'UTF-8') ?></option>
                            </select>
                        </label>
                        <p><?= htmlspecialchars(t('profile.dashboard_notifications'), ENT_QUOTES, 'UTF-8') ?></p>
                        <button class="admin-button admin-button-primary" type="submit"><?= htmlspecialchars(t('profile.save_preferences'), ENT_QUOTES, 'UTF-8') ?></button>
                    </form>
                </section>

                <section class="profile-section">
                    <h2><?= htmlspecialchars(t('profile.password_title'), ENT_QUOTES, 'UTF-8') ?></h2>
                    <form class="product-form" method="post" action="/profile/password">
                        <label>
                            <?= htmlspecialchars(t('profile.current_password'), ENT_QUOTES, 'UTF-8') ?>
                            <input type="password" name="current_password" autocomplete="current-password" required>
                        </label>
                        <?php if (!empty($passwordErrors['current_password'])): ?>
                            <p class="form-error" role="alert"><?= htmlspecialchars($passwordErrors['current_password'], ENT_QUOTES, 'UTF-8') ?></p>
                        <?php endif; ?>

                        <label>
                            <?= htmlspecialchars(t('profile.new_password'), ENT_QUOTES, 'UTF-8') ?>
                            <input type="password" name="new_password" autocomplete="new-password" minlength="8" required>
                        </label>
                        <?php if (!empty($passwordErrors['new_password'])): ?>
                            <p class="form-error" role="alert"><?= htmlspecialchars($passwordErrors['new_password'], ENT_QUOTES, 'UTF-8') ?></p>
                        <?php endif; ?>

                        <label>
                            <?= htmlspecialchars(t('profile.confirm_password'), ENT_QUOTES, 'UTF-8') ?>
                            <input type="password" name="confirm_password" autocomplete="new-password" minlength="8" required>
                        </label>
                        <?php if (!empty($passwordErrors['confirm_password'])): ?>
                            <p class="form-error" role="alert"><?= htmlspecialchars($passwordErrors['confirm_password'], ENT_QUOTES, 'UTF-8') ?></p>
                        <?php endif; ?>

                        <button class="admin-button admin-button-primary" type="submit"><?= htmlspecialchars(t('profile.change_password'), ENT_QUOTES, 'UTF-8') ?></button>
                    </form>
                </section>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>
