<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\SitemapService;
use Illuminate\Http\Request;

class SitemapController extends Controller
{
    protected SitemapService $sitemapService;

    public function __construct(SitemapService $sitemapService)
    {
        // Admin middleware applied via route group in web.php
        // serveXml is a public route outside the admin group
        $this->sitemapService = $sitemapService;
    }

    /**
     * Show sitemap management page
     */
    public function index()
    {
        $meta = $this->sitemapService->getMeta();
        $exists = $this->sitemapService->exists();
        $sitemapUrl = url('/sitemap.xml');

        return view('admin.sitemap.index', compact('meta', 'exists', 'sitemapUrl'));
    }

    /**
     * Manually generate/regenerate sitemap
     */
    public function generate(Request $request)
    {
        try {
            $meta = $this->sitemapService->generate();

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'نقشه سایت با موفقیت تولید شد.',
                    'meta' => $meta,
                ]);
            }

            return redirect()
                ->route('admin.sitemap.index')
                ->with('success', 'نقشه سایت با موفقیت تولید شد. (' . $meta['url_count'] . ' URL)');
        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'خطا در تولید نقشه سایت: ' . $e->getMessage(),
                ], 500);
            }

            return redirect()
                ->route('admin.sitemap.index')
                ->with('error', 'خطا در تولید نقشه سایت: ' . $e->getMessage());
        }
    }

    /**
     * Serve the sitemap.xml file (public route, no auth)
     */
    public function serveXml()
    {
        $path = public_path('sitemap.xml');

        if (!file_exists($path)) {
            abort(404, 'Sitemap not found. Please generate it from the admin panel.');
        }

        return response()
            ->file($path)
            ->header('Content-Type', 'application/xml');
    }
}
