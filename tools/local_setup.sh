#!/bin/bash
# Rebuild the LOCAL database for this clone from nothing: drop, create, migrate,
# setup_local.sql, the branding SQL, the sample seeders, and one admin.
#
#   ADMIN_EMAIL=... ADMIN_PASS='...' bash tools/local_setup.sh
#
# Reads the connection from .env and refuses to run unless APP_ENV=local and
# the host is this machine, because step one is DROP DATABASE. The admin login
# comes from the environment so no password is ever written into the repo.
# The sample shipment is left out by default, as it is on live sites, so the
# home page looks the way the client will see it. Add WITH_SAMPLE=1 when the
# sweep scripts need something to track.
set -euo pipefail
cd "$(dirname "$0")/.."

val() { grep -E "^$1=" .env | head -n 1 | cut -d= -f2- | tr -d '\r"'; }
[ -f .env ] || { echo "no .env in $(pwd)" >&2; exit 1; }
[ "$(val APP_ENV)" = "local" ] || { echo "APP_ENV is not local: refusing to drop a database" >&2; exit 1; }
case "$(val DB_HOST)" in 127.0.0.1|localhost) ;; *) echo "DB_HOST is not this machine: refusing" >&2; exit 1 ;; esac
: "${ADMIN_EMAIL:?set ADMIN_EMAIL}" "${ADMIN_PASS:?set ADMIN_PASS}"

DB=$(val DB_DATABASE); USER=$(val DB_USERNAME)
export MYSQL_PWD="$(val DB_PASSWORD)"
MYSQL=$(command -v mysql || true)
[ -n "$MYSQL" ] || MYSQL=$(ls -d "/c/Program Files/MySQL/MySQL Server"*/bin/mysql 2>/dev/null | tail -n 1)
[ -n "$MYSQL" ] || { echo "mysql client not found" >&2; exit 1; }
BRANDING=$(ls update/*_branding.sql | head -n 1)

echo "== rebuilding local database $DB"
"$MYSQL" -u "$USER" -h 127.0.0.1 -e "DROP DATABASE IF EXISTS \`$DB\`; CREATE DATABASE \`$DB\` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
php artisan migrate --force >/dev/null
"$MYSQL" -u "$USER" -h 127.0.0.1 "$DB" < update/setup_local.sql
"$MYSQL" -u "$USER" -h 127.0.0.1 "$DB" < "$BRANDING"
echo "   migrated, setup_local.sql and $BRANDING applied"
SEEDERS="SampleFaqSeeder SampleTestimonialSeeder"
[ "${WITH_SAMPLE:-0}" = "1" ] && SEEDERS="$SEEDERS SampleShipmentSeeder"
for s in $SEEDERS; do
  php artisan db:seed --class="$s" --force >/dev/null
done
echo "   seeded: $SEEDERS"

# Same helper the server deploy uses, lifted out of it so the two cannot drift.
trap 'rm -f .mkadmin.php' EXIT
awk '/^cat > .mkadmin.php <<.PHP.$/{f=1;next} /^PHP$/{f=0} f' tools/server_deploy.sh > .mkadmin.php
echo "   admin $ADMIN_EMAIL: $(ADMIN_EMAIL="$ADMIN_EMAIL" ADMIN_PASS="$ADMIN_PASS" php .mkadmin.php)"
php artisan view:clear >/dev/null && php artisan cache:clear >/dev/null
echo "done. Start it with: php -S 127.0.0.1:8015 router_local.php   (8000 is usually taken)"
