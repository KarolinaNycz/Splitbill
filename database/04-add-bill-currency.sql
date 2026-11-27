ALTER TABLE bills
    ADD COLUMN IF NOT EXISTS currency VARCHAR(3) NOT NULL DEFAULT 'PLN'
    CONSTRAINT bills_currency_check CHECK (currency IN ('PLN', 'EUR', 'USD', 'GBP', 'CHF'));
