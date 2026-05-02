<?php
$secret = $_GET['key'] ?? '';
if ($secret !== 'cat_debug_2026') die('Access denied. Add ?key=cat_debug_2026');

require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

header('Content-Type: text/html; charset=utf-8');
echo '<html dir="rtl"><body style="font-family:monospace;padding:20px">';
echo '<h2>بررسی عمیق‌تر</h2>';

// ستون‌های جدول listings
$columns = \Illuminate\Support\Facades\DB::getSchemaBuilder()->getColumnListing('listings');
echo "<p>ستون‌های listings: <strong>" . implode(', ', $columns) . "</strong></p>";

// مقدار واقعی category_id در اولین listing
$firstListing = \Illuminate\Support\Facades\DB::table('listings')->first();
echo "<p>category_id اولین listing (raw): <strong>" . ($firstListing->category_id ?? 'NULL') . "</strong></p>";

// query که with('category') اجرا می‌کنه
\Illuminate\Support\Facades\DB::enableQueryLog();
$listing = \App\Models\Listing::with('category')->first();
$queries = \Illuminate\Support\Facades\DB::getQueryLog();
echo "<h3>Queries اجرا شده:</h3><pre>";
foreach ($queries as $q) {
    echo $q['query'] . "\n";
    echo "Bindings: " . json_encode($q['bindings']) . "\n\n";
}
echo "</pre>";

echo "<p>category روی اولین listing: <strong>" . ($listing->category ? $listing->category->name : 'NULL') . "</strong></p>";

// بررسی foreign key در relation
$rel = (new \App\Models\Listing())->category();
echo "<p>Foreign Key در relation: <strong>" . $rel->getForeignKeyName() . "</strong></p>";
echo "<p>Owner Key در relation: <strong>" . $rel->getOwnerKeyName() . "</strong></p>";

echo '</body></html>';
