<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statistiques - Vente</title>
    <link rel="stylesheet" href="/css/admin.css">
    <script src="/js/chart.umd.min.js" nonce="<?= htmlspecialchars($nonce, ENT_QUOTES, 'UTF-8') ?>"></script>
</head>
<body>
    <div class="admin-shell">
        <?php require __DIR__ . '/../inc/sidebar.php'; ?>

        <main class="admin-content statistics-content">
            <p class="admin-eyebrow">ANALYSE</p>
            <h1>Statistiques</h1>

            <section class="statistics-graph">
                <h2>Nombre de commandes par jour de la semaine</h2>
                <canvas id="statDayChart"></canvas>
            </section>
            <section class="statistics-graph">
                <h2>Chiffre d’affaires par mois</h2>
                <canvas id="statVenteMoisChart"></canvas>
            </section>
            <section class="statistics-graph">
                <h2>Quantité vendue par produit</h2>
                <canvas id="prodStatChart"></canvas>
            </section>
        </main>
    </div>

    <script nonce="<?= htmlspecialchars($nonce, ENT_QUOTES, 'UTF-8') ?>">
        const statDay = <?= json_encode($statDay, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
        const statVenteMois = <?= json_encode($statVenteMois, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
        const prodStat = <?= json_encode($prodStat, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
    </script>
    <script src="/js/dash.js" nonce="<?= htmlspecialchars($nonce, ENT_QUOTES, 'UTF-8') ?>"></script>
</body>
</html>
