<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // Process auction starting every minute
        $schedule->job(new \App\Jobs\ProcessAuctionStarting)->everyMinute();
        
        // Process auction ending every minute
        $schedule->job(new \App\Jobs\ProcessAuctionEnding)->everyMinute();
        
        // Release unreleased deposits for completed auctions every minute
        $schedule->job(new \App\Jobs\ReleaseCompletedAuctionDeposits)->everyMinute();
        
        // Process finalization timeout every minute
        $schedule->job(new \App\Jobs\ProcessFinalizationTimeout)->everyMinute();
        
        // Process expired suspensions every minute - mark as failed and release deposits
        $schedule->job(new \App\Jobs\ProcessExpiredSuspensions)->everyMinute();
        
        // Generate sitemap daily
        $schedule->job(new \App\Jobs\GenerateSitemap)->daily();
        
        // Release auction payments daily
        //$schedule->command('auction:release-payments')->daily();
        
        // Process notification queue every minute
        //$schedule->command('notifications:process-queue')->everyMinute();
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
