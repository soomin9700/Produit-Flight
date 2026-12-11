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
        <h1 class="login-title">Mot de passe oublié</h1>
        <p class="login-subtitle">Indiquez l’adresse e-mail associée à votre compte.</p>
        <?php if (!empty($message)): ?><p class="alert" role="status"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?>
        <form action="/mot-de-passe-oublie" method="post">
            <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf, ENT_QUOTES, 'UTF-8') ?>">
            <div class="form-group"><label for="email">Email</label>
                <input type="email" id="email" name="email" autocomplete="email" required></div>
            <button type="submit" class="login-btn">Recevoir un lien</button>
        </form>
        <p><a href="/login">Retour à la connexion</a></p>
    </section></main>
</body>
</html>
