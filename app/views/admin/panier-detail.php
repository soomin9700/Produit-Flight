<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Commande #<?= (int) $panier['id'] ?> - Vente</title>
    <link rel="stylesheet" href="/css/admin.css">
</head>
<body>
    <div class="admin-shell">
        <?php require __DIR__ . '/../inc/sidebar.php'; ?>

        <main class="admin-content">
            <p class="admin-eyebrow">ADMINISTRATION / COMMANDES</p>
            <div class="admin-page-header">
                <h1>Commande #<?= (int) $panier['id'] ?></h1>
                <a class="admin-button" href="/admin/paniers">Retour aux commandes</a>
            </div>

            <p>
                Client : <?= htmlspecialchars($panier['utilisateur_nom'], ENT_QUOTES, 'UTF-8') ?>
                <span aria-hidden="true"> · </span>
                Date : <?= htmlspecialchars($panier['daty'], ENT_QUOTES, 'UTF-8') ?>
            </p>

            <?php if (empty($produits)): ?>
                <p>Cette commande ne contient aucun produit.</p>
            <?php else: ?>
                <?php $total = 0; ?>
                <div class="cart-table-wrapper">
                    <table class="cart-table">
                        <thead>
                            <tr>
                                <th scope="col">Produit</th>
                                <th scope="col">Prix unitaire</th>
                                <th scope="col">Quantité</th>
                                <th scope="col">Montant</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($produits as $produit): ?>
                                <?php $montant = (float) $produit['PU'] * (int) $produit['qte']; ?>
                                <?php $total += $montant; ?>
                                <tr>
                                    <td><?= htmlspecialchars($produit['produit_libelle'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= number_format((float) $produit['PU'], 0, ',', ' ') ?> Ar</td>
                                    <td><?= (int) $produit['qte'] ?></td>
                                    <td><?= number_format($montant, 0, ',', ' ') ?> Ar</td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="3" scope="row">Montant total</th>
                                <td class="cart-total"><?= number_format($total, 0, ',', ' ') ?> Ar</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>
