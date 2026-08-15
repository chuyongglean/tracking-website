# RealTime Logistics Moves

Laravel-based shipment tracking site branded for **RealTime Logistics Moves**
(client deployment on Spaceship hosting, domain
`realtimelogisticsmoves.com`). Visitors track shipments by tracking number;
admins manage shipments, statuses and site content from the admin panel.

## Stack

- PHP 8.1+ (dependencies pinned to a PHP 8.2 platform for shared hosting),
  Laravel 8, Livewire, MySQL 5.7+
- Front-end assets are pre-built and committed (no npm build required to deploy)

## Local development

```bash
composer install
cp .env.example .env          # set DB_* to a local MySQL database
php artisan key:generate
php artisan migrate
# add v5 columns + required singleton rows (settings, settings_conts, terms):
mysql -u <user> -p <db> < update/setup_local.sql
php create_local_accounts.php # local admin + user accounts
php artisan serve
```

Admin panel: `/adminlogin/motioncodes`

## Branding

Site name, title and contact details live in the `settings` DB row (editable in
Admin > Settings). Logos and favicons live in `temp/custom/images/`
(`logo.svg`, `logo-light.svg`, `favicon.png`). Production branding values:
[update/realtimelogisticsmoves_branding.sql](update/realtimelogisticsmoves_branding.sql).

The favicons and `logo.png` are rasterised from the two SVGs — regenerate them
with `pwsh tools/build_brand_images.ps1` after editing either wordmark.

## Deployment

See [DEPLOY-SPACESHIP.md](DEPLOY-SPACESHIP.md) for the step-by-step Spaceship
hosting deployment guide. Production env template: [.env.spaceship](.env.spaceship).
