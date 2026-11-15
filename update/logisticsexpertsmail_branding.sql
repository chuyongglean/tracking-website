-- Logistics Experts Mail production branding.
-- Run AFTER `php artisan migrate` + setup_local.sql (or on an existing
-- database) to point the site identity at the client's brand.
--
-- Mail from-address/name come from .env (MAIL_FROM_*). Admin > Settings >
-- Email Settings does nothing on this schema (the settings table has no
-- smtp_* columns), so .env is the only place outgoing mail is configured.

-- website_theme names a file in TWO directories: dash/css/ (the admin panel)
-- and themes/purposeTheme/assets/css/ (the front-end dash layout). gold.css
-- exists in both, built by `python tools/build_admin_skin.py gold` from the
-- stock emerald skins. Its main colour is #a16207, the public site's
-- accent-600, which keeps white button text at 4.9:1. Do not pick blue.css or
-- green.css here: on this repo blue.css resolves to the emerald skin and
-- dash/css/green.css is an unrelated teal one, applied to only half the panel.
UPDATE settings SET
  website_theme = 'gold.css',
  site_name     = 'Logistics Experts Mail',
  site_title    = 'Logistics Experts Mail - Global Shipping & Tracking',
  description   = 'Logistics Experts Mail - global logistics, freight and shipment tracking.',
  contact_email = 'hello@logisticsexpertsmail.com',
  site_address  = 'https://logisticsexpertsmail.com',
  install_type  = 'Domain'
WHERE id = 1;
