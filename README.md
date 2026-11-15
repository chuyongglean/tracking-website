# Logistics Experts Mail

Laravel-based shipment tracking site branded for **Logistics Experts Mail**
(domain `logisticsexpertsmail.com`). Visitors track shipments by tracking
number; admins manage shipments, statuses and site content from the admin panel.

## Stack

- PHP 8.1+, Laravel 8, Livewire 2, MySQL 5.7+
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
(`logo.svg`, `logo-light.svg`, `logo.png`, `favicon.png`, `favicon-64.png`),
plus `favicon.ico` at the project root. Production branding values:
[update/logisticsexpertsmail_branding.sql](update/logisticsexpertsmail_branding.sql).

Tracking codes start with the first two letters of the site name, so new
shipments get the `LO` prefix.

Live chat (Chatway) is switched off until this site has its own widget ID; see
`resources/views/layouts/livechat.blade.php`.

## Deployment

Production env template: [.env.hostinger](.env.hostinger). Copy it to `.env` on
the server, fill in the `CHANGE-ME` values, then run `php artisan key:generate`
and `update/logisticsexpertsmail_branding.sql`.
