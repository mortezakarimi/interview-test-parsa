<?php
declare(strict_types=1);

$pdo = $GLOBALS['pdo'];

// --- Deliberate issues below (for the candidate to find & fix) ---
// 1) No proper WHERE index on created_at (SQLite allows indexes but we didn't add).
$userId = isset($_GET['user_id']) ? (int)$_GET['user_id'] : 1;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$per = isset($_GET['per_page']) ? max(1, min(100, (int)$_GET['per_page'])) : 20;

$start = $_GET['start'] ?? null;
$end = $_GET['end'] ?? null;


$cache = new Cache($pdo);
// Very naive cache key (candidates should redesign invalidation)
$cacheKey = "orders:u{$userId}:p{$page}:per{$per}:s{$start}:e{$end}";
$tag = "user_{$userId}"; // The Tag for invalidation

if ($orders = $cache->get($cacheKey)) {
    header('X-Cache: HIT');
    echo $orders;
    return;
}

// Build base SQL (inefficient on purpose)
$sql = "SELECT o.id, o.user_id, o.total, o.created_at,
       json_object(
            'method', p.method, 
            'status', p.status
        ) as payment,
       (SELECT COUNT(id) FROM order_items WHERE order_id = o.id) as items_count  
FROM orders o
    INNER JOIN (
    SELECT id 
    FROM orders
    WHERE user_id = :uid
    ORDER BY created_at DESC, id DESC -- Stable sort!
    LIMIT :limit OFFSET :offset
) AS ids ON o.id = ids.id
    LEFT JOIN payments p ON o.id = p.order_id WHERE user_id = :uid";

$params = [':uid' => $userId];

if ($start) {
    $sql .= " AND created_at >= :start"; // no index -> slow
    $params[':start'] = $start;
}
if ($end) {
    $sql .= " AND created_at <= :end";   // no index -> slow
    $params[':end'] = $end;
}

// BAD: sorting on computed expression (just to be nasty)
// We'll simply sort by created_at ASC, but candidate can consider different sort orders.
$sql .= " ORDER BY created_at ASC, o.id ASC";


$offset = ($page - 1) * $per;
$params[':offset'] = $offset;
$params[':limit'] = $per;

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
foreach ($rows as &$r) {
    if (!empty($r['payment'])) {
        $r['payment'] = json_decode($r['payment'], true);
    } else {
        // Handle cases where no payment exists (LEFT JOIN returns null)
        $r['payment'] = ['method' => null, 'status' => null];
    }
}
// Fake delay to exaggerate slowness
usleep(50000); // 50ms

$out = json_encode([
    'token_hint' => 'CAND-B0TS',
    'page' => $page,
    'per_page' => $per,
    'count' => count($rows),
    'data' => $rows
], JSON_UNESCAPED_UNICODE);

$cache->put($cacheKey, $out, 300, $tag);
header('X-Cache: MISS');
echo $out;
