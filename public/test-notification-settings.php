<?php
// Test script to check notification settings database operations
require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Console\Kernel');
$kernel->bootstrap();

header('Content-Type: text/html; charset=utf-8');

try {
    echo "<h2>Notification Settings Database Test</h2>";
    
    // Check table structure
    $columns = DB::select("SHOW COLUMNS FROM notification_settings");
    echo "<h3>1. Table Structure:</h3>";
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th></tr>";
    foreach ($columns as $col) {
        echo "<tr>";
        echo "<td>{$col->Field}</td>";
        echo "<td>{$col->Type}</td>";
        echo "<td>{$col->Null}</td>";
        echo "<td>{$col->Key}</td>";
        echo "<td>" . ($col->Default ?? 'NULL') . "</td>";
        echo "</tr>";
    }
    echo "</table>";

    // Check existing data
    $settings = DB::table('notification_settings')->get();
    echo "<h3>2. Current Data (first 5 records):</h3>";
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>ID</th><th>Event Key</th><th>SMS Pattern ID</th><th>Via SMS</th></tr>";
    foreach ($settings->take(5) as $setting) {
        echo "<tr>";
        echo "<td>{$setting->id}</td>";
        echo "<td>{$setting->event_key}</td>";
        echo "<td>" . ($setting->sms_pattern_id ?? '<em>NULL</em>') . "</td>";
        echo "<td>" . ($setting->via_sms ? 'Yes' : 'No') . "</td>";
        echo "</tr>";
    }
    echo "</table>";

    // Test update using Eloquent
    $firstSetting = \App\Models\NotificationSetting::first();
    if ($firstSetting) {
        echo "<h3>3. Testing Eloquent Update:</h3>";
        $originalValue = $firstSetting->sms_pattern_id;
        $testValue = 'TEST_' . time();
        
        echo "Original value: " . ($originalValue ?? '<em>NULL</em>') . "<br>";
        echo "Test value: {$testValue}<br>";
        
        // Update using Eloquent
        $firstSetting->sms_pattern_id = $testValue;
        $saved = $firstSetting->save();
        
        echo "Save result: " . ($saved ? '<strong style="color:green">SUCCESS</strong>' : '<strong style="color:red">FAILED</strong>') . "<br>";
        
        // Verify
        $check = \App\Models\NotificationSetting::find($firstSetting->id);
        echo "Verified value: " . ($check->sms_pattern_id ?? '<em>NULL</em>') . "<br>";
        
        if ($check->sms_pattern_id === $testValue) {
            echo "<strong style='color:green'>✓ Update successful!</strong><br>";
        } else {
            echo "<strong style='color:red'>✗ Update failed - value not saved</strong><br>";
        }
        
        // Restore original value
        $firstSetting->sms_pattern_id = $originalValue;
        $firstSetting->save();
        echo "Original value restored.<br>";
    }

    // Test direct DB update
    $secondSetting = DB::table('notification_settings')->skip(1)->first();
    if ($secondSetting) {
        echo "<h3>4. Testing Direct DB Update:</h3>";
        $originalValue = $secondSetting->sms_pattern_id;
        $testValue = 'DBTEST_' . time();
        
        echo "Original value: " . ($originalValue ?? '<em>NULL</em>') . "<br>";
        echo "Test value: {$testValue}<br>";
        
        $updated = DB::table('notification_settings')
            ->where('id', $secondSetting->id)
            ->update(['sms_pattern_id' => $testValue]);
        
        echo "Update result: " . ($updated ? '<strong style="color:green">SUCCESS</strong>' : '<strong style="color:red">FAILED</strong>') . "<br>";
        
        // Verify
        $check = DB::table('notification_settings')->find($secondSetting->id);
        echo "Verified value: " . ($check->sms_pattern_id ?? '<em>NULL</em>') . "<br>";
        
        if ($check->sms_pattern_id === $testValue) {
            echo "<strong style='color:green'>✓ Update successful!</strong><br>";
        } else {
            echo "<strong style='color:red'>✗ Update failed - value not saved</strong><br>";
        }
        
        // Restore
        DB::table('notification_settings')
            ->where('id', $secondSetting->id)
            ->update(['sms_pattern_id' => $originalValue]);
        echo "Original value restored.<br>";
    }

    echo "<h3>5. Conclusion:</h3>";
    echo "<p>If both tests show SUCCESS, the database is working correctly and the issue is in the controller or form submission.</p>";

} catch (\Exception $e) {
    echo "<h2 style='color:red'>Error:</h2>";
    echo "<pre>" . $e->getMessage() . "</pre>";
    echo "<pre>" . $e->getTraceAsString() . "</pre>";
}
