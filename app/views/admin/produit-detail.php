<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$imageUrl = !empty($produit['img']) ? '/' . ltrim($produit['img'], '/') : '/images/objets/default.png';
$userRole = (int) ($_SESSION['user']['idRole'] ?? 0);
$canManageProducts = in_array($userRole, [1, 3], true);
$isClient = $userRole === 2;
$isVisiteur = !isset($_SESSION['user']);
$retourUrl = $isVisiteur ? '/' : ($canManageProducts ? '/produits' : '/client/produits');
$retourLabel = $isClient ? 'Continuer mes achats' : ($isVisiteur ? 'Retour à l’accueil' : 'Retour aux produits');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($produit['libelle'], ENT_QUOTES, 'UTF-8') ?> - Vente</title>
    <link rel="stylesheet" href="/css/admin.css">
</head>
<body>
    <div class="admin-shell">
        <?php require __DIR__ . '/../inc/sidebar.php'; ?>

        <main class="admin-content product-page">
            <p class="admin-eyebrow">CATALOGUE / DÉTAIL DU PRODUIT</p>
            <section class="product-detail" aria-labelledby="product-title">
                <div class="product-detail-media">
                    <img
                        class="product-detail-image"
                        src="<?= htmlspecialchars($imageUrl, ENT_QUOTES, 'UTF-8') ?>"
                        alt="<?= htmlspecialchars($produit['libelle'], ENT_QUOTES, 'UTF-8') ?>"
                    >
                </div>
                <div class="product-detail-info">
                    <div class="product-detail-badges">
                        <?php if (!empty($produit['categorie_nom'])): ?>
                            <span class="product-detail-badge"><?= htmlspecialchars($produit['categorie_nom'], ENT_QUOTES, 'UTF-8') ?></span>
                        <?php endif; ?>
                        <?php if (!empty($produit['etat_nom'])): ?>
                            <span class="product-detail-badge product-detail-state"><?= htmlspecialchars($produit['etat_nom'], ENT_QUOTES, 'UTF-8') ?></span>
                        <?php endif; ?>
                    </div>
                    <h1 id="product-title"><?= htmlspecialchars($produit['libelle'], ENT_QUOTES, 'UTF-8') ?></h1>
                    <?php if (!empty($produit['description'])): ?>
                        <p class="product-detail-description"><?= htmlspecialchars($produit['description'], ENT_QUOTES, 'UTF-8') ?></p>
                    <?php endif; ?>
                    <div class="product-detail-price">
                        <span>Prix</span>
                        <strong><?= number_format((float) $produit['PU'], 0, ',', ' ') ?> Ar</strong>
                    </div>
                    <?php if ($canManageProducts): ?>
                        <dl class="product-detail-facts">
                            <div>
                                <dt>Référence</dt>
                                <dd>#<?= (int) $produit['id'] ?></dd>
                            </div>
                            <div>
                                <dt>Ajouté le</dt>
                                <dd><?= htmlspecialchars($produit['daty'], ENT_QUOTES, 'UTF-8') ?></dd>
                            </div>
                        </dl>
                    <?php endif; ?>
                    <div class="product-actions">
                        <?php if ($isClient): ?>
                            <form action="/client/panier/ajouter" method="POST" class="product-detail-cart-form">
                                <input type="hidden" name="idProduit" value="<?= (int) $produit['id'] ?>">
                                <button type="submit" class="admin-button admin-button-primary product-detail-cart-button" aria-label="Ajouter <?= htmlspecialchars($produit['libelle'], ENT_QUOTES, 'UTF-8') ?> au panier">
                                    <span class="product-detail-add-icon" aria-hidden="true">+</span>
                                    Ajouter
                                </button>
                            </form>
                        <?php elseif ($isVisiteur): ?>
                            <a class="admin-button admin-button-primary product-detail-cart-button" href="/login" title="Connectez-vous pour ajouter au panier" aria-label="Connectez-vous pour ajouter <?= htmlspecialchars($produit['libelle'], ENT_QUOTES, 'UTF-8') ?> au panier">
                                <span class="product-detail-add-icon" aria-hidden="true">+</span>
                                Ajouter
                            </a>
                        <?php endif; ?>
                        <?php if ($canManageProducts): ?>
                            <a class="admin-button admin-button-primary" href="/produits/<?= (int) $produit['id'] ?>/modifier">Modifier</a>
                        <?php endif; ?>
                        <?php if ($userRole === 1): ?>
                            <form action="/produits/<?= (int) $produit['id'] ?>/supprimer" method="POST">
                                <button class="admin-button" type="submit">Déplacer dans la corbeille</button>
                            </form>
                        <?php endif; ?>
                        <a class="admin-button product-detail-back-button" href="<?= $retourUrl ?>"><?= $retourLabel ?></a>
                    </div>
                </div>
            </section>
        </main>
    </div>
</body>
</html>