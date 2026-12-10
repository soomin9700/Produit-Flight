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

        <main class="admin-content cart-page">
            <p class="admin-eyebrow">ESPACE CLIENT / PANIER</p>
            <header class="cart-page-heading">
                <h1>Mon panier</h1>
                <p>Retrouvez vos articles et finalisez votre commande en toute simplicité.</p>
            </header>

            <?php if (!empty($flash)): ?>
                <p class="cart-message <?= $flash['type'] === 'error' ? 'cart-message-error' : 'cart-message-success' ?>" role="alert">
                    <?= htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8') ?>
                </p>
            <?php endif; ?>

            <?php if (empty($items)): ?>
                <section class="cart-empty-state">
                    <span class="cart-empty-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none">
                            <path d="M3 4h2l2.2 11.1a2 2 0 0 0 2 1.6h8.6a2 2 0 0 0 1.9-1.4L22 9H6M10 21h.01M18 21h.01" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                    <h2>Votre panier est encore vide</h2>
                    <p>Parcourez la boutique et ajoutez les articles qui vous plaisent.</p>
                    <a class="admin-button admin-button-primary" href="/client/produits">Découvrir les produits</a>
                </section>
            <?php else: ?>
                <div class="cart-layout">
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
                                        <td class="cart-product-name"><?= htmlspecialchars($item['libelle'], ENT_QUOTES, 'UTF-8') ?></td>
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
                                        <td class="cart-line-total"><?= number_format((float) $item['montant'], 0, ',', ' ') ?> Ar</td>
                                        <td>
                                            <form action="/client/panier/supprimer" method="POST">
                                                <input type="hidden" name="idProduit" value="<?= (int) $item['idProduit'] ?>">
                                                <button type="submit" class="admin-button cart-remove-button">Retirer</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <aside class="cart-summary" aria-labelledby="cart-summary-title">
                        <p class="admin-eyebrow">VOTRE COMMANDE</p>
                        <h2 id="cart-summary-title">Résumé du panier</h2>
                        <p class="cart-summary-count"><?= count($items) ?> article<?= count($items) > 1 ? 's' : '' ?></p>
                        <div class="cart-summary-total">
                            <span>Total à payer</span>
                            <strong><?= number_format((float) $total, 0, ',', ' ') ?> Ar</strong>
                        </div>
                        <form action="/client/panier/valider" method="POST">
                            <button type="submit" class="admin-button admin-button-primary cart-checkout-button">Valider le panier</button>
                        </form>
                        <a class="cart-continue-link" href="/client/produits">Continuer mes achats</a>
                    </aside>
                </div>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>
