-- ShipFreeway production branding.
-- Run AFTER `php artisan migrate` + setup_local.sql (or on an existing
-- database) to point the site identity at the client's brand.
--
-- Mail from-address/name come from .env (MAIL_FROM_*); they can also be set
-- later in Admin > Settings > Email Settings.

-- website_theme is 'blue.css' and that is NOT a mistake -- do not "correct" it
-- to green.css. The value names a file in two different directories and only
-- 'blue.css' resolves to the emerald skin in both:
--
--   dash/css/blue.css          does not exist, so layouts/app.blade.php and
--                              app1.blade.php special-case the name to
--                              atlantis.min.css, which is emerald (#059669).
--   themes/purposeTheme/assets/css/blue.css
--                              is emerald despite the name; it is byte-identical
--                              to that directory's green.css.
--
-- Setting 'green.css' instead would load dash/css/green.css, a stock teal skin
-- (#0e4152) that does not match this brand, while the front end stayed emerald.
-- #059669 is exactly accent-600 in the public site's Tailwind palette, so the
-- admin and the public pages land on the same green.
UPDATE settings SET
  website_theme = 'blue.css',
  site_name     = 'ShipFreeway',
  site_title    = 'ShipFreeway - Global Shipping & Tracking',
  description   = 'ShipFreeway - global logistics, freight and shipment tracking.',
  contact_email = 'info@shipfreeway.com',
  site_address  = 'https://shipfreeway.com',
  install_type  = 'Domain'
WHERE id = 1;
