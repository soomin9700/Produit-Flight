<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon panier - Vente</title>
    <link rel="stylesheet" href="/css/admin.css">
</head>
<body>
    <div class="admin-shell">
        <?php require __DIR__ . '/../inc/sidebar.php'; ?>

        <main class="admin-content">
            <p class="admin-eyebrow">ESPACE CLIENT / PANIER</p>
            <h1>Mon panier</h1>

            <?php if (!empty($flash)): ?>
                <p class="cart-message <?= $flash['type'] === 'error' ? 'cart-message-error' : 'cart-message-success' ?>" role="alert">
                    <?= htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8') ?>
                </p>
            <?php endif; ?>

            <?php if (empty($items)): ?>
                <p>Votre panier est vide.</p>
                <a class="admin-button admin-button-primary" href="/client/produits">Voir les produits</a>
            <?php else: ?>
                <div class="cart-table-wrapper">
                    <table class="cart-table">
                        <thead>
                            <tr>
                                <th scope="col">Produit</th>
                                <th scope="col">Prix unitaire</th>
                                <th scope="col">Quantité</th>
                                <th scope="col">Montant</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($items as $item): ?>
                                <tr>
                                    <td><?= htmlspecialchars($item['libelle'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= number_format((float) $item['PU'], 0, ',', ' ') ?> Ar</td>
                                    <td>
                                        <div class="cart-quantity">
                                            <form action="/client/panier/decrementer" method="POST">
                                                <input type="hidden" name="idProduit" value="<?= (int) $item['idProduit'] ?>">
                                                <button type="submit" class="cart-quantity-button" aria-label="Diminuer la quantité de <?= htmlspecialchars($item['libelle'], ENT_QUOTES, 'UTF-8') ?>" title="Diminuer (retire le produit à zéro)">-</button>
                                            </form>

                                            <span class="cart-quantity-value"><?= (int) $item['qte'] ?></span>

                                            <form action="/client/panier/incrementer" method="POST">
                                                <input type="hidden" name="idProduit" value="<?= (int) $item['idProduit'] ?>">
                                                <button type="submit" class="cart-quantity-button" aria-label="Augmenter la quantité de <?= htmlspecialchars($item['libelle'], ENT_QUOTES, 'UTF-8') ?>" title="Augmenter">+</button>
                                            </form>
                                        </div>
                                    </td>
                                    <td><?= number_format((float) $item['montant'], 0, ',', ' ') ?> Ar</td>
                                    <td>
                                        <form action="/client/panier/supprimer" method="POST">
                                            <input type="hidden" name="idProduit" value="<?= (int) $item['idProduit'] ?>">
                                            <button type="submit" class="admin-button cart-remove-button">Retirer</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="3" scope="row">Montant total</th>
                                <td colspan="2" class="cart-total"><?= number_format((float) $total, 0, ',', ' ') ?> Ar</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div class="cart-actions">
                    <a class="admin-button" href="/client/produits">Continuer mes achats</a>

                    <form action="/client/panier/valider" method="POST">
                        <button type="submit" class="admin-button admin-button-primary">Valider le panier</button>
                    </form>
                </div>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>
