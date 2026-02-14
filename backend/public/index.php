<?php
// Simple PHP router for interview task (no framework).
// Run with: php -S 127.0.0.1:8080 -t public
declare(strict_types=1);

require __DIR__ . '/../src/bootstrap.php';
require_once __DIR__ . '/../src/cache.php';

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/';
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

header('Content-Type: application/json; charset=utf-8');
/* Handle CORS */

// Specify domains from which requests are allowed
header('Access-Control-Allow-Origin: *');

// Specify which request methods are allowed
header('Access-Control-Allow-Methods: PUT, GET, POST, DELETE, OPTIONS');

// Additional headers which may be sent along with the CORS request
header('Access-Control-Allow-Headers: X-Requested-With,Authorization,Content-Type');

// Set the age to 1 day to improve speed/caching.
header('Access-Control-Max-Age: 86400');

if ($path === '/health') {
    echo json_encode(['ok' => true, 'ts' => time(), 'token_hint' => 'CAND-B0TS']);
    exit;
}

if ($path === '/api/orders' && $method === 'GET') {
    require __DIR__ . '/../src/orders.php';
    exit;
}

// 404
http_response_code(404);
echo json_encode(['error' => 'Not Found', 'path' => $path]);
