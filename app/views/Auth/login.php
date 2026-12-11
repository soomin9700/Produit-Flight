<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vente - Connexion</title>
    <link rel="stylesheet" href="/css/login.css">
    <link rel="stylesheet" href="/css/offline-forms.css">
    <script src="/js/offline-forms.js" defer nonce="<?= htmlspecialchars((string) \Flight::app()->get('csp_nonce'), ENT_QUOTES, 'UTF-8') ?>"></script>
</head>
<body>
    <div class="login-container">
        <div class="login-box">
            <h1 class="login-title">Vente</h1>
            <p class="login-subtitle">Connectez-vous à votre compte</p>

            <?php if (!empty($error)): ?>
                <p class="alert alert-error" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>
            
            <form id="loginForm" action="/login" method="post" novalidate>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" value="<?= htmlspecialchars($email ?? '', ENT_QUOTES, 'UTF-8') ?>" id="email" name="email" placeholder="votre@email.com" autocomplete="username" required>
                    <span class="error-message" id="emailError"></span>
                </div>
                
                <div class="form-group">
                    <label for="password">Mot de passe</label>
                    <input type="password" id="password" name="password" placeholder="Votre mot de passe" autocomplete="current-password" required>
                    <span class="error-message" id="passwordError"></span>
                </div>
                
                <div class="form-options">
                    <label class="checkbox-container">
                        <input type="checkbox" id="remember" name="remember">
                        <span class="checkmark"></span>
                        Se souvenir de moi
                    </label>
                    <a href="/mot-de-passe-oublie" class="forgot-password">Mot de passe oublié ?</a>
                </div>
                
                <button type="submit" class="login-btn">Se connecter</button>
                
                <div class="signup-link">
                    <p>Pas encore de compte ? <a href="/register">Créer un compte</a></p>
                </div>
            </form>
        </div>
    </div>
    
    <!-- <script src="/js/login.js"></script> -->
</body>
</html>
