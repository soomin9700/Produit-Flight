<?php
$role = (int) ($_SESSION['user']['idRole'] ?? 0);
$isClient = $role === 2;
$produitsUrl = $isClient ? '/client/produits' : '/produits';
$currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: '';
$isClientsPage = strpos($currentPath, '/admin/clients') === 0;
$isCommandesPage = strpos($currentPath, '/admin/paniers') === 0;
$isProduitsPage = $isClient
    ? strpos($currentPath, '/client/produits') === 0
    : (strpos($currentPath, '/produits') === 0 || $currentPath === '/recherche');
$isPanierPage = strpos($currentPath, '/client/panier') === 0;
$isDashboardPage = strpos($currentPath, '/dashboard') === 0;
$isStatsPage = $currentPath === '/statistiques';
$panierCount = 0;
if ($isClient && !empty($_SESSION['panier_temp']) && is_array($_SESSION['panier_temp'])) {
    foreach ($_SESSION['panier_temp'] as $item) {
        $panierCount += max(0, (int) ($item['qte'] ?? 0));
    }
}
?>
<aside class="admin-sidebar" aria-label="Navigation principale">
    <a class="admin-brand" href="<?= $produitsUrl ?>">VENTE</a>

    <nav class="admin-nav">
        <a class="admin-nav-link" href="<?= $produitsUrl ?>" <?= $isProduitsPage ? 'aria-current="page"' : '' ?>>
            <span class="admin-nav-marker" aria-hidden="true"></span>
            <span>Produits</span>
        </a>

        <?php if ($role === 1): ?>
            <a class="admin-nav-link" href="/dashboard" <?= $isDashboardPage ? 'aria-current="page"' : '' ?>>
                <span class="admin-nav-marker" aria-hidden="true"></span>
                <span>Tableau de bord</span>
            </a>
            <a class="admin-nav-link" href="/admin/clients" <?= $isClientsPage ? 'aria-current="page"' : '' ?>>
                <span class="admin-nav-marker" aria-hidden="true"></span>
                <span>Clients</span>
            </a>
            <a class="admin-nav-link" href="/admin/paniers" <?= $isCommandesPage ? 'aria-current="page"' : '' ?>>
                <span class="admin-nav-marker" aria-hidden="true"></span>
                <span>Commandes</span>
            </a>
        <?php endif; ?>

        <?php if ($role === 1 || $role === 3): ?>
            <a class="admin-nav-link" href="/statistiques" <?= $isStatsPage ? 'aria-current="page"' : '' ?>>
                <span class="admin-nav-marker" aria-hidden="true"></span>
                <span>Statistiques</span>
            </a>
        <?php endif; ?>

        <?php if ($isClient): ?>
            <a class="admin-nav-link" href="/client/panier" <?= $isPanierPage ? 'aria-current="page"' : '' ?>>
                <span class="admin-nav-marker" aria-hidden="true"></span>
                <span>Panier</span>
                <?php if ($panierCount > 0): ?>
                    <span class="admin-nav-badge"><?= (int) $panierCount ?></span>
                <?php endif; ?>
            </a>
        <?php endif; ?>

        <a class="admin-nav-link" href="/profile" >
            <span class="admin-nav-marker" aria-hidden="true"></span>
            <span>Mon profil</span>
        </a>

        <form action="/logout" method="POST" class="admin-logout-form">
            <button type="submit" class="admin-nav-link admin-logout-button">
                <span class="admin-nav-marker" aria-hidden="true"></span>
                <span>Déconnexion</span>
            </button>
        </form>
    </nav>
</aside>