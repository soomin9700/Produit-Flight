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

            <?php if (empty($panier['deleted_at'])): ?>
                <form action="/admin/paniers/<?= (int) $panier['id'] ?>/corbeille" method="POST">
                    <button class="admin-button" type="submit">Mettre la commande dans la corbeille</button>
                </form>
            <?php else: ?>
                <p>Cette commande est dans la corbeille.</p>
            <?php endif; ?>

            <p>
                Client : <?= htmlspecialchars($panier['utilisateur_nom'], ENT_QUOTES, 'UTF-8') ?>
                <span aria-hidden="true"> · </span>
                Date : <?= htmlspecialchars($panier['daty'], ENT_QUOTES, 'UTF-8') ?>
            </p>
            <p>
                Échéance : <?= htmlspecialchars($panier['dateEcheance'] ?? 'Non définie', ENT_QUOTES, 'UTF-8') ?>
                <span aria-hidden="true"> · </span>
                Statut : <?= htmlspecialchars($panier['statut_commande'] ?? 'Non défini', ENT_QUOTES, 'UTF-8') ?>
            </p>

            <?php if (!empty($_SESSION['commande_flash'])): ?>
                <p class="<?= $_SESSION['commande_flash']['type'] === 'error' ? 'form-error' : 'form-success' ?>" role="status">
                    <?= htmlspecialchars($_SESSION['commande_flash']['message'], ENT_QUOTES, 'UTF-8') ?>
                </p>
                <?php unset($_SESSION['commande_flash']); ?>
            <?php endif; ?>

            <?php if (!empty($statutsAutorises)): ?>
                <section class="profile-section">
                    <h2>Changer le statut</h2>
                    <form method="post" action="/admin/paniers/<?= (int) $panier['id'] ?>/statut">
                        <label for="idStatut">Nouveau statut</label>
                        <select id="idStatut" name="idStatut" required>
                            <?php foreach ($statutsAutorises as $statut): ?>
                                <option value="<?= (int) $statut['id'] ?>"><?= htmlspecialchars($statut['libelle'], ENT_QUOTES, 'UTF-8') ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button class="admin-button admin-button-primary" type="submit">Enregistrer le statut</button>
                    </form>
                </section>
            <?php endif; ?>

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

            <section class="profile-section">
                <h2>Historique des statuts</h2>
                <?php if (empty($historiqueStatuts)): ?>
                    <p>Aucun changement de statut enregistré.</p>
                <?php else: ?>
                    <ol>
                        <?php foreach ($historiqueStatuts as $changement): ?>
                            <li>
                                <?= htmlspecialchars($changement['dateChangement'], ENT_QUOTES, 'UTF-8') ?> —
                                <?= $changement['ancienStatut'] === null ? 'Création' : htmlspecialchars($changement['ancienStatut'], ENT_QUOTES, 'UTF-8') ?>
                                → <?= htmlspecialchars($changement['nouveauStatut'], ENT_QUOTES, 'UTF-8') ?>
                                par <?= htmlspecialchars($changement['utilisateur'], ENT_QUOTES, 'UTF-8') ?>
                            </li>
                        <?php endforeach; ?>
                    </ol>
                <?php endif; ?>
            </section>
        </main>
    </div>
</body>
</html>
