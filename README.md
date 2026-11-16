# Logistics Experts Mail

Laravel-based shipment tracking site branded for **Logistics Experts Mail**
(domain `logisticsexpertsmail.com`, not deployed yet). Visitors track shipments by tracking number;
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
[update/logisticsexpertsmail_branding.sql](update/logisticsexpertsmail_branding.sql).

The favicons and `logo.png` are rasterised from the two SVGs - regenerate them
with `powershell -File tools/build_brand_images.ps1` after editing either
wordmark (Windows PowerShell 5.1: PowerShell 7 does not resolve the script's
`[Drawing.*]` type names).

Brand colours: navy (`primary`) for structure and gold (`accent`) for calls to
action. Gold is Tailwind yellow up to 500 and one step deeper from 600
(`#a16207`) so white text on `accent-600` stays readable; gold buttons and
pills carry navy text. The admin skin is `gold.css` (see the branding SQL).
In-transit statuses are gold and Custom Hold is orange, so the two never look
alike. Tracking codes start with the first two letters of the site name
(`LO`). Live chat is Chatway, with the client's own widget ID (`vRfSxS07YqMV`) in
`resources/views/layouts/livechat.blade.php`; public pages only.

Photos: every photograph on the site is free Pexels stock with no brand
painted on it; [IMAGE-SOURCES.md](IMAGE-SOURCES.md) lists each file and its
source. **Do not run `tools/relettering/letter.py --write` on this site**: it
paints a name onto the template's own hero, container and truck plates and
saves them over `hero/motion-2`, `feature/container-hoist` and
`feature/freight-road`, replacing this site's photos.

For the next client of this repo, three more scripts do the rest of a rebrand:
`python tools/build_admin_skin.py <colour>` writes the admin colour skin into
both theme directories, `python tools/relettering/letter.py --write` repaints
the brand name that sits in the pixels of three photos, and
`tools/server_deploy.sh` is the tested server-side install.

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
