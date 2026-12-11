# Suivi d'avancement du binôme : niveau 3, partie 1 (sécurité du compte et traçabilité)

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.
> L'usage de l'IA est autorisé. Chaque usage se déclare dans la section « Usage de l'IA » et chaque code généré doit être compris, testé et expliqué par les deux membres.

## Identité du binôme

| Champ | Valeur |
|---|---|
| Membre 1 (user git) | tendrymbolanekena |
| ETU 1 (numéro étudiant du membre 1) | 3942 |
| Membre 2 (user git) | soomin9700 |
| ETU 2 (numéro étudiant du membre 2) | 3947 |
| Contexte choisi (gargote, papeterie, autre) | autre |
| Nom du projet | MiniShop |
| Adresse du dépôt Git | https://github.com/soomin9700/Produit-Flight/ |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Prérequis : niveau 2 validé

- [x] Produits, commandes et lignes de commande fonctionnent, avec le total recalculé
- [x] Tri, recherche et filtres fonctionnent côté serveur
- [x] La suppression logique (`deleted_at`) fonctionne
- [x] Le tableau de bord, le profil et les retours à l'utilisateur sont en place
- [ ] Le `README` et les scripts `schema.sql` et `seed.sql` sont à jour

**Points du niveau 2 encore fragiles à corriger avant de continuer :** Les scripts `schema.sql` et `seed.sql` ne sont pas présents. La reconstruction par `init-db.sh` échoue actuellement sur `migrations/06-12-26_02_init-donnees.sql` car la table `Produit` n'existe pas à cette étape.

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Mot de passe oublié | Terminé | 11/12/2026 |
| 2 | Vérification de l'adresse e-mail | termine | 11/12/2026 |
| 3 | Journal des actions sensibles | Terminé (code à valider) | 11/12/2026 |
| 4 | Historique des changements de statut des commandes | Terminé (code à valider) | 11/12/2026 |
| 5 | Tests de sécurité de la partie 1 | termine| 11/12/2026 |
| 6 | Jalon de la partie 1 | termine | 11/12/2026 |

---

## Étape 1 : Mot de passe oublié

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Page de demande de réinitialisation | [x] | 11/12/2026 | ETU003942 |
| Jeton aléatoire stocké avec une date d'expiration | [x] | 11/12/2026 | ETU003942 |
| Lien de réinitialisation envoyé (envoi réel ou simulé) | [x] | 11/12/2026 | ETU003942 |
| Page de saisie du nouveau mot de passe | [x] | 11/12/2026 | ETU003942 |
| Jeton à usage unique, invalidé après emploi | [x] | 11/12/2026 | ETU003942 |
| Message identique que le compte existe ou non | [x] | 11/12/2026 | ETU003942 |
| Limite du nombre de demandes par adresse ou par période | [x] | 11/12/2026 | ETU003942 |

**Choix à justifier :**

- Durée de validité du jeton et raison de ce choix : 30 minutes, pour limiter la période pendant laquelle un lien intercepté pourrait être utilisé.
- Jeton stocké en clair ou haché, avec la raison : seule l'empreinte SHA-256 est stockée en base; le jeton brut n'est pas conservé dans la table.
- Envoi réel d'e-mail ou envoi simulé (fichier de log, outil de test) : envoi simulé, le lien est écrit dans `app/log/password-reset.log`.

**Explication en 3 lignes : pourquoi le jeton doit expirer et ne servir qu'une fois :**

Le jeton expire pour limiter le temps pendant lequel un lien divulgué reste utilisable.
Il ne peut servir qu'une fois afin d'empêcher sa réutilisation après le changement de mot de passe.
Ces deux règles réduisent le risque qu'une personne réutilise un ancien lien.

---

## Étape 2 : Vérification de l'adresse e-mail

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Champ de suivi de la vérification (par exemple `email_verified_at`) | [x] | 11/12/2026 | ETU003942 |
| Lien de vérification envoyé à l'inscription | [ ] | … | … |
| Renvoi possible du lien | [x] | 11/12/2026 | ETU003942 |
| Accès limité tant que l'adresse n'est pas vérifiée | [x] | 11/12/2026 | ETU003942 |
| Changement d'adresse : nouvelle adresse vérifiée avant remplacement | [x] | 11/12/2026 | ETU003942 |
| Ancienne adresse conservée jusqu'à la confirmation | [x] | 11/12/2026 | ETU003942 |

**Règle retenue pour l'accès avant vérification (fonctions bloquées ou non) et justification :**

L'accès est refusé si `email_verified_at` est vide. Pour un changement d'adresse, l'administrateur doit d'abord approuver la demande, puis l'utilisateur doit confirmer le lien envoyé à la nouvelle adresse. L'adresse active reste inchangée jusque-là. Le projet n'a pas encore de page d'inscription : l'envoi du lien à la création d'un compte reste à implémenter.

---

## Étape 3 : Journal des actions sensibles

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Table `AuditLog` ajoutée au schéma | [x] | 11/12/2026 | ETU003942 |
| Connexions échouées enregistrées | [x] | 11/12/2026 | ETU003942 |
| Suppressions (logiques et définitives) enregistrées | [x] | 11/12/2026 | ETU003942 |
| Changements de rôle enregistrés | [x] | 11/12/2026 | ETU003942 |
| Écran `/admin/journal` réservé à l'administrateur | [x] | 11/12/2026 | ETU003942 |
| Liste paginée avec filtre par action, utilisateur et date | [x] | 11/12/2026 | ETU003942 |
| Aucune donnée sensible écrite dans le journal (mots de passe, jetons) | [x] | 11/12/2026 | ETU003942 |

**Liste des actions journalisées et justification de chacune :**

| Action | Raison de la journaliser |
|---|---|
| `ECHEC_CONNEXION` | Repérer les tentatives d'accès refusées sans enregistrer l'e-mail ou le mot de passe saisi. |
| `SUPPRESSION_LOGIQUE` | Garder une trace du retrait d'un produit du panier temporaire. |
| `SUPPRESSION_DEFINITIVE` | Garder une trace d'une suppression effectuée par le modèle de données. |
| `CHANGEMENT_ROLE` | Conserver la trace de l'ancien et du nouveau rôle lors d'une mise à jour de `idRole`. |

---

## Étape 4 : Historique des changements de statut des commandes

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Table d'historique (commande, ancien statut, nouveau statut, utilisateur, date) | [x] | 11/12/2026 | ETU003942 |
| Enregistrement automatique à chaque changement de statut | [x] | 11/12/2026 | ETU003942 |
| Affichage chronologique dans le détail d'une commande | [x] | 11/12/2026 | ETU003942 |
| Transitions de statut autorisées définies et contrôlées côté serveur | [x] | 11/12/2026 | ETU003942 |

**Transitions autorisées (à compléter) :**

| Statut de départ | Statuts possibles ensuite | Rôle autorisé |
|---|---|---|
| En attente | Confirmée, Annulée | Administrateur |
| Confirmée | En préparation, Annulée | Administrateur |
| En préparation | Expédiée | Administrateur |
| Expédiée | Livrée | Administrateur |
| Livrée | Aucune (statut final) | — |
| Annulée | Aucune (statut final) | — |

---

## Étape 5 : Tests de sécurité de la partie 1

| Test | Résultat attendu | Résultat constaté |
|---|---|---|
| Jeton de réinitialisation expiré | Refusé avec un message clair | Oui |
| Jeton de réinitialisation déjà utilisé | Refusé | Oui |
| Demande de réinitialisation pour une adresse inconnue | Même message que pour une adresse connue | Oui |
| Plusieurs demandes rapprochées | Limite appliquée | Oui |
| Accès au journal avec un compte non administrateur | Refus (403) | Oui |
| Changement de statut non autorisé par un utilisateur | Refus | Oui |

**Autres tests réalisés :** …

---

## Étape 6 : Jalon de la partie 1

- [ ] Dépôt Git propre, avec un historique de commits lisible
- [x] `README` à jour (installation, lancement, comptes de démonstration, méthode d'envoi des e-mails)
- [ ] `schema.sql` et `seed.sql` à jour
- [ ] Les trois fonctions (mot de passe oublié, vérification de l'e-mail, journal) présentables en démonstration

**Adresse du dernier commit : …**

---

## Usage de l'IA

Une ligne par usage significatif (génération de code, correction d'erreur, explication, idée de conception).

| Étape | Outil utilisé | Demande faite (résumée) | Vérification effectuée | Modifications apportées au résultat |
|---|---|---|---|---|
| etape1-4 | chatGpt | De m'aider a faire le page front et d'ameliorer mon code sur le back comme les fonction etc ou de faire les codes comme crud  |  | c`est bien mais il y a des bug ou c est moi qui le modifie |

**Un exemple où la réponse de l'IA était fausse ou inadaptée, et la façon de le repérer :**
C est sur le nom du colonne de la table lorsque je le dit de creer un fonction  

…

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| … | … | … | … | … |

---

## Répartition du travail pour la partie 1

| Membre | Principales contributions |
|---|---|
| Membre 1 (ETU 1) | … |
| Membre 2 (ETU 2) | … |

---

## Bilan de la partie 1

**Points réussis :** …

**Difficultés principales :** …

**Notion de sécurité mieux comprise après cette partie, expliquée avec les mots du binôme :** …

**Points à reprendre avec l'enseignant :** …
