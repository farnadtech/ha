<?php
/**
 * Cron Job Wrapper for shared hosting
 * که proc_open ندارد - jobs را مستقیم اجرا می‌کند
 *
 * در cPanel:
 * /usr/local/bin/lsphp /home/farnad/public_html/harajino/cron.php
 */

define('LARAVEL_START', microtime(true));

$basePath = __DIR__;

require $basePath . '/vendor/autoload.php';

$app = require_once $basePath . '/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// اجرای مستقیم jobs بدون proc_open
$jobs = [
    new \App\Jobs\ProcessAuctionStarting(),
    new \App\Jobs\ProcessAuctionEnding(),
    new \App\Jobs\ReleaseCompletedAuctionDeposits(),
    new \App\Jobs\ProcessFinalizationTimeout(),
    new \App\Jobs\ProcessExpiredSuspensions(),
];

foreach ($jobs as $job) {
    try {
        dispatch_sync($job);
    } catch (\Throwable $e) {
        \Illuminate\Support\Facades\Log::error('Cron job failed: ' . get_class($job) . ' - ' . $e->getMessage());
    }
}
