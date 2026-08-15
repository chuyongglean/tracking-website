-- Local setup: add v5 columns (from update/*.sql, without fragile AFTER clauses) + seed required rows.

ALTER TABLE settings
  ADD COLUMN deposit_option varchar(191) DEFAULT NULL,
  ADD COLUMN enable_kyc_registration varchar(191) DEFAULT NULL,
  ADD COLUMN return_capital tinyint(1) DEFAULT 1,
  ADD COLUMN should_cancel_plan tinyint(1) DEFAULT 1,
  ADD COLUMN auto_merchant_option varchar(191) DEFAULT 'Coinpayment',
  ADD COLUMN deposit_bonus int DEFAULT NULL,
  ADD COLUMN welcome_message text DEFAULT NULL,
  ADD COLUMN website_theme varchar(191) DEFAULT 'purpose.css',
  ADD COLUMN deduction_option varchar(191) DEFAULT 'userRequest',
  ADD COLUMN modules JSON DEFAULT NULL,
  ADD COLUMN redirect_url varchar(191) DEFAULT NULL,
  ADD COLUMN merchant_key varchar(191) DEFAULT NULL,
  ADD COLUMN credit_card_provider varchar(191) DEFAULT 'Paystack',
  ADD COLUMN theme varchar(192) DEFAULT NULL;

ALTER TABLE settings_conts
  ADD COLUMN flw_public_key varchar(191) DEFAULT NULL,
  ADD COLUMN flw_secret_key varchar(191) DEFAULT NULL,
  ADD COLUMN flw_secret_hash varchar(191) DEFAULT NULL,
  ADD COLUMN bnc_api_key varchar(191) DEFAULT NULL,
  ADD COLUMN bnc_secret_key varchar(191) DEFAULT NULL,
  ADD COLUMN purchase_code varchar(191) DEFAULT 'xxxxxx',
  ADD COLUMN telegram_bot_api varchar(191) DEFAULT NULL;

ALTER TABLE users
  ADD COLUMN kyc_id bigint DEFAULT NULL,
  ADD COLUMN usdt_address varchar(191) DEFAULT NULL;

-- Required singleton rows (id = 1).
INSERT INTO settings (id, site_name, site_title, description, contact_email, currency, scurrency, website_theme, theme, modules, created_at, updated_at)
VALUES (1, 'RealTime Logistics Moves', 'RealTime Logistics Moves - Global Shipping', 'Global logistics and shipping solutions.', 'support@realtimelogisticsmoves.test', 'USD', '$', 'orange.css', 'purposeTheme', '[]', NOW(), NOW());

INSERT INTO settings_conts (id, created_at, updated_at) VALUES (1, NOW(), NOW());

INSERT INTO terms_privacies (id, description, created_at, updated_at) VALUES (1, 'Terms and privacy placeholder.', NOW(), NOW());
