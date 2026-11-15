# Deploying ShipFreeway to Spaceship hosting

Guide for deploying this site to a Spaceship (spaceship.com) shared hosting
plan. Spaceship's web hosting uses a cPanel-style panel with File Manager,
MySQL Databases, phpMyAdmin and (on most plans) a Terminal.

> **Live since 2026-08-31** at <https://shipfreeway.com> on
> `server1.shared.spaceship.host` (`66.29.148.7`, SSH port 21098).
> Docroot `~/shipfreeway.com/`, PHP 8.2.33 for CLI *and* web, database
> and user both `ofvlsfsbdu_lee`. What follows is the recipe that produced
> it; the notes in each step are what actually bit on this box.
>
> SSL was already issued when the files went up, so HTTP already 301s to
> HTTPS. `curl` without `-L` therefore returns 0 bytes here, which reads as
> "the site is down". It is not: use `-L` or check `%{http_code}`.

## 0. Prerequisites

- The client's domain connected to the hosting plan (DNS pointed at Spaceship).
- PHP **8.1 or higher** selected for the domain (PHP Selector / MultiPHP).
- The deploy package `shipfreeway-deploy.zip` (built from this branch with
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

2. Upload `shipfreeway-deploy.zip` and **Extract** it there.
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
   - `APP_URL` - already set to `https://shipfreeway.com`.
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
2. `update/shipfreeway_branding.sql` - sets the ShipFreeway site
   name, title and contact details (**edit the domain in the file first**).

```bash
mysql -u DB_USER -p DB_NAME < update/setup_local.sql
mysql -u DB_USER -p DB_NAME < update/shipfreeway_branding.sql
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

ADMIN_EMAIL='info@shipfreeway.com' ADMIN_PASS='...' php .mkadmin.php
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
  On the shipfreeway.com deploy the cert was already in place when the
  files went up, so this needed no action - check before assuming otherwise.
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
  php artisan db:seed --class=SampleShipmentSeeder --force
  ```

  The testimonials are **placeholders with invented names** - replace them
  with real quotes before the client's launch.
- Visit the site: home page shows the ShipFreeway branding.
- Log in to the admin panel, then in **Settings**:
  - upload the logo/favicon if the client wants panel-managed images,
  - fill in Email Settings (SMTP) and test a notification,
  - review timezone, currency and social links.
- Test the tracking flow end-to-end: create a shipment in admin, then track it
  from the public site with its tracking number.

## Building the package (done on the dev machine)

```powershell
git checkout shipfreeway
composer install --no-dev --optimize-autoloader   # in a clean export, not your dev copy
# zip everything except: .git, node_modules, tests, .env*, dist
```

The build used for handover is produced by `tools/build_deploy_package.ps1`
(see repo) and lands in `dist/`.
