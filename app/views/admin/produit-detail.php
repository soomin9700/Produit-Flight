<?php
$isClient = (int) ($_SESSION['user']['idRole'] ?? 0) === 2;
$retourUrl = $isClient ? '/client/produits' : '/produits';
$imageUrl = !empty($produit['img']) ? '/' . ltrim($produit['img'], '/') : '/images/objets/obj_14_1_1770711159.jpg';
$isAdmin = (int) ($_SESSION['user']['idRole'] ?? 0) === 1;
$retourUrl = $isAdmin ? '/produits' : '/client/produits';
$isVisiteur = !isset($_SESSION['user']);
$retourUrl = $isVisiteur ? '/': $retourUrl;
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
    <p>====================<?= $isAdmin ?></p>
    <div class="admin-shell">
        <?php require __DIR__ . '/../inc/sidebar.php'; ?>

        <main class="admin-content">
            <p class="admin-eyebrow">CATALOGUE / DÉTAIL DU PRODUIT</p>
            <section class="product-detail" aria-labelledby="product-title">
                <img
                    class="product-detail-image"
                    src="<?= htmlspecialchars($imageUrl, ENT_QUOTES, 'UTF-8') ?>"
                    alt="<?= htmlspecialchars($produit['libelle'], ENT_QUOTES, 'UTF-8') ?>"
                >
                <div class="product-detail-info">
                    <h1 id="product-title"><?= htmlspecialchars($produit['libelle'], ENT_QUOTES, 'UTF-8') ?></h1>
                    <p class="product-detail-price"><?= number_format((float) $produit['PU'], 0, ',', ' ') ?> Ar</p>
                    <dl class="product-detail-facts">
                        <div>
                            <dt>Catégorie</dt>
                            <dd><?= htmlspecialchars($produit['categorie_nom'], ENT_QUOTES, 'UTF-8') ?></dd>
                        </div>
                        <div>
                            <dt>État</dt>
                            <dd><?= htmlspecialchars($produit['etat_nom'] ?? 'Non défini', ENT_QUOTES, 'UTF-8') ?></dd>
                        </div>
                        <div>
                            <dt>Référence</dt>
                            <dd>#<?= (int) $produit['id'] ?></dd>
                        </div>
                        <div>
                            <dt>Ajouté le</dt>
                            <dd><?= htmlspecialchars($produit['daty'], ENT_QUOTES, 'UTF-8') ?></dd>
                        </div>
                    </dl>
                    <div class="product-actions">
                        <?php if ($isAdmin): ?>
                            <a class="admin-button admin-button-primary" href="/produits/<?= (int) $produit['id'] ?>/modifier">Modifier</a>
                            <?php
                            // $isIndisponible = mb_strtolower(trim((string) ($produit['etat_nom'] ?? ''))) === 'indisponible';
                            // if (!$isIndisponible): ?>
                                <form action="/produits/<?= (int) $produit['id'] ?>/supprimer" method="POST" class="product-delete-form" onsubmit="return confirm('Voulez-vous vraiment rendre ce produit indisponible ?');">
                                    <button type="submit" class="admin-button admin-button-danger">Supprimer</button>
                                </form>
                        <?php endif; ?>
                        <a class="admin-button" href="<?= $retourUrl ?>">Retour aux produits</a>
                    </div>
                </div>
            </section>
        </main>
    </div>
</body>
</html>