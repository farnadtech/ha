<?php
/**
 * Emergency Update Script
 * بعد از استفاده حتماً حذف کنید
 */

if (!isset($_GET['token']) || $_GET['token'] !== 'harajino_emergency_2026') {
    die('<div style="font-family:Tahoma;padding:40px;color:red">unauthorized</div>');
}

$rootDir = dirname(__DIR__);
$updatesDir = $rootDir . '/storage/updates';
$zips = glob($updatesDir . '/*.zip') ?: [];

$zipName = $_GET['zip'] ?? '';
$version = $_GET['v'] ?? '';
$confirm = isset($_GET['confirm']);

// نمایش لیست
if (!$zipName || !$version) {
    echo '<!DOCTYPE html><html dir="rtl"><head><meta charset="UTF-8">
    <style>body{font-family:Tahoma;padding:40px;background:#f5f5f5}
    .card{background:#fff;padding:24px;border-radius:12px;box-shadow:0 2px 8px rgba(0,0,0,.1);max-width:700px;margin:0 auto}
    h2{color:#1a1a2e}table{width:100%;border-collapse:collapse;margin-top:16px}
    td,th{padding:10px 14px;border:1px solid #e5e7eb;text-align:right}th{background:#f9fafb}
    .btn{background:#135bec;color:#fff;padding:6px 16px;border-radius:6px;text-decoration:none;font-size:13px}
    input{padding:6px 10px;border:1px solid #ccc;border-radius:6px;width:120px}
    </style></head><body><div class="card">
    <h2>🔧 Emergency Update</h2>';

    if (empty($zips)) {
        echo '<p style="color:red">هیچ فایل zip در storage/updates/ یافت نشد.</p>';
    } else {
        echo '<table><tr><th>فایل</th><th>حجم</th><th>نسخه</th><th>نصب</th></tr>';
        foreach ($zips as $zip) {
            $name = basename($zip);
            $size = filesize($zip);
            $sizeMB = $size > 0 ? round($size / 1024 / 1024, 1) . ' MB' : '<span style="color:red">0 (ناقص!)</span>';
            // تلاش برای خواندن نسخه از نام فایل
            $guessVersion = '';
            if (preg_match('/(\d+\.\d+\.\d+)/', $name, $m)) $guessVersion = $m[1];
            $token = urlencode($_GET['token']);
            echo "<tr>
                <td>{$name}</td>
                <td>{$sizeMB}</td>
                <td><input type='text' id='v_{$name}' value='{$guessVersion}' placeholder='1.3.36'></td>
                <td><a class='btn' href='#' onclick=\"var v=document.getElementById('v_{$name}').value;if(!v){alert('نسخه را وارد کنید');return false;}window.location='?token={$token}&zip={$name}&v='+v+'&confirm=1';return false;\">نصب</a></td>
            </tr>";
        }
        echo '</table>';
    }
    echo '<p style="margin-top:20px;font-size:12px;color:#999">اگر حجم zip صفر است، فایل را دوباره آپلود کنید.</p>';
    echo '</div></body></html>';
    exit;
}

// اجرای نصب
if (!preg_match('/^\d+\.\d+\.\d+/', $version)) {
    die('نسخه معتبر نیست: ' . htmlspecialchars($version));
}

$zipPath = $updatesDir . '/' . basename($zipName);
if (!file_exists($zipPath)) {
    die('فایل zip یافت نشد: ' . htmlspecialchars($zipName));
}

if (filesize($zipPath) < 1000) {
    die('فایل zip ناقص است (حجم خیلی کم). دوباره آپلود کنید.');
}

echo '<!DOCTYPE html><html dir="rtl"><head><meta charset="UTF-8">
<style>body{font-family:Tahoma;padding:40px;background:#f5f5f5}
.card{background:#fff;padding:24px;border-radius:12px;box-shadow:0 2px 8px rgba(0,0,0,.1);max-width:700px;margin:0 auto}
.ok{color:green}.err{color:red}
.log{background:#1e1e2e;color:#a6e3a1;padding:16px;border-radius:8px;font-family:monospace;font-size:12px;white-space:pre-wrap;margin:12px 0}
</style></head><body><div class="card">
<h2>🔧 نصب آپدیت ' . htmlspecialchars($version) . '</h2>';

$log = [];

// Extract
$zip = new ZipArchive();
$result = $zip->open($zipPath);
if ($result !== true) {
    echo '<p class="err">خطا در باز کردن zip: کد ' . $result . '</p></div></body></html>';
    exit;
}

$extracted = 0;
$skipped = 0;
for ($i = 0; $i < $zip->numFiles; $i++) {
    $name = str_replace('\\', '/', $zip->getNameIndex($i));
    if (!$name || str_ends_with($name, '/') || $name === 'manifest.json' || str_contains($name, '..')) { $skipped++; continue; }
    $basename = basename($name);
    if (empty($basename)) { $skipped++; continue; }

    $target = $rootDir . '/' . $name;
    $targetDir = dirname($target);
    if (!is_dir($targetDir)) mkdir($targetDir, 0755, true);
    $content = $zip->getFromIndex($i);
    if ($content === false) { $skipped++; continue; }
    file_put_contents($target, $content);
    $extracted++;
}
$zip->close();
$log[] = "✓ {$extracted} فایل extract شد ({$skipped} skip)";

// version.json
file_put_contents($rootDir . '/version.json', json_encode([
    'version'     => $version,
    'released_at' => date('Y-m-d'),
], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
$log[] = "✓ version.json → {$version}";

// cache clear
$viewDir = $rootDir . '/storage/framework/views';
$cleared = 0;
if (is_dir($viewDir)) {
    foreach (glob($viewDir . '/*.php') as $f) { @unlink($f); $cleared++; }
}
foreach (['config.php', 'routes-v7.php', 'services.php', 'packages.php'] as $cf) {
    @unlink($rootDir . '/bootstrap/cache/' . $cf);
}
if (function_exists('opcache_reset')) @opcache_reset();
$log[] = "✓ cache پاک شد ({$cleared} view file)";

@unlink($zipPath);
$log[] = "✓ zip حذف شد";

echo '<div class="log">' . implode("\n", $log) . '</div>';
echo '<p class="ok" style="font-size:18px;font-weight:bold">✓ آپدیت موفق!</p>';
echo '<p><a href="../admin/update" style="color:#135bec">→ صفحه آپدیت</a> | <a href="../admin/dashboard" style="color:#135bec">→ داشبورد</a></p>';
echo '<p style="color:red;font-size:12px;margin-top:16px">⚠️ این فایل را از سرور حذف کنید!</p>';
echo '</div></body></html>';
