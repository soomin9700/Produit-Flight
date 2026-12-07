
<?php
$isEdit = !empty($produit);

echo $isEdit;

$titre = $isEdit ? 'Modifier le produit' : 'Ajouter un produit';

$action = $isEdit
    ? '/produits/' . (int) $produit['id'] . '/modifier'
    : '/produits/creer';

$libelle = $values['libelle'] ?? $produit['libelle'] ?? '';
$prix = $values['PU'] ?? $produit['PU'] ?? '';
$idCategorie = $values['idCategorie'] ?? $produit['idCategorie'] ?? '';
$idEtat = $values['idEtat'] ?? $produit['idEtat'] ?? '';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $titre ?> - Vente</title>
    <link rel="stylesheet" href="/css/admin.css">
</head>
<body>
    <div class="admin-shell">
        <?php require __DIR__ . '/../inc/sidebar.php'; ?>

        <main class="admin-content">

            <p class="admin-eyebrow">
                CATALOGUE / <?= $isEdit ? 'MODIFICATION' : 'CRÉATION' ?>
            </p>

            <h1><?= $titre ?></h1>

            <?php if (!empty($error)): ?>
                <p class="form-error" role="alert">
                    <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                </p>
            <?php endif; ?>

            <form class="product-form" method="post" action="<?= $action ?>">

                <label>
                    Nom du produit
                    <input
                        type="text"
                        name="libelle"
                        required
                        value="<?= htmlspecialchars($libelle, ENT_QUOTES, 'UTF-8') ?>"
                    >
                </label>

                <label>
                    Prix (Ar)
                    <input
                        type="number"
                        name="PU"
                        min="0"
                        step="0.01"
                        required
                        value="<?= htmlspecialchars((string) $prix, ENT_QUOTES, 'UTF-8') ?>"
                    >
                </label>

                <label>
                    Catégorie
                    <select name="idCategorie" required>
                        <option value="">Choisir une catégorie</option>

                        <?php foreach ($categories as $categorie): ?>
                            <option
                                value="<?= (int) $categorie['id'] ?>"
                                <?= (string) $idCategorie === (string) $categorie['id'] ? 'selected' : '' ?>
                            >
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
                            <option
                                value="<?= (int) $etat['id'] ?>"
                                <?= (string) $idEtat === (string) $etat['id'] ? 'selected' : '' ?>
                            >
                                <?= htmlspecialchars($etat['libelle'], ENT_QUOTES, 'UTF-8') ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
                </label>

                <div class="product-actions">

                    <button class="admin-button admin-button-primary" type="submit">
                        <?= $isEdit ? 'Enregistrer' : 'Ajouter' ?>
                    </button>

                    <a
                        class="admin-button"
                        href="<?= $isEdit ? '/produits/' . (int) $produit['id'] : '/produits' ?>"
                    >
                        Annuler
                    </a>

                </div>

            </form>
        </main>
    </div>
</body>
</html>
