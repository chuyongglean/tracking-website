-- Logistics Experts Mail production branding.
-- Run AFTER `php artisan migrate` + setup_local.sql (or on an existing
-- database) to point the site identity at the client's brand.
--
-- Mail from-address/name come from .env (MAIL_FROM_*); they can also be set
-- later in Admin > Settings > Email Settings.

UPDATE settings SET
  site_name     = 'Logistics Experts Mail',
  site_title    = 'Logistics Experts Mail - Global Shipping & Tracking',
  description   = 'Logistics Experts Mail - global logistics, freight and shipment tracking.',
  contact_email = 'hello@logisticsexpertsmail.com',
  site_address  = 'https://logisticsexpertsmail.com',
  install_type  = 'Domain'
WHERE id = 1;
