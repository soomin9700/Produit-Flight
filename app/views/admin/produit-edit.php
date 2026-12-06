<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier <?= htmlspecialchars($produit['libelle'], ENT_QUOTES, 'UTF-8') ?> - Vente</title>
    <link rel="stylesheet" href="/css/admin.css">
</head>
<body>
    <div class="admin-shell">
        <?php require __DIR__ . '/../inc/sidebar.php'; ?>

        <main class="admin-content">
            <p class="admin-eyebrow">CATALOGUE / MODIFICATION</p>
            <h1>Modifier le produit</h1>

            <?php if (!empty($error)): ?>
                <p class="form-error" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>

            <form class="product-form" method="post" action="/produits/<?= (int) $produit['id'] ?>/modifier">
                <label>
                    Nom du produit
                    <input type="text" name="libelle" required value="<?= htmlspecialchars($values['libelle'] ?? $produit['libelle'], ENT_QUOTES, 'UTF-8') ?>">
                </label>

                <label>
                    Prix (Ar)
                    <input type="number" name="PU" min="0" step="0.01" required value="<?= htmlspecialchars($values['PU'] ?? $produit['PU'], ENT_QUOTES, 'UTF-8') ?>">
                </label>

                <label>
                    Catégorie
                    <select name="idCategorie" required>
                        <?php foreach ($categories as $categorie): ?>
                            <?php $selectedCategory = (string) ($values['idCategorie'] ?? $produit['idCategorie']) === (string) $categorie['id']; ?>
                            <option value="<?= (int) $categorie['id'] ?>" <?= $selectedCategory ? 'selected' : '' ?>>
                                <?= htmlspecialchars($categorie['libelle'], ENT_QUOTES, 'UTF-8') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </label>

                <label>
                    État
                    <select name="idEtat">
                        <option value="">Non défini</option>
                        <?php foreach ($etats as $etat): ?>
                            <?php $selectedState = (string) ($values['idEtat'] ?? $produit['idEtat']) === (string) $etat['id']; ?>
                            <option value="<?= (int) $etat['id'] ?>" <?= $selectedState ? 'selected' : '' ?>>
                                <?= htmlspecialchars($etat['libelle'], ENT_QUOTES, 'UTF-8') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </label>

                <div class="product-actions">
                    <button class="admin-button admin-button-primary" type="submit">Enregistrer</button>
                    <a class="admin-button" href="/produits/<?= (int) $produit['id'] ?>">Annuler</a>
                </div>
            </form>
        </main>
    </div>
</body>
</html>