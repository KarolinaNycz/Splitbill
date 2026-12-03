CREATE TABLE IF NOT EXISTS expense_group_members (
    group_id BIGINT NOT NULL REFERENCES expense_groups (id) ON DELETE CASCADE,
    user_id INTEGER NOT NULL REFERENCES users (id) ON DELETE CASCADE,
    PRIMARY KEY (group_id, user_id)
);

CREATE INDEX IF NOT EXISTS expense_group_members_user_idx
    ON expense_group_members (user_id, group_id);

CREATE TABLE IF NOT EXISTS group_expenses (
    id BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    group_id BIGINT NOT NULL REFERENCES expense_groups (id) ON DELETE CASCADE,
    payer_id INTEGER NOT NULL REFERENCES users (id),
    name VARCHAR(150) NOT NULL,
    total_cents BIGINT NOT NULL CHECK (total_cents > 0),
    currency CHAR(3) NOT NULL CHECK (currency IN ('PLN', 'EUR', 'USD', 'GBP', 'CHF')),
    created_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE INDEX IF NOT EXISTS group_expenses_group_idx
    ON group_expenses (group_id, created_at DESC, id DESC);

CREATE TABLE IF NOT EXISTS group_expense_shares (
    expense_id BIGINT NOT NULL REFERENCES group_expenses (id) ON DELETE CASCADE,
    user_id INTEGER NOT NULL REFERENCES users (id),
    amount_cents BIGINT NOT NULL CHECK (amount_cents >= 0),
    PRIMARY KEY (expense_id, user_id)
);
