<?php
$dir = 'd:/xamp8.1/htdocs/harajino/storage/framework/views/';
$files = glob($dir . '*.php');
echo "Total compiled views: " . count($files) . "\n\n";

foreach ($files as $file) {
    $content = file_get_contents($file);
    $basename = basename($file);
    $size = strlen($content);
    
    // Find the PATH comment at the end
    preg_match('/\/\*\*PATH\s+(.+?)\s+ENDPATH\*\//', $content, $matches);
    $sourcePath = $matches[1] ?? 'unknown';
    
    echo "$basename ($size bytes): $sourcePath\n";
}
<?php
$dir = 'd:/xamp8.1/htdocs/harajino/storage/framework/views/';
$files = glob($dir . '*.php');
foreach ($files as $file) {
    $content = file_get_contents($file);
    $basename = basename($file);
    $size = strlen($content);
    
    // Check for card-related content
    $hasGray = strpos($content, 'bg-gray-50') !== false || strpos($content, 'text-gray-') !== false;
    $hasSurface = strpos($content, 'bg-surface-') !== false || strpos($content, 'text-surface-') !== false;
    $hasHscroll = strpos($content, 'hscroll') !== false;
    $hasListingCard = strpos($content, 'listing-card') !== false;
    
    echo "=== $basename ($size bytes) ===\n";
    echo "  gray-*: " . ($hasGray ? 'YES' : 'no') . "\n";
    echo "  surface-*: " . ($hasSurface ? 'YES' : 'no') . "\n";
    echo "  hscroll: " . ($hasHscroll ? 'YES' : 'no') . "\n";
    echo "  listing-card: " . ($hasListingCard ? 'YES' : 'no') . "\n\n";
    
    // If this is the index page, check for duplicate card rendering
    if ($hasHscroll && $hasListingCard) {
        // Count how many x-listing-card renders
        $count = substr_count($content, 'withName(\'listing-card\')');
        echo "  listing-card renders: $count\n\n";
        
        // Check if there's inline card HTML (not via component)
        if (strpos($content, 'bg-gray-100') !== false || strpos($content, 'bg-gray-50') !== false) {
            echo "  WARNING: Contains gray card HTML inline!\n";
            // Find the gray card section
            $pos = strpos($content, 'bg-gray-');
            if ($pos !== false) {
                echo "  Context: " . substr($content, max(0, $pos - 100), 200) . "\n\n";
            }
        }
    }
}
