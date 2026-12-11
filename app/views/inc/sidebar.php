<?php
$role = (int) ($_SESSION['user']['idRole'] ?? 0);
$isClient = $role === 2;
$produitsUrl = $isClient ? '/client/produits' : '/produits';
$currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: '';
$isClientsPage = strpos($currentPath, '/admin/clients') === 0;
$isEmailChangesPage = strpos($currentPath, '/admin/emails') === 0;
$isAuditPage = strpos($currentPath, '/admin/journal') === 0;
$isCommandesPage = strpos($currentPath, '/admin/paniers') === 0;
$isClientCommandesPage = strpos($currentPath, '/client/commandes') === 0;
$isProduitsPage = $isClient
    ? strpos($currentPath, '/client/produits') === 0
    : (strpos($currentPath, '/produits') === 0 || $currentPath === '/recherche');
$isPanierPage = strpos($currentPath, '/client/panier') === 0;
$isDashboardPage = strpos($currentPath, '/dashboard') === 0;
$isStatsPage = $currentPath === '/statistiques';
$isTrashPage = $currentPath === '/admin/corbeille';
$isProfilePage = $currentPath === '/profile';
$offlineFormsNonce = \Flight::app()->get('csp_nonce');
$userName = trim((string) ($_SESSION['user']['nom'] ?? ''));
$userName = $userName !== '' ? $userName : 'Utilisateur';
$panierCount = 0;
if ($isClient && !empty($_SESSION['panier_temp']) && is_array($_SESSION['panier_temp'])) {
    foreach ($_SESSION['panier_temp'] as $item) {
        $panierCount += max(0, (int) ($item['qte'] ?? 0));
    }
}
?>
<aside class="admin-sidebar" aria-label="Navigation principale">
    <link rel="stylesheet" href="/css/offline-forms.css">
    <script src="/js/offline-forms.js" defer nonce="<?= htmlspecialchars((string) $offlineFormsNonce, ENT_QUOTES, 'UTF-8') ?>"></script>
    <a class="admin-brand" href="<?= $produitsUrl ?>">
        <span class="admin-brand-mark" aria-hidden="true">V</span>
        <span class="admin-brand-copy">
            <span class="admin-brand-name">VENTE</span>
            <span class="admin-brand-caption"><?= htmlspecialchars(t('nav.brand_caption'), ENT_QUOTES, 'UTF-8') ?></span>
        </span>
    </a>

    <nav class="admin-nav">
        <p class="admin-nav-heading"><?= htmlspecialchars(t('nav.menu'), ENT_QUOTES, 'UTF-8') ?></p>
        <a class="admin-nav-link" href="<?= $produitsUrl ?>" <?= $isProduitsPage ? 'aria-current="page"' : '' ?>>
            <span><?= htmlspecialchars(t('nav.products'), ENT_QUOTES, 'UTF-8') ?></span>
        </a>

        <?php if ($role === 1): ?>
            <a class="admin-nav-link" href="/dashboard" <?= $isDashboardPage ? 'aria-current="page"' : '' ?>>
                <span><?= htmlspecialchars(t('nav.dashboard'), ENT_QUOTES, 'UTF-8') ?></span>
            </a>
            <a class="admin-nav-link" href="/admin/clients" <?= $isClientsPage ? 'aria-current="page"' : '' ?>>
                <span><?= htmlspecialchars(t('nav.clients'), ENT_QUOTES, 'UTF-8') ?></span>
            </a>
            <a class="admin-nav-link" href="/admin/emails" <?= $isEmailChangesPage ? 'aria-current="page"' : '' ?>>
                <span><?= htmlspecialchars(t('nav.email_requests'), ENT_QUOTES, 'UTF-8') ?></span>
            </a>
            <a class="admin-nav-link" href="/admin/journal" <?= $isAuditPage ? 'aria-current="page"' : '' ?>>
                <span><?= htmlspecialchars(t('nav.audit_log'), ENT_QUOTES, 'UTF-8') ?></span>
            </a>
            <a class="admin-nav-link" href="/admin/paniers" <?= $isCommandesPage ? 'aria-current="page"' : '' ?>>
                <span><?= htmlspecialchars(t('nav.orders'), ENT_QUOTES, 'UTF-8') ?></span>
            </a>
            <a class="admin-nav-link" href="/admin/corbeille" <?= $isTrashPage ? 'aria-current="page"' : '' ?>>
                <span><?= htmlspecialchars(t('nav.trash'), ENT_QUOTES, 'UTF-8') ?></span>
            </a>
        <?php endif; ?>

        <?php if ($role === 1 || $role === 3): ?>
            <a class="admin-nav-link" href="/statistiques" <?= $isStatsPage ? 'aria-current="page"' : '' ?>>
                <span><?= htmlspecialchars(t('nav.statistics'), ENT_QUOTES, 'UTF-8') ?></span>
            </a>
        <?php endif; ?>

        <?php if ($isClient): ?>
            <a class="admin-nav-link" href="/client/commandes" <?= $isClientCommandesPage ? 'aria-current="page"' : '' ?>>
                <span><?= htmlspecialchars(t('nav.my_orders'), ENT_QUOTES, 'UTF-8') ?></span>
            </a>
            <a class="admin-nav-link" href="/client/panier" <?= $isPanierPage ? 'aria-current="page"' : '' ?>>
                <span><?= htmlspecialchars(t('nav.cart'), ENT_QUOTES, 'UTF-8') ?></span>
                <?php if ($panierCount > 0): ?>
                    <span class="admin-nav-badge"><?= (int) $panierCount ?></span>
                <?php endif; ?>
            </a>
        <?php endif; ?>
    </nav>
    <div class="admin-sidebar-footer">
        <a class="admin-user-link" href="/profile" <?= $isProfilePage ? 'aria-current="page"' : '' ?>>
            <span class="admin-user-avatar" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none">
                    <path d="M20 21a8 8 0 0 0-16 0M12 13a5 5 0 1 0 0-10 5 5 0 0 0 0 10Z" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </span>
            <span class="admin-user-info">
                <span class="admin-user-name"><?= htmlspecialchars($userName, ENT_QUOTES, 'UTF-8') ?></span>
                <span class="admin-user-caption"><?= htmlspecialchars(t('nav.my_account'), ENT_QUOTES, 'UTF-8') ?></span>
            </span>
        </a>
        <form action="/logout" method="POST" class="admin-logout-form">
            <button type="submit" class="admin-nav-link admin-logout-button">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M10 17l5-5-5-5m5 5H3m9-9h5a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <span><?= htmlspecialchars(t('nav.logout'), ENT_QUOTES, 'UTF-8') ?></span>
            </button>
        </form>
    </div>
</aside>
