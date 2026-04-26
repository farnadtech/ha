<?php
/**
 * fix-server.php — اجرا کن، بعد حذف کن
 */
$results = [];

// ─── 1. پاک کردن view cache ───────────────────────────────────────────────
$viewCacheDir = __DIR__ . '/storage/framework/views';
if (is_dir($viewCacheDir)) {
    $count = 0;
    foreach (glob($viewCacheDir . '/*.php') as $f) {
        if (is_file($f)) { @unlink($f); $count++; }
    }
    $results[] = "✓ $count view cache files deleted";
}

// ─── 2. پاک کردن bootstrap/cache ─────────────────────────────────────────
foreach (['config.php','routes-v7.php','services.php','packages.php'] as $f) {
    $path = __DIR__ . '/bootstrap/cache/' . $f;
    if (file_exists($path)) { @unlink($path); $results[] = "✓ deleted bootstrap/cache/$f"; }
}

// ─── 3. پاک کردن app cache ───────────────────────────────────────────────
$appCacheDir = __DIR__ . '/storage/framework/cache/data';
if (is_dir($appCacheDir)) {
    $it = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($appCacheDir, RecursiveDirectoryIterator::SKIP_DOTS)
    );
    $count = 0;
    foreach ($it as $f) {
        if ($f->isFile() && $f->getFilename() !== '.gitignore') { @unlink($f->getPathname()); $count++; }
    }
    $results[] = "✓ $count app cache files deleted";
}

// ─── 4. Fix livewire config ───────────────────────────────────────────────
$livewireConfig = __DIR__ . '/config/livewire.php';
if (file_exists($livewireConfig)) {
    $content = file_get_contents($livewireConfig);
    $fixed = preg_replace(
        "/'asset_url'\s*=>\s*'[^']*'/",
        "'asset_url' => null",
        $content
    );
    if ($fixed !== $content) {
        file_put_contents($livewireConfig, $fixed);
        $results[] = "✓ livewire.php asset_url fixed";
    } else {
        $results[] = "ℹ livewire.php already ok";
    }
}

// ─── 5. Fix CSS font paths (relative) ────────────────────────────────────
$cssFiles = [
    __DIR__ . '/public/css/vazirmatn-local.css' => [
        '/haraj/public/fonts/' => '../fonts/',
        'http://harajino.farnadtech.com/haraj/public/fonts/' => '../fonts/',
        'http://harajino.farnadtech.com/public/fonts/' => '../fonts/',
    ],
    __DIR__ . '/public/css/material-symbols-local.css' => [
        '/haraj/public/fonts/' => '../fonts/',
        'http://harajino.farnadtech.com/haraj/public/fonts/' => '../fonts/',
        'http://harajino.farnadtech.com/public/fonts/' => '../fonts/',
    ],
];

foreach ($cssFiles as $file => $replacements) {
    if (file_exists($file)) {
        $content = file_get_contents($file);
        $original = $content;
        foreach ($replacements as $from => $to) {
            $content = str_replace($from, $to, $content);
        }
        if ($content !== $original) {
            file_put_contents($file, $content);
            $results[] = "✓ fixed: " . basename($file);
        } else {
            $results[] = "ℹ already ok: " . basename($file);
        }
    }
}

// ─── 5. Fix vazirmatn-local.css کامل (مطمئن) ────────────────────────────
$vazirFile = __DIR__ . '/public/css/vazirmatn-local.css';
file_put_contents($vazirFile, <<<CSS
/* Vazirmatn Font - Local */
@font-face {
    font-family: 'Vazirmatn';
    font-style: normal;
    font-weight: 400;
    font-display: swap;
    src: url('../fonts/Vazirmatn-Regular.woff2') format('woff2');
}
@font-face {
    font-family: 'Vazirmatn';
    font-style: normal;
    font-weight: 500;
    font-display: swap;
    src: url('../fonts/Vazirmatn-Medium.woff2') format('woff2');
}
@font-face {
    font-family: 'Vazirmatn';
    font-style: normal;
    font-weight: 700;
    font-display: swap;
    src: url('../fonts/Vazirmatn-Bold.woff2') format('woff2');
}
CSS);
$results[] = "✓ vazirmatn-local.css rewritten with relative paths";

$materialFile = __DIR__ . '/public/css/material-symbols-local.css';
file_put_contents($materialFile, <<<CSS
@font-face {
    font-family: 'Material Symbols Outlined';
    font-style: normal;
    font-weight: 100 700;
    font-display: block;
    src: url('../fonts/MaterialSymbolsOutlined[FILL,GRAD,opsz,wght].woff2') format('woff2');
}
.material-symbols-outlined {
    font-family: 'Material Symbols Outlined';
    font-weight: normal;
    font-style: normal;
    font-size: 24px;
    line-height: 1;
    letter-spacing: normal;
    text-transform: none;
    display: inline-block;
    white-space: nowrap;
    word-wrap: normal;
    direction: ltr;
    -webkit-font-feature-settings: 'liga';
    font-feature-settings: 'liga';
    -webkit-font-smoothing: antialiased;
}
CSS);
$results[] = "✓ material-symbols-local.css rewritten with relative paths";

// ─── 6. بررسی وجود فونت‌ها ───────────────────────────────────────────────
$fonts = [
    'Vazirmatn-Regular.woff2',
    'Vazirmatn-Medium.woff2',
    'Vazirmatn-Bold.woff2',
    'MaterialSymbolsOutlined[FILL,GRAD,opsz,wght].woff2',
];
foreach ($fonts as $font) {
    $path = __DIR__ . '/public/fonts/' . $font;
    $results[] = (file_exists($path) ? "✓" : "✗ MISSING") . " font: $font";
}

// ─── 7. Seed homepage blocks ──────────────────────────────────────────────
$envFile = __DIR__ . '/.env';
if (file_exists($envFile)) {
    $env = [];
    foreach (file($envFile) as $line) {
        $line = trim($line);
        if ($line && !str_starts_with($line, '#') && str_contains($line, '=')) {
            [$k, $v] = explode('=', $line, 2);
            $env[trim($k)] = trim($v, '"\'');
        }
    }
    $host = $env['DB_HOST'] ?? '127.0.0.1';
    $port = $env['DB_PORT'] ?? '3306';
    $db   = $env['DB_DATABASE'] ?? '';
    $user = $env['DB_USERNAME'] ?? '';
    $pass = $env['DB_PASSWORD'] ?? '';

    try {
        $pdo = new PDO("mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4", $user, $pass,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

        $existing = $pdo->query("SELECT value FROM homepage_settings WHERE `key`='blocks'")->fetchColumn();
        $blocks = json_decode($existing ?: '[]', true);

        if (empty($blocks)) {
            $defaultBlocks = json_encode([
                ['id'=>'block_1','type'=>'auction_list','enabled'=>true,'config'=>[
                    'title'=>'آخرین حراجی‌ها','filter'=>'ending_soon','count'=>8,'cols'=>4
                ]],
            ]);
            $pdo->prepare("INSERT INTO homepage_settings (`key`,`value`) VALUES ('blocks',?) ON DUPLICATE KEY UPDATE `value`=VALUES(`value`)")
                ->execute([$defaultBlocks]);
            $results[] = "✓ homepage default block added";
        } else {
            $results[] = "ℹ homepage blocks already exist (" . count($blocks) . " blocks)";
        }
        $pdo->exec("INSERT INTO homepage_settings (`key`,`value`) VALUES ('card_style','classic') ON DUPLICATE KEY UPDATE `value`=`value`");
        $results[] = "✓ card_style ok";

        // تنظیمات پیش‌فرض سایت
        $siteDefaults = [
            ['site_name','حراجینو','string'],
            ['site_tagline','پلتفرم مزایده آنلاین','string'],
            ['site_icon','gavel','string'],
            ['color_primary','#135bec','string'],
            ['color_primary_hover','#0e4bc7','string'],
            ['color_secondary','#f97316','string'],
            ['color_bg','#f1f3f7','string'],
            ['color_text','#0d121b','string'],
            ['theme_dashboard_logo_text','حراجینو','string'],
            ['theme_dashboard_logo_icon','gavel','string'],
            ['theme_header_logo_text','حراجینو','string'],
            ['theme_header_logo_icon','gavel','string'],
            ['theme_footer_logo_text','حراجینو','string'],
            ['theme_footer_logo_icon','gavel','string'],
            ['theme_footer_description','پلتفرم مزایده آنلاین ایران','string'],
        ];
        $stmtD = $pdo->prepare("INSERT INTO site_settings (`key`,`value`,`type`) VALUES (?,?,?) ON DUPLICATE KEY UPDATE `value`=`value`");
        foreach ($siteDefaults as $d) { try { $stmtD->execute($d); } catch(Exception $e){} }
        $results[] = "✓ site defaults seeded";

        // صفحه قوانین
        $termsContent = '<h2>قوانین و مقررات حراجینو</h2><p>لطفاً قبل از استفاده از خدمات حراجینو، این قوانین را به دقت مطالعه فرمایید.</p><h3>۱. شرایط عضویت</h3><p>کاربران باید حداقل ۱۸ سال سن داشته باشند.</p><h3>۲. قوانین مزایده</h3><p>هر پیشنهاد قیمت پس از ثبت غیرقابل لغو است.</p><h3>۳. سپرده</h3><p>برای شرکت در مزایده، پرداخت سپرده الزامی است.</p>';
        $now2 = date('Y-m-d H:i:s');
        try {
            $pdo->prepare("INSERT INTO pages (title,slug,content,status,created_at,updated_at) VALUES ('قوانین و مقررات','terms',?,'published',?,?) ON DUPLICATE KEY UPDATE title=title")
                ->execute([$termsContent,$now2,$now2]);
            $results[] = "✓ terms page ok";
        } catch(Exception $e) { $results[] = "✗ terms: ".$e->getMessage(); }

    } catch (Exception $e) {
        $results[] = "✗ DB error: " . $e->getMessage();
    }
}

// ─── Output ───────────────────────────────────────────────────────────────
?><!DOCTYPE html>
<html dir="rtl" lang="fa">
<head><meta charset="UTF-8"><title>Fix Server</title>
<style>body{font-family:Tahoma;padding:30px;background:#f5f5f5}
.box{background:#fff;border-radius:8px;padding:20px;max-width:600px;margin:auto;box-shadow:0 2px 8px rgba(0,0,0,.1)}
p{margin:4px 0;font-size:14px}
.ok{color:#16a34a}.err{color:#dc2626}.info{color:#2563eb}
.btn{display:inline-block;margin-top:16px;padding:10px 20px;background:#135bec;color:#fff;border-radius:8px;text-decoration:none;font-weight:bold}
</style></head>
<body><div class="box">
<h2>Fix Server Results</h2>
<?php foreach ($results as $r): ?>
<p class="<?= str_starts_with($r,'✓') ? 'ok' : (str_starts_with($r,'✗') ? 'err' : 'info') ?>"><?= htmlspecialchars($r) ?></p>
<?php endforeach; ?>
<hr style="margin:16px 0">
<p style="color:#dc2626;font-weight:bold">⚠️ این فایل را از سرور حذف کنید!</p>
<a class="btn" href="/">مشاهده سایت</a>
</div></body></html>
