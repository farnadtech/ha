<?php
// حذف بعد از بررسی!
$secret = $_GET['key'] ?? '';
if ($secret !== 'cat_debug_2026') die('Access denied. Add ?key=cat_debug_2026');

require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

header('Content-Type: text/html; charset=utf-8');
echo '<html dir="rtl"><body style="font-family:monospace;padding:20px">';
echo '<h2>بررسی دسته‌بندی آگهی‌ها</h2>';

// تعداد کل دسته‌بندی‌ها
$catCount = \App\Models\Category::count();
echo "<p>تعداد دسته‌بندی‌ها در دیتابیس: <strong>$catCount</strong></p>";

// آگهی‌های بدون category_id
$noCatCount = \App\Models\Listing::whereNull('category_id')->count();
echo "<p>آگهی‌های بدون category_id: <strong>$noCatCount</strong></p>";

// آگهی‌هایی که category_id دارن ولی category وجود نداره
$orphanCount = \App\Models\Listing::whereNotNull('category_id')
    ->whereDoesntHave('category')
    ->count();
echo "<p>آگهی‌هایی که category_id دارن ولی دسته‌بندی وجود نداره: <strong>$orphanCount</strong></p>";

// نمونه آگهی‌ها
echo '<h3>نمونه ۵ آگهی اول:</h3><pre>';
$listings = \App\Models\Listing::with('category')->limit(5)->get();
foreach ($listings as $l) {
    echo "ID: {$l->id} | category_id: " . ($l->category_id ?? 'NULL') . " | category: " . ($l->category ? $l->category->name : 'NOT FOUND') . "\n";
}
echo '</pre>';

echo '</body></html>';
