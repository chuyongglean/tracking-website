-- Pacific Starship production branding.
-- Run AFTER `php artisan migrate` + setup_local.sql (or on an existing
-- database) to point the site identity at the client's brand.
-- Replace pacificstarship.com with the client's real domain before running.
--
-- Mail from-address/name come from .env (MAIL_FROM_*); they can also be set
-- later in Admin > Settings > Email Settings.

UPDATE settings SET
  site_name     = 'Pacific Starship',
  site_title    = 'Pacific Starship Logistics - Global Shipping & Tracking',
  description   = 'Pacific Starship - global logistics, freight and shipment tracking.',
  contact_email = 'support@pacificstarship.com',
  site_address  = 'https://pacificstarship.com',
  install_type  = 'Domain'
WHERE id = 1;
