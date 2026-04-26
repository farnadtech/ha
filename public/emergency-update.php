<?php
/**
 * Emergency Update Script
 * آپلود این فایل به public/ و باز کردن آن در مرورگر
 * بعد از استفاده حتماً حذف کنید
 */

if (!isset($_GET['token']) || $_GET['token'] !== 'harajino_emergency_2026') {
    die('<div style="font-family:Tahoma;padding:40px;color:red">unauthorized</div>');
}

$rootDir = dirname(__DIR__);
$zipName = $_GET['zip'] ?? '';

// لیست فایل‌های zip موجود
$updatesDir = $rootDir . '/storage/updates';
$zips = glob($updatesDir . '/*.zip') ?: [];

if (!$zipName) {
    echo '<html dir="rtl"><head><meta charset="UTF-8"><style>body{font-family:Tahoma;padding:40px;background:#f5f5f5}
    .card{background:#fff;padding:24px;border-radius:12px;box-shadow:0 2px 8px rgba(0,0,0,.1);max-width:600px;margin:0 auto}
    h2{color:#1a1a2e}a{color:#135bec}table{width:100%;border-collapse:collapse}td,th{padding:8px 12px;border:1px solid #e5e7eb;text-align:right}
    th{background:#f9fafb}.btn{background:#135bec;color:#fff;padding:8px 20px;border-radius:8px;text-decoration:none;display:inline-block;margin-top:8px}
    </style></head><body><div class="card">';
    echo '<h2>🔧 Emergency Update</h2>';
    echo '<p>فایل‌های zip موجود در storage/updates:</p>';
    if (empty($zips)) {
        echo '<p style="color:red">هیچ فایل zip یافت نشد. ابتدا فایل zip آپدیت را در storage/updates/ آپلود کنید.</p>';
    } else {
        echo '<table><tr><th>فایل</th><th>حجم</th><th>عملیات</th></tr>';
        foreach ($zips as $zip) {
            $name = basename($zip);
            $size = round(filesize($zip) / 1024 / 1024, 1) . ' MB';
            echo "<tr><td>{$name}</td><td>{$size}</td><td><a class='btn' href='?token=harajino_emergency_2026&zip={$name}&version={$_GET['version']}&confirm=1'>نصب</a></td></tr>";
        }
        echo '</table>';
        echo '<p style="margin-top:16px">نسخه جدید: <input type="text" id="v" placeholder="مثلاً 1.3.36" style="padding:6px;border:1px solid #ccc;border-radius:6px">';
        echo '<br><small>بعد از وارد کردن نسخه، روی نصب کلیک کنید</small></p>';
    }
    echo '</div></body></html>';
    exit;
}

if (!isset($_GET['confirm'])) {
    die('confirm required');
}

$version = trim($_GET['version'] ?? '');
if (!preg_match('/^\d+\.\d+\.\d+/', $version)) {
    die('نسخه معتبر نیست. مثال: 1.3.36');
}

$zipPath = $updatesDir . '/' . $zipName;
if (!file_exists($zipPath)) {
    die('فایل zip یافت نشد: ' . $zipName);
}

echo '<html dir="rtl"><head><meta charset="UTF-8"><style>body{font-family:Tahoma;padding:40px;background:#f5f5f5}
.card{background:#fff;padding:24px;border-radius:12px;box-shadow:0 2px 8px rgba(0,0,0,.1);max-width:700px;margin:0 auto}
.ok{color:green}.err{color:red}.log{background:#1e1e2e;color:#a6e3a1;padding:16px;border-radius:8px;font-family:monospace;font-size:12px;white-space:pre-wrap;margin:8px 0}
</style></head><body><div class="card"><h2>🔧 در حال نصب آپدیت ' . htmlspecialchars($version) . '</h2>';

$log = [];

// ۱. Extract zip
$zip = new ZipArchive();
if ($zip->open($zipPath) !== true) {
    echo '<p class="err">خطا: باز کردن zip ناموفق</p></div></body></html>';
    exit;
}

$extracted = 0;
$errors = 0;
for ($i = 0; $i < $zip->numFiles; $i++) {
    $name = str_replace('\\', '/', $zip->getNameIndex($i));
    if (!$name || str_ends_with($name, '/') || $name === 'manifest.json' || str_contains($name, '..')) continue;
    $basename = basename($name);
    if (empty($basename) || !str_contains($basename, '.')) continue;

    $target = $rootDir . '/' . $name;
    $targetDir = dirname($target);
    if (!is_dir($targetDir)) mkdir($targetDir, 0755, true);
    $content = $zip->getFromIndex($i);
    if ($content === false) { $errors++; continue; }
    file_put_contents($target, $content);
    $extracted++;
}
$zip->close();
$log[] = "✓ {$extracted} فایل extract شد ({$errors} خطا)";

// ۲. آپدیت version.json
file_put_contents($rootDir . '/version.json', json_encode([
    'version'     => $version,
    'released_at' => date('Y-m-d'),
], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
$log[] = "✓ version.json آپدیت شد به {$version}";

// ۳. پاک کردن cache
$viewDir = $rootDir . '/storage/framework/views';
$cleared = 0;
if (is_dir($viewDir)) {
    foreach (glob($viewDir . '/*.php') as $f) { @unlink($f); $cleared++; }
}
foreach (['config.php', 'routes-v7.php', 'services.php', 'packages.php'] as $cf) {
    @unlink($rootDir . '/bootstrap/cache/' . $cf);
}
if (function_exists('opcache_reset')) @opcache_reset();
$log[] = "✓ cache پاک شد ({$cleared} فایل view)";

// ۴. حذف zip
@unlink($zipPath);
$log[] = "✓ فایل zip حذف شد";

echo '<div class="log">' . implode("\n", $log) . '</div>';
echo '<p class="ok" style="font-size:18px;font-weight:bold">✓ آپدیت با موفقیت انجام شد!</p>';
echo '<p><a href="../admin/update" style="color:#135bec">→ رفتن به صفحه آپدیت</a></p>';
echo '<p style="color:red;font-size:12px">⚠️ این فایل را از سرور حذف کنید: public/emergency-update.php</p>';
echo '</div></body></html>';
