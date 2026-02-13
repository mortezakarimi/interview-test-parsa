<?php
declare(strict_types=1);

date_default_timezone_set('UTC');

$dbFile = __DIR__ . '/../db/orders.sqlite';
$initSql = __DIR__ . '/../db/migrations/001_init.sql';
$migration_files = __DIR__ . '/../db/migrations/';
if (!file_exists($dbFile)) {
    // Initialize DB
    $pdo = new PDO('sqlite:' . $dbFile);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $sql = file_get_contents($initSql);
    $pdo->exec($sql);
} else {
    $pdo = new PDO('sqlite:' . $dbFile);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // auto run migrations that not run in the database
    $executedMigrations = $pdo->query("SELECT filename FROM migrations")->fetchAll(PDO::FETCH_COLUMN);
    $notExecutedMigrations = array_diff(scandir($migration_files), array('.', '..'), $executedMigrations);
    foreach ($notExecutedMigrations as $migration) {
        $sql = file_get_contents($migration_files . $migration);
        $pdo->exec($sql);
        $pdo->exec("INSERT INTO migrations (filename) VALUES ('" . $migration . "')");
    }
}
// Very naive cache stub (to be replaced/improved by candidate)
function cache_get(string $key): ?string
{
    $f = sys_get_temp_dir() . '/cache_' . md5($key) . '.txt';
    if (file_exists($f) && (time() - filemtime($f) < 10)) {
        return file_get_contents($f);
    }
    return null;
}

function cache_set(string $key, string $value): void
{
    $f = sys_get_temp_dir() . '/cache_' . md5($key) . '.txt';
    file_put_contents($f, $value);
}

$GLOBALS['pdo'] = $pdo;
