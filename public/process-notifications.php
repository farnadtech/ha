<?php
/**
 * Process Notification Queue
 * این فایل برای اجرای دستی یا از طریق Cron Job استفاده میشه
 */

// بارگذاری Laravel
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "شروع پردازش صف نوتیفیکیشن‌ها...\n";

try {
    // اجرای Command
    $exitCode = \Illuminate\Support\Facades\Artisan::call('notifications:process-queue');
    
    // نمایش خروجی
    echo \Illuminate\Support\Facades\Artisan::output();
    
    echo "\nپردازش با موفقیت انجام شد (Exit Code: {$exitCode})\n";
} catch (\Exception $e) {
    echo "خطا: " . $e->getMessage() . "\n";
    exit(1);
}

exit(0);
