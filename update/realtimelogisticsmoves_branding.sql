-- RealTime Logistics Moves production branding.
-- Run AFTER `php artisan migrate` + setup_local.sql (or on an existing
-- database) to point the site identity at the client's brand.
--
-- Mail from-address/name come from .env (MAIL_FROM_*); they can also be set
-- later in Admin > Settings > Email Settings.

UPDATE settings SET
  site_name     = 'RealTime Logistics Moves',
  site_title    = 'RealTime Logistics Moves - Global Shipping & Tracking',
  description   = 'RealTime Logistics Moves - global logistics, freight and shipment tracking.',
  contact_email = 'hello@realtimelogisticsmoves.com',
  site_address  = 'https://realtimelogisticsmoves.com',
  install_type  = 'Domain'
WHERE id = 1;
