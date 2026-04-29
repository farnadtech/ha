<?php
header('Content-Type: text/plain; charset=utf-8');

$envFile = __DIR__ . '/../.env';
$env = [];
foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
    if (strpos(trim($line), '#') === 0) continue;
    if (strpos($line, '=') !== false) {
        [$key, $val] = explode('=', $line, 2);
        $env[trim($key)] = trim($val, " \t\n\r\0\x0B\"'");
    }
}
$pdo = new PDO("mysql:host={$env['DB_HOST']};port={$env['DB_PORT']};dbname={$env['DB_DATABASE']};charset=utf8", $env['DB_USERNAME'], $env['DB_PASSWORD']);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

echo "=== Categories is_active status ===\n";
$cats = $pdo->query("SELECT id, name, is_active FROM categories")->fetchAll(PDO::FETCH_OBJ);
foreach ($cats as $c) {
    echo "ID:{$c->id} | name:{$c->name} | is_active:{$c->is_active}\n";
}

echo "\n=== Fixing: Setting all categories is_active = 1 ===\n";
$affected = $pdo->exec("UPDATE categories SET is_active = 1 WHERE is_active = 0 OR is_active IS NULL");
echo "Updated {$affected} categories\n";

echo "\n=== Verify ===\n";
$cats = $pdo->query("SELECT id, name, is_active FROM categories")->fetchAll(PDO::FETCH_OBJ);
foreach ($cats as $c) {
    echo "ID:{$c->id} | name:{$c->name} | is_active:{$c->is_active}\n";
}

echo "\nDone! Refresh your site now.\n";
