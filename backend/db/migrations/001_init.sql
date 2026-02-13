PRAGMA journal_mode=WAL;

CREATE TABLE IF NOT EXISTS orders
(
    id         INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id    INTEGER NOT NULL,
    total      REAL    NOT NULL,
    created_at TEXT    NOT NULL
);

CREATE TABLE IF NOT EXISTS order_items
(
    id       INTEGER PRIMARY KEY AUTOINCREMENT,
    order_id INTEGER NOT NULL,
    sku      TEXT    NOT NULL,
    qty      INTEGER NOT NULL DEFAULT 1
);

CREATE TABLE IF NOT EXISTS payments
(
    id       INTEGER PRIMARY KEY AUTOINCREMENT,
    order_id INTEGER NOT NULL,
    method   TEXT,
    status   TEXT
);

CREATE TABLE IF NOT EXISTS migrations
(
    id         INTEGER PRIMARY KEY AUTOINCREMENT,
    filename       TEXT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);
INSERT INTO migrations (filename)
values ('001_init.sql');

-- NOTE: Intentionally no indexes other than PKs to provoke slow plans.
