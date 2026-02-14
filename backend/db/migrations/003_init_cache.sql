CREATE TABLE IF NOT EXISTS cache (
                                     key TEXT PRIMARY KEY,
                                     value TEXT,
                                     expires_at INTEGER,
                                     tag TEXT
);

CREATE INDEX IF NOT EXISTS idx_cache_tag ON cache(tag);
CREATE INDEX IF NOT EXISTS idx_cache_expires ON cache(expires_at);
