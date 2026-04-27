<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomepageSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use ZipArchive;

class HomepageExportController extends Controller
{
    public function export()
    {
        $blocks   = json_decode(HomepageSetting::get('blocks', '[]'), true) ?? [];
        $cardStyle = HomepageSetting::get('card_style', 'classic');

        // جمع‌آوری تمام تصاویر
        $images = [];
        foreach ($blocks as &$block) {
            $this->collectImages($block['config'] ?? [], $images);
        }
        unset($block);

        $exportData = [
            'version'    => '1.0',
            'exported_at'=> now()->toISOString(),
            'card_style' => $cardStyle,
            'blocks'     => $blocks,
            'images'     => array_keys($images), // مسیرهای نسبی
        ];

        // اگر ZipArchive موجوده، zip با تصاویر بساز
        if (class_exists('ZipArchive') && !empty($images)) {
            return $this->exportAsZip($exportData, $images);
        }

        // در غیر این صورت فقط JSON
        return response()->json($exportData, 200, [
            'Content-Disposition' => 'attachment; filename="homepage-export.json"',
            'Content-Type'        => 'application/json',
        ]);
    }

    private function exportAsZip(array $exportData, array $images): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        $tmpFile = tempnam(sys_get_temp_dir(), 'homepage_export_') . '.zip';

        $zip = new ZipArchive();
        $zip->open($tmpFile, ZipArchive::CREATE | ZipArchive::OVERWRITE);

        // اضافه کردن JSON
        $zip->addFromString('homepage.json', json_encode($exportData, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));

        // اضافه کردن تصاویر
        foreach ($images as $storagePath => $true) {
            if (Storage::disk('public')->exists($storagePath)) {
                $zip->addFromString('images/' . $storagePath, Storage::disk('public')->get($storagePath));
            }
        }

        $zip->close();

        return response()->streamDownload(function() use ($tmpFile) {
            readfile($tmpFile);
            @unlink($tmpFile);
        }, 'homepage-export.zip', [
            'Content-Type' => 'application/zip',
        ]);
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:json,zip|max:51200',
        ]);

        $file = $request->file('file');
        $ext  = strtolower($file->getClientOriginalExtension());

        if ($ext === 'zip') {
            return $this->importFromZip($file);
        }

        return $this->importFromJson($file->get());
    }

    private function importFromJson(string $json): \Illuminate\Http\RedirectResponse
    {
        $data = json_decode($json, true);
        if (!$data || !isset($data['blocks'])) {
            return back()->with('error', 'فایل JSON نامعتبر است.');
        }

        HomepageSetting::set('blocks', json_encode($data['blocks'], JSON_UNESCAPED_UNICODE));
        if (isset($data['card_style'])) {
            HomepageSetting::set('card_style', $data['card_style']);
        }
        HomepageSetting::clearCache();

        return back()->with('success', 'طراحی صفحه اول با موفقیت وارد شد.');
    }

    private function importFromZip($file): \Illuminate\Http\RedirectResponse
    {
        if (!class_exists('ZipArchive')) {
            return back()->with('error', 'ZipArchive در سرور موجود نیست.');
        }

        $tmpPath = $file->getPathname();
        $zip = new ZipArchive();

        if ($zip->open($tmpPath) !== true) {
            return back()->with('error', 'فایل ZIP خراب است.');
        }

        // خواندن JSON
        $jsonContent = $zip->getFromName('homepage.json');
        if (!$jsonContent) {
            $zip->close();
            return back()->with('error', 'فایل homepage.json در ZIP یافت نشد.');
        }

        $data = json_decode($jsonContent, true);
        if (!$data || !isset($data['blocks'])) {
            $zip->close();
            return back()->with('error', 'فایل JSON نامعتبر است.');
        }

        // استخراج تصاویر
        for ($i = 0; $i < $zip->numFiles; $i++) {
            $name = $zip->getNameIndex($i);
            if (str_starts_with($name, 'images/')) {
                $relativePath = substr($name, 7); // حذف "images/"
                $content = $zip->getFromIndex($i);
                if ($content !== false && $relativePath) {
                    $dir = dirname($relativePath);
                    if ($dir && $dir !== '.') {
                        Storage::disk('public')->makeDirectory($dir);
                    }
                    Storage::disk('public')->put($relativePath, $content);
                }
            }
        }

        $zip->close();

        HomepageSetting::set('blocks', json_encode($data['blocks'], JSON_UNESCAPED_UNICODE));
        if (isset($data['card_style'])) {
            HomepageSetting::set('card_style', $data['card_style']);
        }
        HomepageSetting::clearCache();

        return back()->with('success', 'طراحی صفحه اول با موفقیت وارد شد (شامل تصاویر).');
    }

    private function collectImages(array $config, array &$images): void
    {
        $imageKeys = ['custom_image', 'side_banner1_image', 'side_banner2_image'];

        foreach ($imageKeys as $key) {
            if (!empty($config[$key]) && is_string($config[$key])) {
                $images[$config[$key]] = true;
            }
        }

        // بنرها
        if (!empty($config['banners']) && is_array($config['banners'])) {
            foreach ($config['banners'] as $banner) {
                if (!empty($banner['custom_image'])) {
                    $images[$banner['custom_image']] = true;
                }
            }
        }
    }
}
