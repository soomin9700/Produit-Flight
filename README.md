# Vente

Application de gestion de produits, paniers et commandes, réalisée en PHP avec FlightPHP et SQLite.

## Prérequis

- PHP 7.4 ou plus récent, avec PDO SQLite activé
- Composer
- SQLite 3 si tu veux consulter ou modifier la base en ligne de commande

## Installation

À la racine du projet, installe les dépendances :

```bash
composer install
```

Le projet utilise `database/vente.sqlite`, fourni avec le dépôt. Vérifie que `app/config/config.php` existe et que son chemin SQLite pointe vers ce fichier. Si le fichier de configuration est absent :

```bash
cp app/config/config_sample.php app/config/config.php
```

Puis définis dans la section `database` de `app/config/config.php` :

```php
'file_path' => __DIR__ . $ds . '..' . $ds . '..' . $ds . 'database' . $ds . 'vente.sqlite',
```

Pour reconstruire la base de démonstration depuis la racine du projet :

```bash
./init-db.sh
```

Le script crée une base temporaire à partir de `schema.sql` et `seed.sql`, vérifie son intégrité et ses clés étrangères, puis remplace `database/vente.sqlite` uniquement si les vérifications réussissent. Une reconstruction réussie remplace les données de la base existante : sauvegarde-la d'abord si tu veux les conserver. Les fichiers de `migrations/` documentent l'évolution historique du schéma; ils ne sont pas rejoués directement par le script d'initialisation.

## Lancement

Depuis la racine du projet :

```bash
php -S localhost:8000 -t public
```

Ouvre ensuite <http://localhost:8000>. Le serveur intégré de PHP convient au développement local; il n'est pas prévu pour un déploiement en production.

## Comptes de démonstration

| Rôle | E-mail | Mot de passe |
|---|---|---|
| Administrateur | `admin@example.com` | `Admin123!` |
| Gestionnaire | `gestionnaire@example.com` | `Gestionnaire123!` |
| Client | `client@example.com` | `Client123!` |
| Client | `client2@example.com` | `Client123!` |

Ces comptes sont réservés aux démonstrations locales. Ne réutilise pas ces mots de passe pour de vrais comptes.

## Envoi simulé des e-mails

Aucun service d'e-mail réel n'est configuré. Les liens sont écrits dans des fichiers de journal privés de l'application :

- Réinitialisation de mot de passe : `app/log/password-reset.log` (jeton valable 30 minutes)
- Confirmation d'un changement d'adresse e-mail approuvé : `app/log/email-verification.log` (lien valable 24 heures)

Pour tester ces parcours en local, ouvre le fichier correspondant, copie le chemin du lien et ajoute-le à l'adresse du site, par exemple `http://localhost:8000/reinitialiser-mot-de-passe?token=...`. Le dossier `app/log/` doit être accessible en écriture par PHP. Le lien de vérification d'e-mail concerne actuellement les changements d'adresse approuvés par l'administrateur; le projet ne possède pas encore de page d'inscription.

## Administration

Après connexion avec le compte administrateur, le menu donne accès aux commandes, aux demandes de changement d'e-mail et au journal d'audit (`/admin/journal`). Le journal est réservé au rôle administrateur.
