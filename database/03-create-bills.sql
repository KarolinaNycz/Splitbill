CREATE TABLE IF NOT EXISTS bills (
    id BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    user_id INTEGER NOT NULL REFERENCES users (id) ON DELETE CASCADE,
    name VARCHAR(150) NOT NULL,
    people_count INTEGER NOT NULL CHECK (people_count > 0),
    total_amount NUMERIC(12, 2) NOT NULL CHECK (total_amount > 0),
    created_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE INDEX IF NOT EXISTS bills_user_history_idx
    ON bills (user_id, created_at DESC, id DESC);
