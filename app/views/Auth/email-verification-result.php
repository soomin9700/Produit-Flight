<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmation de l’adresse e-mail</title>
    <link rel="stylesheet" href="/css/login.css">
</head>
<body>
    <main class="login-container"><section class="login-box">
        <?php if (!empty($success)): ?>
            <h1 class="login-title">Adresse confirmée</h1>
            <p>Votre nouvelle adresse e-mail est maintenant active.</p>
        <?php else: ?>
            <h1 class="login-title">Lien invalide ou expiré</h1>
            <p>Demandez à l’administrateur de renvoyer un lien de confirmation.</p>
        <?php endif; ?>
        <p><a href="/login">Retour à la connexion</a></p>
    </section></main>
</body>
</html>
