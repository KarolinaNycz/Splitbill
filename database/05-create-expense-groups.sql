CREATE TABLE IF NOT EXISTS expense_groups (
    id BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    owner_id INTEGER NOT NULL REFERENCES users (id) ON DELETE CASCADE,
    name VARCHAR(150) NOT NULL CHECK (char_length(btrim(name)) > 0),
    description VARCHAR(500),
    created_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE INDEX IF NOT EXISTS expense_groups_owner_idx
    ON expense_groups (owner_id, created_at DESC, id DESC);
