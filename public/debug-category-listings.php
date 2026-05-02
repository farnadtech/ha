<?php
// حذف بعد از بررسی!
$secret = $_GET['key'] ?? '';
if ($secret !== 'cat_debug_2026') die('Access denied. Add ?key=cat_debug_2026');

require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

header('Content-Type: text/html; charset=utf-8');
echo '<html dir="rtl"><body style="font-family:monospace;padding:20px">';
echo '<h2>بررسی دسته‌بندی آگهی‌ها - عمیق‌تر</h2>';

// بررسی soft delete
$hasSoftDelete = in_array('Illuminate\Database\Eloquent\SoftDeletes', class_uses_recursive(\App\Models\Category::class));
echo "<p>Category دارای SoftDelete: <strong>" . ($hasSoftDelete ? 'بله' : 'خیر') . "</strong></p>";

// دسته‌بندی‌های موجود (بدون soft delete filter)
$allCats = \Illuminate\Support\Facades\DB::table('categories')->pluck('id')->toArray();
echo "<p>ID های دسته‌بندی در دیتابیس (raw): <strong>" . implode(', ', $allCats) . "</strong></p>";

// بررسی is_active
$inactiveCats = \Illuminate\Support\Facades\DB::table('categories')->where('is_active', false)->pluck('id')->toArray();
echo "<p>دسته‌بندی‌های غیرفعال: <strong>" . (count($inactiveCats) ? implode(', ', $inactiveCats) : 'هیچ') . "</strong></p>";

// آیا category_id 79 و 82 در جدول هستن؟
$cat79 = \Illuminate\Support\Facades\DB::table('categories')->where('id', 79)->first();
$cat82 = \Illuminate\Support\Facades\DB::table('categories')->where('id', 82)->first();
echo "<p>دسته 79 (raw): <strong>" . ($cat79 ? $cat79->name . ' | is_active: ' . $cat79->is_active : 'NOT FOUND') . "</strong></p>";
echo "<p>دسته 82 (raw): <strong>" . ($cat82 ? $cat82->name . ' | is_active: ' . $cat82->is_active : 'NOT FOUND') . "</strong></p>";

// بررسی با Model مستقیم
$cat79Model = \App\Models\Category::find(79);
$cat82Model = \App\Models\Category::find(82);
echo "<p>دسته 79 (Model::find): <strong>" . ($cat79Model ? $cat79Model->name : 'NOT FOUND') . "</strong></p>";
echo "<p>دسته 82 (Model::find): <strong>" . ($cat82Model ? $cat82Model->name : 'NOT FOUND') . "</strong></p>";

// بررسی global scope روی Category
$scopes = array_keys((new \App\Models\Category())->getGlobalScopes());
echo "<p>Global Scopes روی Category: <strong>" . (count($scopes) ? implode(', ', $scopes) : 'هیچ') . "</strong></p>";

echo '</body></html>';
