<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="/css/login.css">
    <link rel="stylesheet" href="/css/offline-forms.css">
    <script src="/js/offline-forms.js" defer nonce="<?= htmlspecialchars((string) \Flight::app()->get('csp_nonce'), ENT_QUOTES, 'UTF-8') ?>"></script>
</head>
<body>
    <main class="login-container"><section class="login-box">
        <h1 class="login-title">Nouveau mot de passe</h1>
        <?php if (!empty($message)): ?>
            <p class="alert" role="status"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
            <p><a href="/login">Se connecter</a></p>
        <?php elseif (empty($valid)): ?>
            <?php if (!empty($error)): ?><p class="alert alert-error" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?>
            <p>Ce lien est invalide, expiré ou déjà utilisé. <a href="/mot-de-passe-oublie">Demander un nouveau lien</a>.</p>
        <?php else: ?>
            <?php if (!empty($error)): ?><p class="alert alert-error" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?>
            <form action="/reinitialiser-mot-de-passe" method="post">
                <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf, ENT_QUOTES, 'UTF-8') ?>">
                <input type="hidden" name="token" value="<?= htmlspecialchars($token, ENT_QUOTES, 'UTF-8') ?>">
                <div class="form-group"><label for="password">Nouveau mot de passe (8 caractères minimum)</label>
                    <input type="password" id="password" name="password" autocomplete="new-password" minlength="8" required></div>
                <div class="form-group"><label for="password_confirmation">Confirmer le mot de passe</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password" minlength="8" required></div>
                <button type="submit" class="login-btn">Modifier le mot de passe</button>
            </form>
        <?php endif; ?>
    </section></main>
</body>
</html>
