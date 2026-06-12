<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Listing;
use App\Models\Page;
use Illuminate\Support\Facades\File;

class SitemapService
{
    /**
     * Generate the XML sitemap and save to public/sitemap.xml
     *
     * @return array Stats about generated sitemap
     */
    public function generate(): array
    {
        $urls = [];
        $baseUrl = rtrim(config('app.url'), '/');

        // 1. Homepage
        $urls[] = [
            'loc' => $baseUrl,
            'lastmod' => now()->toW3cString(),
            'changefreq' => 'daily',
            'priority' => '1.0',
        ];

        // 2. Static public pages
        $urls[] = [
            'loc' => $baseUrl . '/listings',
            'lastmod' => now()->toW3cString(),
            'changefreq' => 'daily',
            'priority' => '0.9',
        ];

        $urls[] = [
            'loc' => $baseUrl . '/categories',
            'lastmod' => now()->toW3cString(),
            'changefreq' => 'weekly',
            'priority' => '0.8',
        ];

        // 3. CMS Pages
        $pages = Page::where('status', 'published')->get(['slug', 'updated_at']);
        foreach ($pages as $page) {
            $urls[] = [
                'loc' => $baseUrl . '/page/' . $page->slug,
                'lastmod' => $page->updated_at->toW3cString(),
                'changefreq' => 'monthly',
                'priority' => '0.6',
            ];
        }

        // 4. Categories
        $categories = Category::all(['slug', 'updated_at']);
        foreach ($categories as $category) {
            if (!empty($category->slug)) {
                $urls[] = [
                    'loc' => $baseUrl . '/categories?cat=' . $category->slug,
                    'lastmod' => $category->updated_at ? $category->updated_at->toW3cString() : now()->toW3cString(),
                    'changefreq' => 'weekly',
                    'priority' => '0.7',
                ];
            }
        }

        // 5. Active Listings
        $listings = Listing::where('status', 'active')
            ->get(['slug', 'updated_at', 'buy_now_price']);
        foreach ($listings as $listing) {
            if (!empty($listing->slug)) {
                $urls[] = [
                    'loc' => $baseUrl . '/listings/' . $listing->slug,
                    'lastmod' => $listing->updated_at->toW3cString(),
                    'changefreq' => 'daily',
                    'priority' => '0.8',
                ];
            }
        }

        // 6. Stores (active sellers with username)
        $stores = \App\Models\User::where('role', 'seller')
            ->where('seller_status', 'active')
            ->whereNotNull('username')
            ->get(['username', 'updated_at']);
        foreach ($stores as $store) {
            $urls[] = [
                'loc' => $baseUrl . '/store/' . $store->username,
                'lastmod' => $store->updated_at->toW3cString(),
                'changefreq' => 'weekly',
                'priority' => '0.6',
            ];
        }

        // Build XML
        $xml = $this->buildXml($urls);

        // Save to public/sitemap.xml
        $path = public_path('sitemap.xml');
        File::put($path, $xml);

        // Save metadata
        $meta = [
            'generated_at' => now()->toIso8601String(),
            'url_count' => count($urls),
            'breakdown' => [
                'pages' => $pages->count(),
                'categories' => $categories->count(),
                'listings' => $listings->count(),
                'stores' => $stores->count(),
            ],
        ];
        File::put(public_path('sitemap_meta.json'), json_encode($meta, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        return $meta;
    }

    /**
     * Build the XML sitemap string
     */
    protected function buildXml(array $urls): string
    {
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        foreach ($urls as $url) {
            $xml .= "  <url>\n";
            $xml .= "    <loc>" . htmlspecialchars($url['loc']) . "</loc>\n";
            $xml .= "    <lastmod>" . $url['lastmod'] . "</lastmod>\n";
            $xml .= "    <changefreq>" . $url['changefreq'] . "</changefreq>\n";
            $xml .= "    <priority>" . $url['priority'] . "</priority>\n";
            $xml .= "  </url>\n";
        }

        $xml .= '</urlset>';

        return $xml;
    }

    /**
     * Get sitemap metadata (last generation info)
     */
    public function getMeta(): ?array
    {
        $path = public_path('sitemap_meta.json');
        if (!File::exists($path)) {
            return null;
        }

        return json_decode(File::get($path), true);
    }

    /**
     * Check if sitemap.xml file exists
     */
    public function exists(): bool
    {
        return File::exists(public_path('sitemap.xml'));
    }
}
