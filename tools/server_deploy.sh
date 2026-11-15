#!/bin/bash
# Server-side deploy for logisticsexpertsmail.com on Spaceship shared hosting.
#
# Upload logisticsexpertsmail-deploy.zip and this script to the home directory
# with File Manager, then in the panel's Terminal run:
#
#   bash ~/server_deploy.sh
#
# Nothing to fill in. The docroot is found by probe, the database prefix is the
# cPanel account name, and the database and admin passwords are generated here.
# The admin password is printed once at the end: copy it from the terminal.
#
# This client chose their own admin password. It is not kept in this file or
# anywhere else in git: pass it on the command line for the one run instead,
#
#   ADMIN_PASS='the password' bash ~/server_deploy.sh
#
# in single quotes so the shell leaves its punctuation alone.
#
# Safe to re-run. A second run reuses the DB password already in .env, and
# leaves an existing admin's password alone unless ADMIN_PASS is exported.
# It only ever writes inside the docroot it proves is live and its own
# database, so other sites on the same account are untouched.
set -euo pipefail

DOMAIN=logisticsexpertsmail.com
CPUSER=$(whoami)
# Each site gets its own <user>_<tag> database. The tag MUST be unique per
# site: on an account that hosts several (the RTLM one holds five), reusing
# the previous client's would point this install at that client's live
# database. Where this site will live is not known yet; keep the tag distinct.
DB_NAME="${CPUSER}_lem"
DB_USER="${CPUSER}_lem"
ZIP="$HOME/logisticsexpertsmail-deploy.zip"
ADMIN_EMAIL="${ADMIN_EMAIL:-hello@$DOMAIN}"
MIN_PHP=80100

gen() { tr -dc 'A-Za-z0-9' </dev/urandom | head -c "$1" || true; }
# -k only for these self-checks: before SSL is issued the host answers https
# with its own server certificate, and the point here is the status code.
fetch() { curl -s -k -L -m 20 "$@"; }
# Prints "<PHP_VERSION_ID> <PHP_VERSION>" as the web server runs it for $DOMAIN.
web_php() {
  echo '<?php echo PHP_VERSION_ID, " ", PHP_VERSION;' > "$DOCROOT/__phpver.php"
  fetch "http://$DOMAIN/__phpver.php" || true
  rm -f "$DOCROOT/__phpver.php"
}
need_php() {  # $1 = what web_php/cli printed, $2 = which one
  local id=${1%% *}
  if ! [[ "$id" =~ ^[0-9]+$ ]] || [ "$id" -lt "$MIN_PHP" ]; then
    echo "!! This site needs PHP 8.2 and the $2 PHP is '${1:0:60}'." >&2
    echo "   Set PHP 8.2 for $DOMAIN in the panel's PHP version selector, then" >&2
    echo "   run this script again." >&2
    exit 3
  fi
}

echo "== 1. docroot and PHP"
DOCROOT=""
for cand in "$HOME/$DOMAIN" "$HOME/public_html"; do
  [ -d "$cand" ] || continue
  tok="probe-$$-$RANDOM"
  echo "$tok" > "$cand/__probe.txt"
  body=$(fetch "http://$DOMAIN/__probe.txt" || true)
  rm -f "$cand/__probe.txt"
  if [ "$body" = "$tok" ]; then DOCROOT="$cand"; break; fi
done
if [ -z "$DOCROOT" ]; then
  echo "!! Neither ~/$DOMAIN nor ~/public_html is what http://$DOMAIN serves." >&2
  echo "   Attach $DOMAIN to this hosting account in the Spaceship panel first." >&2
  exit 2
fi
echo "   docroot: $DOCROOT"

php_web=$(web_php)
php_cli=$(php -r 'echo PHP_VERSION_ID, " ", PHP_VERSION;')
echo "   PHP web: ${php_web:-no answer}   cli: $php_cli"
need_php "$php_web" web
need_php "$php_cli" "command-line"

echo "== 2. unpack"
[ -f "$ZIP" ] || { echo "!! $ZIP missing: upload it to the home directory first" >&2; exit 4; }
[ -f "$DOCROOT/artisan" ] && echo "   app already present, refreshing files in place"
# The zip carries its own .htaccess. If the panel pinned this domain's PHP with
# a handler line in the docroot's .htaccess, unzipping would silently drop it
# and the site would fall back to the account default, so carry it across.
keep=""
if [ -f "$DOCROOT/.htaccess" ]; then
  keep=$(tr -d '\r' < "$DOCROOT/.htaccess" | grep -E '^[[:space:]]*(AddHandler|SetHandler)[[:space:]].*php' || true)
fi
unzip -q -o "$ZIP" -d "$DOCROOT"
if [ -n "$keep" ] && ! grep -qF "$(printf '%s\n' "$keep" | head -n 1)" "$DOCROOT/.htaccess"; then
  printf '\n# PHP handler kept from the panel by server_deploy.sh\n%s\n' "$keep" >> "$DOCROOT/.htaccess"
  echo "   kept the panel's PHP handler line in .htaccess"
fi
php_web=$(web_php)
need_php "$php_web" "web (after unpacking)"
rm -f "$DOCROOT/create_local_accounts.php" "$DOCROOT/error_log"
mkdir -p "$DOCROOT"/storage/framework/{cache/data,sessions,views} "$DOCROOT/storage/logs" "$DOCROOT/storage/app/public" "$DOCROOT/bootstrap/cache"
chmod -R u+rwX,go+rX "$DOCROOT/storage" "$DOCROOT/bootstrap/cache"

echo "== 3. database"
cd "$DOCROOT"
if [ -z "${DB_PASSWORD:-}" ] && [ -f .env ]; then
  DB_PASSWORD=$(grep -E '^DB_PASSWORD=' .env | head -n 1 | cut -d= -f2- | tr -d '\r' || true)
  [ "$DB_PASSWORD" = "CHANGE-ME" ] && DB_PASSWORD=""
fi
DB_PASSWORD="${DB_PASSWORD:-$(gen 28)}"
have_db=$(uapi --output=json Mysql list_databases 2>/dev/null | grep -c "\"$DB_NAME\"" || true)
if [ "$have_db" = "0" ]; then
  uapi Mysql create_database name="$DB_NAME" >/dev/null
  echo "   created $DB_NAME"
fi
have_user=$(uapi --output=json Mysql list_users 2>/dev/null | grep -c "\"$DB_USER\"" || true)
if [ "$have_user" = "0" ]; then
  uapi Mysql create_user name="$DB_USER" password="$DB_PASSWORD" >/dev/null
  echo "   created $DB_USER"
else
  uapi Mysql set_password user="$DB_USER" password="$DB_PASSWORD" >/dev/null
  echo "   $DB_USER already existed, password synced with .env"
fi
uapi Mysql set_privileges_on_database user="$DB_USER" database="$DB_NAME" privileges=ALL >/dev/null
echo "   privileges granted"

echo "== 4. .env"
if [ ! -f .env ]; then
  cp .env.spaceship .env
  sed -i "s/^DB_DATABASE=.*/DB_DATABASE=$DB_NAME/; s/^DB_USERNAME=.*/DB_USERNAME=$DB_USER/" .env
  DB_PASSWORD="$DB_PASSWORD" php -r '$e=file_get_contents(".env"); $e=preg_replace("/^DB_PASSWORD=.*$/m","DB_PASSWORD=".getenv("DB_PASSWORD"),$e); file_put_contents(".env",$e);'
  chmod 600 .env
  php artisan key:generate --force >/dev/null
  echo "   .env written"
else
  echo "   .env already exists, left alone"
fi

echo "== 5. schema + branding"
export MYSQL_PWD="$DB_PASSWORD"
php artisan migrate --force 2>&1 | tail -n 3
if ! mysql -u "$DB_USER" "$DB_NAME" -N -e "SELECT COUNT(*) FROM settings WHERE id=1" 2>/dev/null | grep -q '^1$'; then
  mysql -u "$DB_USER" "$DB_NAME" < update/setup_local.sql
  echo "   setup_local.sql applied"
fi
mysql -u "$DB_USER" "$DB_NAME" < update/logisticsexpertsmail_branding.sql
unset MYSQL_PWD
echo "   branding applied"
php artisan db:seed --class=SampleFaqSeeder --force >/dev/null
php artisan db:seed --class=SampleTestimonialSeeder --force >/dev/null
# SampleShipmentSeeder is left out on purpose: its tracking number would sit on
# the home page's example card. Without it the card shows a generic journey.
echo "   sample FAQs and testimonials seeded"

echo "== 6. admin"
# The helper sits in the docroot while it runs; make sure no exit path leaves it.
trap 'rm -f "$DOCROOT/.mkadmin.php"' EXIT
cat > .mkadmin.php <<'PHP'
<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
use Illuminate\Support\Facades\{DB, Hash, Schema};
$email = getenv('ADMIN_EMAIL'); $pass = getenv('ADMIN_PASS');
if (!$email) { fwrite(STDERR, "missing ADMIN_EMAIL\n"); exit(1); }
$exists = DB::table('admins')->where('email', $email)->exists();
if ($pass === false || $pass === '') {
    // No password asked for: report whether one is needed and change nothing.
    echo $exists ? "EXISTS\n" : "MISSING\n";
    exit(0);
}
$now = now();
$cols = ['firstName'=>'Site','lastName'=>'Admin','password'=>Hash::make($pass),
         'status'=>'active','type'=>'Super Admin','dashboard_style'=>'light',
         'updated_at'=>$now];
if (Schema::hasColumn('admins','enable_2fa')) { $cols['enable_2fa'] = 'disabled'; }
DB::table('admins')->updateOrInsert(['email'=>$email], $cols + ['created_at'=>$now]);
$row = DB::table('admins')->where('email',$email)->first();
echo Hash::check($pass, $row->password) ? "SET\n" : "FAILED\n";
PHP
new_admin_pass=""
if [ -n "${ADMIN_PASS:-}" ]; then
  state=$(ADMIN_EMAIL="$ADMIN_EMAIL" ADMIN_PASS="$ADMIN_PASS" php .mkadmin.php)
else
  state=$(ADMIN_EMAIL="$ADMIN_EMAIL" ADMIN_PASS="" php .mkadmin.php)
  if [ "$state" = "MISSING" ]; then
    new_admin_pass=$(gen 20)
    state=$(ADMIN_EMAIL="$ADMIN_EMAIL" ADMIN_PASS="$new_admin_pass" php .mkadmin.php)
  fi
fi
rm -f .mkadmin.php
case "$state" in
  SET)    echo "   admin $ADMIN_EMAIL: password set and verified" ;;
  EXISTS) echo "   admin $ADMIN_EMAIL already exists, password left unchanged" ;;
  *)      echo "!! admin step failed: $state" >&2; exit 5 ;;
esac

echo "== 7. finish"
php artisan storage:link >/dev/null 2>&1 || true
php artisan config:clear >/dev/null && php artisan view:clear >/dev/null && php artisan cache:clear >/dev/null
rm -f "$ZIP"
# Expect 200 on the first group and 403 on the second.
for p in / /order /about /contact /faq /services /adminlogin/motioncodes; do
  printf '   %-28s %s  (want 200)\n' "$p" "$(fetch -o /dev/null -w '%{http_code}' "http://$DOMAIN$p" || echo ERR)"
done
for p in /.env /.env.spaceship /composer.json /README.md /storage/logs/laravel.log /create_local_accounts.php; do
  printf '   %-28s %s  (want 403)\n' "$p" "$(fetch -o /dev/null -w '%{http_code}' "http://$DOMAIN$p" || echo ERR)"
done
echo
echo "   Admin panel: https://$DOMAIN/adminlogin/motioncodes"
if [ -n "$new_admin_pass" ]; then
  echo "   Admin login: $ADMIN_EMAIL"
  echo "   Admin password (shown once, copy it now): $new_admin_pass"
fi
echo "done"
