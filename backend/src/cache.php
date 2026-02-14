<?php

class Cache {
    private $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    /**
     * Retrieve item from cache. Returns null if missing or expired.
     */
    public function get(string $key) {
        // 1. Garbage collect (optional: can also be done via cron/probabilistically)
        $this->cleanup();

        // 2. Fetch valid key
        $stmt = $this->pdo->prepare("SELECT value FROM cache WHERE key = :key AND expires_at > :now");
        $stmt->execute([':key' => $key, ':now' => time()]);

        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        return $result ? unserialize($result['value']) : null;
    }

    /**
     * Store item with TTL and an optional Tag (e.g., 'user_1').
     */
    public function put(string $key, $value, int $ttlSeconds, ?string $tag = null): void {
        $expiresAt = time() + $ttlSeconds;
        $serialized = serialize($value);

        // SQLite 'INSERT OR REPLACE' is atomic and handles updates automatically
        $sql = "INSERT OR REPLACE INTO cache (key, value, expires_at, tag) VALUES (:key, :value, :expires, :tag)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':key' => $key,
            ':value' => $serialized,
            ':expires' => $expiresAt,
            ':tag' => $tag
        ]);
    }

    /**
     * Invalidate all cache entries associated with a specific tag.
     * This is the core of your "Tag-based" strategy.
     */
    public function forgetByTag(string $tag): void {
        $stmt = $this->pdo->prepare("DELETE FROM cache WHERE tag = :tag");
        $stmt->execute([':tag' => $tag]);
    }

    /**
     * Helper to remove expired records so the DB doesn't grow infinitely.
     */
    private function cleanup(): void {
        // Run with 1% probability to avoid hitting DB on every request
        if (rand(1, 100) === 1) {
            $this->pdo->exec("DELETE FROM cache WHERE expires_at < " . time());
        }
    }
}
