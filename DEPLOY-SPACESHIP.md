# Deploying RealTime Logistics Moves to Spaceship hosting

Guide for deploying this site to a Spaceship (spaceship.com) shared hosting
plan. Spaceship's web hosting uses a cPanel-style panel with File Manager,
MySQL Databases, phpMyAdmin and (on most plans) a Terminal.

## 0. Prerequisites

- The client's domain connected to the hosting plan (DNS pointed at Spaceship).
- PHP **8.1 or higher** selected for the domain (PHP Selector / MultiPHP).
- The deploy package `realtimelogisticsmoves-deploy.zip` (built from this branch with
  `vendor/` included — see "Building the package" below), or this repo cloned
  via Terminal + `composer install --no-dev`.

## 1. Upload the files

1. In the hosting panel, open **File Manager** and go to the domain's document
   root (usually `public_html/`).
2. Upload `realtimelogisticsmoves-deploy.zip` and **Extract** it there.
3. Delete the zip after extraction.

> The app serves from the project root via `index.php` / `.htaccess` (no
> separate `public/` docroot step is needed for this script).

## 2. Create the database

1. Open **MySQL Databases** in the panel.
2. Create a database and a user, and add the user to the database with **All
   Privileges**. Note all three values — the panel prefixes them with the
   account name.

## 3. Configure the environment

1. In File Manager, copy `.env.spaceship` to `.env`.
2. Fill in every `CHANGE-ME`:
   - `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` from step 2.
   - `APP_URL` — already set to `https://realtimelogisticsmoves.com`.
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

1. `update/setup_local.sql` — adds v5 columns and the required singleton rows
   (`settings`, `settings_conts`, `terms_privacies`).
2. `update/realtimelogisticsmoves_branding.sql` — sets the RealTime Logistics Moves site
   name, title and contact details (**edit the domain in the file first**).

```bash
mysql -u DB_USER -p DB_NAME < update/setup_local.sql
mysql -u DB_USER -p DB_NAME < update/realtimelogisticsmoves_branding.sql
```

## 5. Create the admin account

Edit `create_local_accounts.php` first — change the email/password from the
local defaults to the client's real admin credentials — then:

```bash
php create_local_accounts.php
rm create_local_accounts.php   # remove it from the server afterwards
```

Admin panel URL: `https://<domain>/adminlogin/motioncodes`

## 6. Finish and verify

```bash
php artisan storage:link 2>/dev/null || true
php artisan config:clear && php artisan view:clear && php artisan cache:clear
```

- Ensure `storage/` and `bootstrap/cache/` are writable (755/775).
- Enable **AutoSSL / Let's Encrypt** for the domain in the panel.
- Visit the site: home page shows the RealTime Logistics Moves branding.
- Log in to the admin panel, then in **Settings**:
  - upload the logo/favicon if the client wants panel-managed images,
  - fill in Email Settings (SMTP) and test a notification,
  - review timezone, currency and social links.
- Test the tracking flow end-to-end: create a shipment in admin, then track it
  from the public site with its tracking number.

## Building the package (done on the dev machine)

```powershell
git checkout realtimelogisticsmoves
composer install --no-dev --optimize-autoloader   # in a clean export, not your dev copy
# zip everything except: .git, node_modules, tests, .env*, dist
```

The build used for handover is produced by `tools/build_deploy_package.ps1`
(see repo) and lands in `dist/`.
