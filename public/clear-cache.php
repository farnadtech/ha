<?php
// فقط برای ادمین — بعد از استفاده حذف کنید
if (!isset($_GET['token']) || $_GET['token'] !== 'harajino_clear_2026') {
    die('unauthorized');
}

$cleared = 0;

// پاک کردن view cache
$viewDir = __DIR__ . '/../storage/framework/views';
if (is_dir($viewDir)) {
    foreach (glob($viewDir . '/*.php') as $f) {
        @unlink($f);
        $cleared++;
    }
}

// پاک کردن bootstrap cache
foreach (['config.php', 'routes-v7.php', 'services.php', 'packages.php'] as $cf) {
    if (@unlink(__DIR__ . '/../bootstrap/cache/' . $cf)) $cleared++;
}

// opcache
if (function_exists('opcache_reset')) {
    opcache_reset();
}

echo "✓ Cache cleared: {$cleared} files";
