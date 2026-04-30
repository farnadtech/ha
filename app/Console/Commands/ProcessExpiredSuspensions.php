<?php

namespace App\Console\Commands;

use App\Jobs\ProcessExpiredSuspensions as ProcessExpiredSuspensionsJob;
use Illuminate\Console\Command;

class ProcessExpiredSuspensions extends Command
{
    protected $signature = 'auction:process-expired-suspensions';
    protected $description = 'Mark suspended listings as failed after grace period expires';

    public function handle(): void
    {
        dispatch_sync(new ProcessExpiredSuspensionsJob());
    }
}
