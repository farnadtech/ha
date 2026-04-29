<?php
// Seed admin notification events
require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Console\Kernel');
$kernel->bootstrap();

header('Content-Type: text/html; charset=utf-8');

try {
    echo "<h2>Seeding Admin Notification Events</h2>";
    
    // Call seedDefaults to create missing events
    \App\Models\NotificationSetting::seedDefaults();
    
    echo "<p style='color:green;'>✓ Seed completed successfully!</p>";
    
    // Show all admin events
    $adminEvents = \App\Models\NotificationSetting::where('recipient', 'admin')->get();
    
    echo "<h3>Admin Notification Events:</h3>";
    echo "<table border='1' cellpadding='5' style='border-collapse:collapse;'>";
    echo "<tr style='background:#f0f0f0;'><th>ID</th><th>Event Key</th><th>Label</th><th>SMS</th><th>Email</th><th>Pattern ID</th></tr>";
    
    foreach ($adminEvents as $event) {
        $smsStatus = $event->via_sms ? '<span style="color:green;">✓</span>' : '<span style="color:red;">✗</span>';
        $emailStatus = $event->via_email ? '<span style="color:green;">✓</span>' : '<span style="color:red;">✗</span>';
        
        echo "<tr>";
        echo "<td>{$event->id}</td>";
        echo "<td><code>{$event->event_key}</code></td>";
        echo "<td>{$event->event_label}</td>";
        echo "<td>{$smsStatus}</td>";
        echo "<td>{$emailStatus}</td>";
        echo "<td>" . ($event->sms_pattern_id ?: '<em>-</em>') . "</td>";
        echo "</tr>";
    }
    
    echo "</table>";
    
    echo "<h3>Next Steps:</h3>";
    echo "<ol>";
    echo "<li>Go to <a href='/admin/notification-settings'>Notification Settings</a></li>";
    echo "<li>For each admin event, enter the SMS pattern ID</li>";
    echo "<li>Enable SMS checkbox</li>";
    echo "<li>Save settings</li>";
    echo "</ol>";
    
    // Clear cache
    \Illuminate\Support\Facades\Cache::flush();
    echo "<p style='color:blue;'>✓ Cache cleared</p>";
    
} catch (\Exception $e) {
    echo "<h2 style='color:red;'>Error:</h2>";
    echo "<pre>" . $e->getMessage() . "</pre>";
    echo "<pre>" . $e->getTraceAsString() . "</pre>";
}
