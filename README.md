# Pacific Starship Logistics

Laravel-based shipment tracking site branded for **Pacific Starship** (client
deployment on Spaceship hosting). Visitors track shipments by tracking number;
admins manage shipments, statuses and site content from the admin panel.

## Stack

- PHP 8.1+ (built against 8.3), Laravel 8, Livewire, MySQL 5.7+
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

Admin panel: `/adminlogin/roddylogin`

## Branding

Site name, title and contact details live in the `settings` DB row (editable in
Admin > Settings). Logos and favicons live in `temp/custom/images/`
(`logo.svg`, `logo-light.svg`, `favicon.png`). Production branding values:
[update/pacificstarship_branding.sql](update/pacificstarship_branding.sql).

## Deployment

See [DEPLOY-SPACESHIP.md](DEPLOY-SPACESHIP.md) for the step-by-step Spaceship
hosting deployment guide. Production env template: [.env.spaceship](.env.spaceship).
