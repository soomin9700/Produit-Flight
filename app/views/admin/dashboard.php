<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>

    <!-- Importation de Chart.js (UMD local, expose la variable globale Chart) -->
    <script src="/js/chart.umd.min.js" nonce="<?= htmlspecialchars($nonce, ENT_QUOTES, 'UTF-8') ?>">
    </script>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 30px;
        }

        h1 {
            text-align: center;
        }

        .container {
            max-width: 900px;
            margin: auto;
        }

        .graph {
            background: white;
            padding: 20px;
            margin-bottom: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .graph canvas {
            max-height: 350px;
        }
    </style>
</head>

<body>

    <div class="container">

        <h1>Tableau de bord - Mini Shop</h1>

        <div class="graph">
            <h2>Nombre de paniers par jour de la semaine</h2>
            <canvas id="statDayChart"></canvas>
        </div>

        <!-- GRAPHIQUE 1 : Ventes par mois -->
        <div class="graph">
            <h2>Chiffre d'affaires par mois</h2>
            <canvas id="statVenteMoisChart"></canvas>
        </div>

        <!-- GRAPHIQUE 2 : Produits vendus -->
        <div class="graph">
            <h2>Quantité vendue produit</h2>
            <canvas id="prodStatChart"></canvas>
        </div>

        <!-- GRAPHIQUE 3 : Répartition par catégorie
        <div class="graph">
            <h2>Ventes par catégorie</h2>
            <canvas id="categoriesChart"></canvas>
        </div> -->

    </div>

    <script nonce="<?= htmlspecialchars($nonce, ENT_QUOTES, 'UTF-8') ?>">
        const statDay = <?= json_encode(
            $statDay,
            JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP
        ) ?>;
        const statVenteMois = <?= json_encode(
            $statVenteMois,
            JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP
        ) ?>;

        const prodStat = <?= json_encode(
            $prodStat,
            JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP
        ) ?>;
    </script>
    <script src="/js/dash.js" nonce="<?= htmlspecialchars($nonce, ENT_QUOTES, 'UTF-8') ?>">
    </script>

</body>

</html>