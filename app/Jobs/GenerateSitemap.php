<?php

namespace App\Jobs;

use App\Services\SitemapService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class GenerateSitemap implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Execute the job.
     */
    public function handle(SitemapService $sitemapService): void
    {
        try {
            $meta = $sitemapService->generate();
            Log::info('GenerateSitemap: Sitemap generated successfully with ' . $meta['url_count'] . ' URLs.');
        } catch (\Exception $e) {
            Log::error('GenerateSitemap: Failed to generate sitemap - ' . $e->getMessage());
        }
    }
}
