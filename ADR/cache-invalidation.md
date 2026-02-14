# ADR: Cache Invalidation for /api/orders

- Candidate: CAND-B0TS
- Date: YYYY-MM-DD

## Context

Briefly describe the API, data freshness needs, and traffic patterns.

## Options Considered

1) TTL-based cache (per key)
2) Tag-based cache invalidation
3) Event-driven invalidation on write (pub/sub)
4) No cache (DB + indexes only)

## Decision

We choose: Tag-based Invalidation with a fallback TTL.

## Rationale (Criteria)

- Simplicity: Can be implemented using simple key-value store, like file base stores without any heavy systems like
  message brokers
- Staleness risk: Low. Users see their changes reflected almost immediately after an "Update" action triggers a tag
  purge.
- DB offload: Significantly reduces repeated complex JOIN and WHERE operations on the SQLite file.
- Deployment/Ops Complexity: Since this task uses a standard PHP/SQLite setup, a Tag-based approach is middle-ground.
  Unlike a simple TTL (which requires zero logic), tagging requires a cache driver that supports grouping (like Redis or
  a custom database-backed cache table). However, it avoids the massive ops overhead of a distributed Event Bus (
  Kafka/RabbitMQ). It keeps the logic within the application layer, making it easy to deploy via standard Git-flow
  without needing new infrastructure.
- Failure Modes:
    - Invalidation Miss: If an update occurs but the "purge tag" command fails, the user sees stale data. We mitigate
      this with a TTL (Time-to-Live) fallback (e.g., 5-10 minutes) so the cache eventually self-heals.
    - Cache Stampede: If a high-traffic tag is cleared, multiple concurrent requests might hit the SQLite database at
      once. We handle this by ensuring the underlying DB queries are optimized with proper indexes, ensuring the "cache
      miss" isn't catastrophic.
- Precision: By tagging cache entries with user_{id}, we can clear only the relevant data when an order is updated,
  rather than clearing the entire global cache or waiting for a TTL to expire.

## When NOT to use this choice (Anti-case)

Do not use this if the application scales to a multi-node environment without a shared cache (like Redis). If each PHP
instance has its own local file cache, tagging will only clear the cache on the specific node that processed the write,
leading to inconsistent data across the cluster.

## Rollback Plan
- Kill Switch: Implement a CACHE_ENABLED=false environment variable to bypass the cache layer entirely.

- TTL Fallback: If the invalidation logic fails, the 5-minute TTL ensures the system eventually recovers itself without manual intervention.

## Implementation Notes

- Keys: orders:user_{id}:page_{n}:limit_{x}
- Tags: user_{id}
- Invalidation Triggers:
    - POST /api/orders (New order) → Purge user_{id}
    - PATCH /api/orders/{id} (Update note/status) → Purge user_{id}
- TTL: 300 seconds (Hard limit to prevent permanent staleness).
