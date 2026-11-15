-- Logistics Experts Mail production branding.
-- Run AFTER `php artisan migrate` + setup_local.sql (or on an existing
-- database) to point the site identity at the client's brand.
--
-- Mail from-address/name come from .env (MAIL_FROM_*); they can also be set
-- later in Admin > Settings > Email Settings.

-- website_theme names a file in two directories, and gold.css exists in both:
--
--   dash/css/gold.css                        the admin skin (layouts/app.blade.php,
--                                            app1.blade.php), built from
--                                            atlantis.min.css with the accent
--                                            mapped to gold
--   themes/purposeTheme/assets/css/gold.css  the purposeTheme skin
--                                            (layouts/dash.blade.php), built
--                                            from blue.css the same way
--
-- The admin gold sits one shade deeper than the public site's accent: its main
-- colour is #a16207 (Tailwind yellow-700), so white button text clears 4.5:1.
-- The public pages use the bright #facc15 with navy text instead.
UPDATE settings SET
  website_theme = 'gold.css',
  site_name     = 'Logistics Experts Mail',
  site_title    = 'Logistics Experts Mail - Global Shipping & Tracking',
  description   = 'Logistics Experts Mail - global logistics, freight and shipment tracking.',
  contact_email = 'hello@logisticsexpertsmail.com',
  site_address  = 'https://logisticsexpertsmail.com',
  install_type  = 'Domain'
WHERE id = 1;
