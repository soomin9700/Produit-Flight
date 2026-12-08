# Comptes et tableaux de bord

Après avoir initialisé la base SQLite, appliquer la migration du gestionnaire :

```sh
php -r '$db = new PDO("sqlite:database/vente.sqlite"); $db->exec(file_get_contents("migrations/08-12-26_01_gestionnaire.sql"));'
```

Compte de démonstration du gestionnaire :

- E-mail : `gestionnaire@example.com`
- Mot de passe : `Gestionnaire123!`

L’administrateur utilise le tableau de bord KPI et les commandes filtrées. Le gestionnaire peut modifier les produits et leur disponibilité, et consulter les graphiques sur `/statistiques`.
