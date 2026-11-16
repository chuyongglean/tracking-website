# Deploying Logistics Experts Mail to Spaceship hosting

Guide for deploying this site to a Spaceship (spaceship.com) shared hosting
plan. Spaceship's web hosting uses a cPanel-style panel with File Manager,
MySQL Databases, phpMyAdmin and (on most plans) a Terminal.

> **Live since 2026-11-16** at <https://logisticsexpertsmail.com>, deployed
> from commit `d1ff740` with the quick path below on the client's own
> Spaceship account (addon docroot `~/logisticsexpertsmail.com`, PHP 8.2.35
> web and CLI, database `<account>_lem`). DNS and SSL were in place before the
> deploy. Admin login is `hi@logisticsexpertsmail.com`. Verified from outside
> afterwards: nine public pages and the admin pages 200, unknown tracking
> number shows the error, sensitive paths 403, `.env` 600, `APP_DEBUG=false`,
> five security headers present, no sample tracking number anywhere.
>
> **Still to do:** `MAIL_PASSWORD` in the server `.env` is the placeholder, so
> the contact and quote forms and shipment emails cannot send until the
> Spacemail password for `hi@logisticsexpertsmail.com` is set there (then
> `php artisan config:clear`).
>
> The deploy zip was built in Git Bash rather than with
> `tools/build_deploy_package.ps1`, whose `Expand-Archive`/`Compress-Archive`
> were unavailable in that session: `git archive HEAD | tar -x`, then
> `composer install --no-dev --optimize-autoloader`, then `tests/` and
> `tools/` removed and the tree zipped with Python's zipfile (forward-slash
> entry names; Windows PowerShell 5.1's Compress-Archive writes backslashes,
> which unzip on the server would turn into literal file names).
>
> The path, for a re-run:
>
> **Quick path, from the panel's Terminal or over SSH:** upload
> `dist/logisticsexpertsmail-deploy.zip` and `tools/server_deploy.sh` to the
> home directory, then run `bash ~/server_deploy.sh`. It finds the docroot by
> probe, checks PHP, unpacks, creates the database and user (`<account>_lem`,
> password generated), writes `.env`, migrates, applies the branding, seeds
> the sample FAQs and testimonials (not the sample shipment, so no demo
> tracking number shows on the home page), creates the admin
> `hi@logisticsexpertsmail.com`, then checks every page. It is the tested
> form of the manual recipe below and is safe to re-run.
>
> **Check the database tag on every rebrand.** `DB_NAME` in the script is a
> short abbreviation (`_lem` here), not the domain, so the rebrand's slug
> replacement never catches it. On an account that hosts several of these
> sites, the parent's tag names a live client's database.
>
> Pass the client's admin password for the one run, in single quotes:
> `ADMIN_PASS='...' bash ~/server_deploy.sh`, or read it from stdin first
> (`read -r ADMIN_PASS; export ADMIN_PASS; bash ~/server_deploy.sh`) so it is
> in no file and no command line. Without `ADMIN_PASS` the script generates a
> password and prints it once.
>
> Before launch: set `MAIL_PASSWORD` in the server `.env` and
> `php artisan config:clear`, issue SSL from the Spaceship panel if it is not
> already there, put the client's Chatway widget ID into
> `resources/views/layouts/livechat.blade.php`, and replace the placeholder
> testimonials and FAQs in the admin. Follow-up changes go up as a
> `git archive --format=tar HEAD <files>` piped to `tar -xf -
> --no-overwrite-dir` in the docroot, then `config:clear` and `view:clear`.

## 0. Prerequisites

- The client's domain connected to the hosting plan (DNS pointed at Spaceship).
- PHP **8.1 or higher** selected for the domain (PHP Selector / MultiPHP).
- The deploy package `logisticsexpertsmail-deploy.zip` (built from this branch with
  `vendor/` included - see "Building the package" below), or this repo cloned
  via Terminal + `composer install --no-dev`.

## 1. Upload the files

1. In the hosting panel, open **File Manager** and go to the domain's document
   root. **Do not assume `public_html/`.** On the previous deploy of this repo
   the primary `public_html/` was empty and the live docroot was `~/<domain>/`.
   Confirm before uploading - drop a file and fetch it:

   ```bash
   echo hi > ~/<domain>/__probe.txt
   curl -s https://<domain>/__probe.txt      # should print "hi"
   ```

2. Upload `logisticsexpertsmail-deploy.zip` and **Extract** it there.
3. Delete the zip and the probe file after extraction.

> The app serves from the project root via `index.php` / `.htaccess` (no
> separate `public/` docroot step is needed for this script).

## 2. Create the database

1. Open **MySQL Databases** in the panel.
2. Create a database and a user, and add the user to the database with **All
   Privileges**. Note all three values - the panel prefixes them with the
   account name.

## 3. Configure the environment

1. In File Manager, copy `.env.spaceship` to `.env`.
2. Fill in every `CHANGE-ME`:
   - `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` from step 2.
   - `APP_URL` - already set to `https://logisticsexpertsmail.com`.
   - SMTP settings for outgoing mail (Spaceship email or the client's provider).
3. Generate the app key. In **Terminal** (or cPanel's "Terminal"):
   ```bash
   cd ~/public_html
   php artisan key:generate --force
   ```
   No terminal? Set `APP_KEY=` to a value generated locally with
   `php artisan key:generate --show`.

## 4. Initialize the database

In Terminal:

```bash
cd ~/public_html
php artisan migrate --force
```

Then import, via **phpMyAdmin** (select the database > Import) or Terminal:

1. `update/setup_local.sql` - adds v5 columns and the required singleton rows
   (`settings`, `settings_conts`, `terms_privacies`).
2. `update/logisticsexpertsmail_branding.sql` - sets the Logistics Experts Mail site
   name, title and contact details (**edit the domain in the file first**).

```bash
mysql -u DB_USER -p DB_NAME < update/setup_local.sql
mysql -u DB_USER -p DB_NAME < update/logisticsexpertsmail_branding.sql
```

## 5. Create the admin account

`create_local_accounts.php` is a **local development** helper. Do not edit the
client's real password into it - it is tracked in git, it ships inside the
deploy zip, and it also seeds a second `user@…` account with the password
`password`. Write a throwaway script that reads the credentials from the
environment instead, so nothing sensitive is ever written to a file:

```bash
cd ~/<docroot>
cat > .mkadmin.php <<'PHP'
<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
use Illuminate\Support\Facades\{DB, Hash, Schema};
$email = getenv('ADMIN_EMAIL'); $pass = getenv('ADMIN_PASS');
if (!$email || !$pass) { fwrite(STDERR, "missing creds\n"); exit(1); }
$now = now();
$cols = ['firstName'=>'Site','lastName'=>'Admin','password'=>Hash::make($pass),
         'status'=>'active','type'=>'Super Admin','dashboard_style'=>'light',
         'updated_at'=>$now];
if (Schema::hasColumn('admins','enable_2fa')) { $cols['enable_2fa'] = 'disabled'; }
DB::table('admins')->updateOrInsert(['email'=>$email], $cols + ['created_at'=>$now]);
$row = DB::table('admins')->where('email',$email)->first();
echo "verifies: ".(Hash::check($pass, $row->password) ? 'YES' : 'NO')."\n";
PHP

ADMIN_EMAIL='hi@logisticsexpertsmail.com' ADMIN_PASS='...' php .mkadmin.php
rm -f .mkadmin.php create_local_accounts.php
```

`type` **must** be `Admin`/`Super Admin` or the sidebar hides every management
page, and `dashboard_style` must be `light`/`dark` or the panel renders with
unreadable text.

Admin panel URL: `https://<domain>/adminlogin/motioncodes`

## 6. Finish and verify

```bash
php artisan storage:link 2>/dev/null || true
php artisan config:clear && php artisan view:clear && php artisan cache:clear
```

- Ensure `storage/` and `bootstrap/cache/` are writable (755/775).
- **SSL: enable it in the Spaceship panel, not cPanel.** These accounts ship
  without the cPanel `autossl` feature, so cPanel's AutoSSL page is unavailable
  and nothing issues on its own. Spaceship then provisions a Let's Encrypt cert
  and adds the HTTP→HTTPS redirect. Once that redirect exists, `curl` without
  `-L` returns 0 bytes, which looks like an outage but is not.
  On every sibling deploy the cert was already in place when the files went
  up, so this needed no action; check before assuming otherwise.
- **Test forms over HTTPS, not HTTP.** The session and XSRF cookies are set
  `secure`, so a plain-HTTP request never sends them back and every POST comes
  back **419 page expired**. That is not a broken CSRF setup, it is the wrong
  scheme: the same request over `https://` succeeds.
- **A fresh database renders a home page with holes in it.** The testimonials,
  partner strip and FAQ sections read from tables that `migrate` leaves empty,
  and each renders nothing at all rather than an empty frame. Seed the
  shipped samples, then edit them in the panel:

  ```bash
  php artisan db:seed --class=SampleFaqSeeder --force
  php artisan db:seed --class=SampleTestimonialSeeder --force
  ```

  The testimonials are **placeholders with invented names** - replace them
  with real quotes before the client's launch.

  **Do not seed `SampleShipmentSeeder` on a live site.** It creates the demo
  consignment `FS-SAMPLE-88729534`, and while that row exists the home page's
  example card is headed with its tracking number. Without it the card shows
  a generic journey under the heading set at Admin > Settings > Home Page >
  Transportation, with no tracking number anywhere. If it was seeded,
  deleting it in Manage Shipments puts the card back to that generic state;
  nothing on the page breaks either way.
- Visit the site: home page shows the Logistics Experts Mail branding.
- Log in to the admin panel, then in **Settings**:
  - upload the logo/favicon if the client wants panel-managed images,
  - fill in Email Settings (SMTP) and test a notification,
  - review timezone, currency and social links.
- Test the tracking flow end-to-end: create a shipment in admin, then track it
  from the public site with its tracking number.

## Building the package (done on the dev machine)

```powershell
git checkout logisticsexpertsmail
composer install --no-dev --optimize-autoloader   # in a clean export, not your dev copy
# zip everything except: .git, node_modules, tests, .env*, dist
```

The build used for handover is produced by `tools/build_deploy_package.ps1`
(see repo) and lands in `dist/`.
