<?php
/**
 * public/fix.php — آپلود کن، باز کن، حذف کن
 * این فایل در public/ قرار دارد و از طریق browser قابل دسترس است
 */
$root = dirname(__DIR__); // یک سطح بالاتر از public/
$results = [];

// ─── 1. پاک کردن view cache ──────────────────────────────────────────────
$dirs = [
    $root . '/storage/framework/views',
    $root . '/storage/framework/cache/data',
    $root . '/storage/framework/sessions',
];
$cleared = 0;
foreach ($dirs as $dir) {
    if (!is_dir($dir)) continue;
    $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir, RecursiveDirectoryIterator::SKIP_DOTS));
    foreach ($it as $f) {
        if ($f->isFile() && $f->getFilename() !== '.gitignore') { @unlink($f->getPathname()); $cleared++; }
    }
}
foreach (['config.php','routes-v7.php','services.php','packages.php'] as $cf) {
    @unlink($root . '/bootstrap/cache/' . $cf);
}
$results[] = "✓ کش پاک شد ($cleared فایل)";

// ─── 2. Fix CSS font paths ────────────────────────────────────────────────
file_put_contents($root . '/public/css/vazirmatn-local.css',
"/* Vazirmatn Font - Local */\n@font-face {\n    font-family: 'Vazirmatn';\n    font-style: normal;\n    font-weight: 400;\n    font-display: swap;\n    src: url('../fonts/Vazirmatn-Regular.woff2') format('woff2');\n}\n@font-face {\n    font-family: 'Vazirmatn';\n    font-style: normal;\n    font-weight: 500;\n    font-display: swap;\n    src: url('../fonts/Vazirmatn-Medium.woff2') format('woff2');\n}\n@font-face {\n    font-family: 'Vazirmatn';\n    font-style: normal;\n    font-weight: 700;\n    font-display: swap;\n    src: url('../fonts/Vazirmatn-Bold.woff2') format('woff2');\n}\n");

file_put_contents($root . '/public/css/material-symbols-local.css',
"@font-face {\n    font-family: 'Material Symbols Outlined';\n    font-style: normal;\n    font-weight: 100 700;\n    font-display: block;\n    src: url('../fonts/MaterialSymbolsOutlined.woff2') format('woff2');\n}\n.material-symbols-outlined {\n    font-family: 'Material Symbols Outlined';\n    font-weight: normal;\n    font-style: normal;\n    font-size: 24px;\n    line-height: 1;\n    letter-spacing: normal;\n    text-transform: none;\n    display: inline-block;\n    white-space: nowrap;\n    word-wrap: normal;\n    direction: ltr;\n    -webkit-font-feature-settings: 'liga';\n    font-feature-settings: 'liga';\n    -webkit-font-smoothing: antialiased;\n}\n");
$results[] = "✓ CSS فونت‌ها fix شد";

// ─── 3. Fix MaterialSymbols font filename ─────────────────────────────────
$oldFont = $root . '/public/fonts/MaterialSymbolsOutlined[FILL,GRAD,opsz,wght].woff2';
$newFont = $root . '/public/fonts/MaterialSymbolsOutlined.woff2';
if (file_exists($oldFont) && !file_exists($newFont)) {
    file_put_contents($newFont, file_get_contents($oldFont));
    $results[] = "✓ فایل فونت MaterialSymbols کپی شد";
} elseif (file_exists($newFont)) {
    $results[] = "✓ فایل فونت MaterialSymbols موجود است (" . round(filesize($newFont)/1024) . " KB)";
} else {
    $results[] = "✗ فایل فونت MaterialSymbols یافت نشد!";
}

// ─── 4. Fix livewire config ───────────────────────────────────────────────
$lc = $root . '/config/livewire.php';
if (file_exists($lc)) {
    $c = file_get_contents($lc);
    $c2 = preg_replace("/'asset_url'\s*=>\s*'[^']*'/", "'asset_url' => null", $c);
    if ($c2 !== $c) { file_put_contents($lc, $c2); $results[] = "✓ livewire asset_url fix شد"; }
    else $results[] = "✓ livewire config ok";
}

// ─── 5. DB fixes ─────────────────────────────────────────────────────────
$envFile = $root . '/.env';
if (file_exists($envFile)) {
    $env = [];
    foreach (file($envFile) as $line) {
        $line = trim($line);
        if ($line && !str_starts_with($line, '#') && str_contains($line, '=')) {
            [$k, $v] = explode('=', $line, 2);
            $env[trim($k)] = trim($v, '"\'');
        }
    }
    $siteName = $env['APP_NAME'] ?? 'حراجینو';
    try {
        $pdo = new PDO(
            "mysql:host={$env['DB_HOST']};port={$env['DB_PORT']};dbname={$env['DB_DATABASE']};charset=utf8mb4",
            $env['DB_USERNAME'], $env['DB_PASSWORD'],
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );

        // site settings
        $settings = [
            ['theme_header_logo_text', $siteName, 'string'],
            ['theme_header_logo_icon', 'gavel', 'string'],
            ['theme_footer_logo_text', $siteName, 'string'],
            ['theme_footer_logo_icon', 'gavel', 'string'],
            ['theme_footer_description', 'پلتفرم مزایده آنلاین ایران', 'string'],
            ['theme_dashboard_logo_text', $siteName, 'string'],
            ['theme_dashboard_logo_icon', 'gavel', 'string'],
        ];
        $stmt = $pdo->prepare("INSERT INTO site_settings (`key`,`value`,`type`) VALUES (?,?,?) ON DUPLICATE KEY UPDATE `value`=`value`");
        foreach ($settings as $s) { try { $stmt->execute($s); } catch(Exception $e) {} }
        $results[] = "✓ تنظیمات سایت اعمال شد";

        // homepage blocks
        $existing = $pdo->query("SELECT value FROM homepage_settings WHERE `key`='blocks'")->fetchColumn();
        $blocks = json_decode($existing ?: '[]', true);
        if (empty($blocks)) {
            $defaultBlocks = json_encode([['id'=>'block_1','type'=>'auction_list','enabled'=>true,'config'=>['title'=>'آخرین حراجی‌ها','filter'=>'ending_soon','count'=>8,'cols'=>4]]]);
            $pdo->prepare("INSERT INTO homepage_settings (`key`,`value`) VALUES ('blocks',?) ON DUPLICATE KEY UPDATE `value`=VALUES(`value`)")->execute([$defaultBlocks]);
            $results[] = "✓ بلوک صفحه اصلی اضافه شد";
        } else {
            $results[] = "✓ بلوک‌های صفحه اصلی موجود است (" . count($blocks) . " بلوک)";
        }
        $pdo->exec("INSERT INTO homepage_settings (`key`,`value`) VALUES ('card_style','classic') ON DUPLICATE KEY UPDATE `value`=`value`");

        // terms page
        $termsContent = '<h2>قوانین و مقررات ' . $siteName . '</h2><p>لطفاً قبل از استفاده از خدمات ' . $siteName . '، این قوانین را مطالعه فرمایید.</p><h3>۱. شرایط عضویت</h3><p>کاربران باید حداقل ۱۸ سال سن داشته باشند.</p><h3>۲. قوانین مزایده</h3><p>هر پیشنهاد قیمت پس از ثبت غیرقابل لغو است.</p><h3>۳. سپرده</h3><p>برای شرکت در مزایده، پرداخت سپرده الزامی است.</p>';
        $now = date('Y-m-d H:i:s');
        $pdo->prepare("INSERT INTO pages (title,slug,content,status,created_at,updated_at) VALUES ('قوانین و مقررات','terms',?,'published',?,?) ON DUPLICATE KEY UPDATE title=title")
            ->execute([$termsContent, $now, $now]);
        $results[] = "✓ صفحه قوانین ok";

    } catch (Exception $e) {
        $results[] = "✗ DB: " . $e->getMessage();
    }
}

// ─── Output ───────────────────────────────────────────────────────────────
?><!DOCTYPE html>
<html dir="rtl" lang="fa">
<head><meta charset="UTF-8"><title>Fix</title>
<style>body{font-family:Tahoma;padding:30px;background:#f5f5f5}.box{background:#fff;border-radius:8px;padding:20px;max-width:600px;margin:auto;box-shadow:0 2px 8px rgba(0,0,0,.1)}p{margin:4px 0;font-size:14px}.ok{color:#16a34a}.err{color:#dc2626}.btn{display:inline-block;margin-top:16px;padding:10px 20px;background:#135bec;color:#fff;border-radius:8px;text-decoration:none;font-weight:bold}</style>
</head><body><div class="box">
<h2>نتایج Fix</h2>
<?php foreach ($results as $r): ?>
<p class="<?= str_starts_with($r,'✓') ? 'ok' : 'err' ?>"><?= htmlspecialchars($r) ?></p>
<?php endforeach; ?>
<hr style="margin:16px 0">
<p style="color:#dc2626;font-weight:bold">⚠️ این فایل را از سرور حذف کنید!</p>
<a class="btn" href="/">مشاهده سایت</a>
</div></body></html>
