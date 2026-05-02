<?php
$secret = $_GET['key'] ?? '';
if ($secret !== 'cat_debug_2026') die('Access denied. Add ?key=cat_debug_2026');

require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

header('Content-Type: text/html; charset=utf-8');
echo '<html dir="rtl"><body style="font-family:monospace;padding:20px">';
echo '<h2>تست بعد از fix</h2>';

$listing = \App\Models\Listing::with('category')->first();
echo "<p>category_id: <strong>" . $listing->category_id . "</strong></p>";
echo "<p>category (via relation): <strong>" . ($listing->category ? $listing->category->name : 'NULL') . "</strong></p>";
echo "<p>category attribute type: <strong>" . gettype($listing->category) . "</strong></p>";

echo '</body></html>';
