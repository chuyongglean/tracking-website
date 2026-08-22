-- Freeway Shipments production branding.
-- Run AFTER `php artisan migrate` + setup_local.sql (or on an existing
-- database) to point the site identity at the client's brand.
--
-- Mail from-address/name come from .env (MAIL_FROM_*); they can also be set
-- later in Admin > Settings > Email Settings.

-- website_theme is the orange palette shared by this repo's client branches
-- (themes/purposeTheme/assets/css/orange.css for the front end,
-- dash/css/orange.css for the admin). Both files must exist for the value to
-- be safe -- the admin layout falls back to atlantis.min.css if its copy is
-- missing, which is what stops a half-applied theme blanking the panel.
UPDATE settings SET
  website_theme = 'orange.css',
  site_name     = 'Freeway Shipments',
  site_title    = 'Freeway Shipments - Global Shipping & Tracking',
  description   = 'Freeway Shipments - global logistics, freight and shipment tracking.',
  contact_email = 'hello@freewayshipments.com',
  site_address  = 'https://freewayshipments.com',
  install_type  = 'Domain'
WHERE id = 1;
