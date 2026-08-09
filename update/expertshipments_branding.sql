-- Expert Shipment Logistics production branding.
-- Run AFTER `php artisan migrate` + setup_local.sql (or on an existing
-- database) to point the site identity at the client's brand.
--
-- Mail from-address/name come from .env (MAIL_FROM_*); they can also be set
-- later in Admin > Settings > Email Settings.

UPDATE settings SET
  site_name     = 'Expert Shipment Logistics',
  site_title    = 'Expert Shipment Logistics - Global Shipping & Tracking',
  description   = 'Expert Shipment Logistics - global logistics, freight and shipment tracking.',
  contact_email = 'hello@expertshipmentslogistics.com',
  site_address  = 'https://expertshipmentslogistics.com',
  install_type  = 'Domain'
WHERE id = 1;
