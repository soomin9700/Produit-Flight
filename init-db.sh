
#!/bin/bash

# Arrêter le script en cas d'erreur
set -e

DB="database/vente.sqlite"

echo "Initialisation de la base de données..."

# Créer le dossier database s'il n'existe pas
mkdir -p database

# Supprimer l'ancienne base si elle existe
rm -f "$DB"

# Exécuter toutes les migrations dans l'ordre
for fichier in migrations/*.sql
do
    echo "Exécution : $fichier"
    sqlite3 "$DB" < "$fichier"
done

echo "Base de données créée avec succès : $DB"
