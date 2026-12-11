
#!/bin/bash

set -euo pipefail

ROOT_DIR="$(cd -- "$(dirname -- "${BASH_SOURCE[0]}")" && pwd)"
DB_DIR="$ROOT_DIR/database"
DB="$DB_DIR/vente.sqlite"

mkdir -p "$DB_DIR"
TEMP_DB="$(mktemp "$DB_DIR/.vente.sqlite.XXXXXX")"
cleanup() {
    rm -f "$TEMP_DB"
}
trap cleanup EXIT

echo "Création et vérification d'une nouvelle base de données..."
sqlite3 -bail "$TEMP_DB" < "$ROOT_DIR/schema.sql"
sqlite3 -bail "$TEMP_DB" < "$ROOT_DIR/seed.sql"

INTEGRITY_RESULT="$(sqlite3 -noheader -batch -list -readonly "$TEMP_DB" 'PRAGMA integrity_check;')"
if [[ "$INTEGRITY_RESULT" != "ok" ]]; then
    echo "Échec de PRAGMA integrity_check :" >&2
    echo "$INTEGRITY_RESULT" >&2
    exit 1
fi

FOREIGN_KEY_ERRORS="$(sqlite3 -noheader -batch -list -readonly "$TEMP_DB" 'PRAGMA foreign_key_check;')"
if [[ -n "$FOREIGN_KEY_ERRORS" ]]; then
    echo "Échec de PRAGMA foreign_key_check :" >&2
    echo "$FOREIGN_KEY_ERRORS" >&2
    exit 1
fi

mv -f "$TEMP_DB" "$DB"
trap - EXIT
echo "Base de données créée avec succès : $DB"
