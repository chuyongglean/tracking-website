# Freeway Shipments

Laravel-based shipment tracking site branded for **Freeway Shipments**
(client deployment on Spaceship hosting, domain
`freewayshipments.com`). Visitors track shipments by tracking number;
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
[update/freewayshipments_branding.sql](update/freewayshipments_branding.sql).

The favicons and `logo.png` are rasterised from the two SVGs - regenerate them
with `pwsh tools/build_brand_images.ps1` after editing either wordmark.

## Home page content

Every picture and every piece of copy on the home page is editable at
**Admin > Settings > Home Page**. The fields are declared once in
[config/homepage.php](config/homepage.php); the page reads them through
`App\Support\HomepageContent` (shared with all views as `$hp`) and the admin
form is generated from the same list, so making something else editable is one
entry in that file.

Nothing is written to the database until an admin changes something: the
`default` in the registry is what the page renders, uploads land in
`storage/app/public/homepage/`, and Reset deletes the override row rather than
writing the original back. Testimonials, FAQs and the terms/privacy text stay
where they were, under Admin > Settings > Front Page Content.

## Deployment

See [DEPLOY-SPACESHIP.md](DEPLOY-SPACESHIP.md) for the step-by-step Spaceship
hosting deployment guide. Production env template: [.env.spaceship](.env.spaceship).
