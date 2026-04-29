<?php
/**
 * Test Admin Notifications
 * This script tests if admin notifications are being sent correctly
 */

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "<h1>Test Admin Notifications</h1>";
echo "<pre>";

// Check notification settings
echo "\n=== Checking Admin Notification Settings ===\n";
$adminEvents = \App\Models\NotificationSetting::whereIn('event_key', [
    'new_order_admin',
    'new_bid_admin',
    'new_listing_admin',
    'new_user_admin'
])->get();

foreach ($adminEvents as $event) {
    echo "\nEvent: {$event->event_key}\n";
    echo "  Label: {$event->event_label}\n";
    echo "  Via SMS: " . ($event->via_sms ? 'Yes' : 'No') . "\n";
    echo "  Via Email: " . ($event->via_email ? 'Yes' : 'No') . "\n";
    echo "  SMS Pattern ID: " . ($event->sms_pattern_id ?: 'Not set') . "\n";
}

// Check admin test phone/email
echo "\n=== Admin Test Contact Info ===\n";
$testPhone = \App\Models\SiteSetting::get('admin_test_phone', '');
$testEmail = \App\Models\SiteSetting::get('admin_test_email', '');
echo "Test Phone: " . ($testPhone ?: 'Not set') . "\n";
echo "Test Email: " . ($testEmail ?: 'Not set') . "\n";

// Test sending a notification
echo "\n=== Testing Notification Dispatch ===\n";
if ($testPhone || $testEmail) {
    $testAdmin = new \App\Models\User();
    $testAdmin->phone = $testPhone;
    $testAdmin->email = $testEmail;
    $testAdmin->name = 'ادمین تست';
    
    $testData = [
        'order_number' => 'TEST-123',
        'amount' => '1,000,000',
    ];
    
    echo "Dispatching test notification for 'new_order_admin'...\n";
    try {
        app(\App\Services\NotificationDispatcher::class)->dispatch('new_order_admin', $testAdmin, $testData);
        echo "✓ Dispatch completed (check logs for details)\n";
    } catch (\Exception $e) {
        echo "✗ Error: " . $e->getMessage() . "\n";
    }
} else {
    echo "⚠ Cannot test - no test phone/email configured\n";
}

// Check recent logs
echo "\n=== Recent Laravel Logs (last 50 lines) ===\n";
$logFile = storage_path('logs/laravel.log');
if (file_exists($logFile)) {
    $lines = file($logFile);
    $recentLines = array_slice($lines, -50);
    echo implode('', $recentLines);
} else {
    echo "No log file found\n";
}

echo "</pre>";
