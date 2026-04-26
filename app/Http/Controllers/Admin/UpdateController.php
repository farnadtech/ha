<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use ZipArchive;

class UpdateController extends Controller
{
    const UPDATE_SERVER = 'https://iranbooklet.ir/harajino';

    // ─────────────────────────────────────────
    // Helpers
    // ─────────────────────────────────────────

    public function currentVersion(): string
    {
        $path = base_path('version.json');
        if (!file_exists($path)) return '1.0.0';
        return json_decode(file_get_contents($path), true)['version'] ?? '1.0.0';
    }

    public function serverStatus(): \Illuminate\Http\JsonResponse
    {
        $result = $this->fetchUrl(self::UPDATE_SERVER . '/version.json', 5);
        $online = $result !== null;
        return response()->json(['online' => $online]);
    }

    private function updatesDir(): string
    {
        $dir = storage_path('updates');
        if (!is_dir($dir)) mkdir($dir, 0755, true);
        return $dir;
    }
    {
        // مسیر PHP برای لینوکس هاست — نه PHP_BINARY که مال محیط فعلیه
        $phpPath = $this->detectLinuxPhpPath();
        $artisanPath = base_path('artisan');
        $rootPath   = base_path();

        return view('admin.update.cron-setup', compact('phpPath', 'artisanPath', 'rootPath'));
    }

    private function detectLinuxPhpPath(): string
    {
        // اگه روی لینوکس هستیم، مسیر واقعی رو پیدا کن
        if (PHP_OS_FAMILY === 'Linux' || PHP_OS_FAMILY === 'Darwin') {
            // اول PHP_BINARY چک کن — اگه معتبر بود استفاده کن
            if (PHP_BINARY && str_contains(PHP_BINARY, 'php') && !str_contains(PHP_BINARY, 'apache')) {
                return PHP_BINARY;
            }
            // مسیرهای رایج لینوکس
            $candidates = ['/usr/local/bin/php', '/usr/bin/php', '/usr/bin/php8.1', '/usr/bin/php8.2', '/usr/bin/php8.0'];
            foreach ($candidates as $path) {
                if (file_exists($path)) return $path;
            }
            return '/usr/local/bin/php';
        }

        // روی ویندوز (لوکال) — مسیر واقعی php.exe رو پیدا کن
        if (PHP_BINARY && str_contains(strtolower(PHP_BINARY), 'php') && !str_contains(strtolower(PHP_BINARY), 'apache') && !str_contains(strtolower(PHP_BINARY), 'httpd')) {
            return PHP_BINARY;
        }

        // fallback برای نمایش به کاربر — مسیر لینوکس نشون بده چون روی هاست نصب میشه
        return '/usr/local/bin/php';
    }

    private function updatesDir(): string
    {
        $dir = storage_path('updates');
        if (!is_dir($dir)) mkdir($dir, 0755, true);
        return $dir;
    }

    private function fetchUrl(string $url, int $timeout = 10): ?string
    {
        // اول curl امتحان کن
        if (function_exists('curl_init')) {
            $ch = curl_init($url);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT        => $timeout,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_SSL_VERIFYPEER => false,
                CURLOPT_USERAGENT      => 'HarajinoUpdater/1.0',
            ]);
            $result = curl_exec($ch);
            $code   = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            if ($result !== false && $code === 200) return $result;
        }

        // fallback به file_get_contents
        $ctx = stream_context_create(['http' => [
            'timeout'    => $timeout,
            'user_agent' => 'HarajinoUpdater/1.0',
        ]]);
        $result = @file_get_contents($url, false, $ctx);
        return $result ?: null;
    }
    // ─────────────────────────────────────────

    public function index()
        {
            $current   = $this->currentVersion();
            $latest    = null;
            $changelog = null;
            $hasUpdate = false;
            $error     = null;

            try {
                $json = $this->fetchUrl(self::UPDATE_SERVER . '/version.json');
                if ($json) {
                    $json      = ltrim($json, "\xEF\xBB\xBF"); // حذف BOM
                    $data      = json_decode($json, true);
                    $latest    = $data['version'] ?? null;
                    $changelog = $data['changelog'] ?? null;
                    $hasUpdate = $latest && version_compare($latest, $current, '>');
                } else {
                    $error = 'اتصال به سرور آپدیت برقرار نشد.';
                }
            } catch (\Exception $e) {
                $error = 'خطا: ' . $e->getMessage();
            }

            return view('admin.update.index', compact(
                'current', 'latest', 'hasUpdate', 'changelog', 'error'
            ));
        }


    // ─────────────────────────────────────────
    // آپدیت خودکار از سرور
    // ─────────────────────────────────────────

    public function run(Request $request)
    {
        try {
            $json = $this->fetchUrl(self::UPDATE_SERVER . '/version.json', 15);

            if (!$json) throw new \Exception('دریافت اطلاعات از سرور ناموفق بود.');

            $json        = ltrim($json, "\xEF\xBB\xBF");
            $meta        = json_decode($json, true);
            $downloadUrl = $meta['download_url'] ?? null;
            $manifestUrl = $meta['manifest_url'] ?? null;
            $newVersion  = $meta['version'] ?? null;

            Log::info("Update check: version={$newVersion}, manifest_url=" . ($manifestUrl ?? 'none'));

            if (!$downloadUrl || !$newVersion) {
                return back()->with('error', 'اطلاعات آپدیت ناقص است.');
            }

            if (!version_compare($newVersion, $this->currentVersion(), '>')) {
                return back()->with('info', 'شما از آخرین نسخه استفاده می‌کنید.');
            }

            // دانلود manifest جداگانه اگه URL داشت
            $remoteManifestFiles = [];
            if ($manifestUrl) {
                $manifestJson = $this->fetchUrl($manifestUrl, 15);
                if ($manifestJson) {
                    $manifestData = json_decode($manifestJson, true);
                    if (is_array($manifestData) && isset($manifestData['files'])) {
                        foreach ($manifestData['files'] as $f) {
                            $remoteManifestFiles[] = ltrim(str_replace('\\', '/', $f), '/');
                        }
                        Log::info('Remote manifest files (' . count($remoteManifestFiles) . '): ' . implode(', ', array_slice($remoteManifestFiles, 0, 10)));
                    }
                }
            }

            // دانلود zip
            $zipPath = $this->updatesDir() . "/update-v{$newVersion}.zip";
            $content = $this->fetchUrl($downloadUrl, 120);

            if (!$content) throw new \Exception('دانلود فایل آپدیت ناموفق بود.');
            file_put_contents($zipPath, $content);

            $this->applyUpdateWithManifest($zipPath, $newVersion, $remoteManifestFiles);

            return back()->with('success', "آپدیت به نسخه {$newVersion} با موفقیت انجام شد.");

        } catch (\Exception $e) {
            Log::error('Auto update failed: ' . $e->getMessage());
            return back()->with('error', 'خطا: ' . $e->getMessage());
        }
    }

    // ─────────────────────────────────────────
    // آپلود دستی zip
    // ─────────────────────────────────────────

    public function upload(Request $request)
    {
        $request->validate(['zip_file' => 'required|file|mimes:zip|max:102400']);

        try {
            $zipPath = $this->updatesDir() . '/manual-update.zip';
            $request->file('zip_file')->move($this->updatesDir(), 'manual-update.zip');

            // خواندن نسخه از manifest با روش‌های مختلف
            $manifestFiles = $this->readManifestFromZip($zipPath);
            $manifest = null;

            // روش ۱: ZipArchive
            if (class_exists('ZipArchive')) {
                $zip = new ZipArchive();
                if ($zip->open($zipPath) === true) {
                    foreach (['manifest.json', 'MANIFEST.JSON', './manifest.json'] as $name) {
                        $content = $zip->getFromName($name);
                        if ($content !== false && !empty($content)) {
                            $manifest = json_decode($content, true);
                            break;
                        }
                    }
                    if (!$manifest) {
                        for ($i = 0; $i < $zip->numFiles; $i++) {
                            $stat = $zip->statIndex($i);
                            if ($stat && strtolower(basename($stat['name'])) === 'manifest.json') {
                                $manifest = json_decode($zip->getFromIndex($i), true);
                                break;
                            }
                        }
                    }
                    $zip->close();
                }
            }

            // روش ۲: unzip
            if (!$manifest && function_exists('shell_exec')) {
                $escaped = escapeshellarg($zipPath);
                $out = @shell_exec("unzip -p {$escaped} manifest.json 2>/dev/null");
                if ($out && str_contains($out, '"version"')) {
                    $manifest = json_decode($out, true);
                }
            }

            // روش ۳: از نام فایل آپلود شده
            $newVersion = $manifest['version'] ?? null;
            if (!$newVersion) {
                $originalName = $request->file('zip_file') ? $request->file('zip_file')->getClientOriginalName() : '';
                if (preg_match('/(\d+\.\d+\.\d+)/', $originalName, $m)) {
                    $newVersion = $m[1];
                }
            }

            if (!$newVersion) {
                throw new \Exception('نسخه در manifest مشخص نشده. لطفاً فایل zip معتبر آپلود کنید.');
            }

            $this->applyUpdate($zipPath, $newVersion);

            return back()->with('success', "آپدیت دستی به نسخه {$newVersion} با موفقیت انجام شد.");

        } catch (\Exception $e) {
            Log::error('Manual update failed: ' . $e->getMessage());
            return back()->with('error', 'خطا: ' . $e->getMessage());
        }
    }

    // ─────────────────────────────────────────
    // منطق اصلی آپدیت
    // ─────────────────────────────────────────

    private function applyUpdate(string $zipPath, string $newVersion): void
    {
        $this->applyUpdateWithManifest($zipPath, $newVersion, []);
    }

    private function applyUpdateWithManifest(string $zipPath, string $newVersion, array $remoteManifestFiles): void
    {
        $currentVersion = $this->currentVersion();

        // ۱. extract فایل‌ها
        $this->extractUpdate($zipPath);

        // ۲. اطمینان از وجود جدول migrations و اجرای migration های جدید
        $this->ensureMigrationsTable();
        $this->runPendingMigrations();

        // ۳. پاک کردن cache
        $this->clearAllCaches();

        // ۴. آپدیت version.json
        file_put_contents(base_path('version.json'), json_encode([
            'version'     => $newVersion,
            'released_at' => now()->toDateString(),
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        // ۵. پاک کردن zip دانلود شده
        @unlink($zipPath);

        Log::info("Update applied: v{$currentVersion} -> v{$newVersion}");
    }

    private function readManifestFromZip(string $zipPath): array
    {
        $manifestJson = null;

        // روش ۱: ZipArchive
        if (class_exists('ZipArchive')) {
            $zip = new ZipArchive();
            if ($zip->open($zipPath) === true) {
                // امتحان با نام‌های مختلف
                foreach (['manifest.json', 'MANIFEST.JSON', './manifest.json'] as $name) {
                    $content = $zip->getFromName($name);
                    if ($content !== false && !empty($content)) {
                        $manifestJson = $content;
                        break;
                    }
                }
                // اگه پیدا نشد، همه فایل‌ها رو بگرد
                if (!$manifestJson) {
                    for ($i = 0; $i < $zip->numFiles; $i++) {
                        $stat = $zip->statIndex($i);
                        if ($stat && strtolower(basename($stat['name'])) === 'manifest.json') {
                            $manifestJson = $zip->getFromIndex($i);
                            break;
                        }
                    }
                }
                $zip->close();
            }
        }

        // روش ۲: unzip command
        if (!$manifestJson && function_exists('shell_exec')) {
            $escaped = escapeshellarg($zipPath);
            $out = @shell_exec("unzip -p {$escaped} manifest.json 2>/dev/null");
            if ($out && str_contains($out, '"files"')) {
                $manifestJson = $out;
            }
        }

        // روش ۳: خواندن مستقیم از zip binary
        if (!$manifestJson) {
            $manifestJson = $this->extractManifestFromZipBinary($zipPath);
        }

        if ($manifestJson) {
            $manifest = json_decode($manifestJson, true);
            if (is_array($manifest) && isset($manifest['files'])) {
                $files = [];
                foreach ($manifest['files'] as $f) {
                    $files[] = ltrim(str_replace('\\', '/', $f), '/');
                }
                return $files;
            }
        }

        Log::warning('Could not read manifest from zip: ' . $zipPath);
        return [];
    }

    private function extractManifestFromZipBinary(string $zipPath): ?string
    {
        try {
            $content = file_get_contents($zipPath);
            if (!$content) return null;

            // پیدا کردن manifest.json در binary zip
            $pos = strpos($content, 'manifest.json');
            if ($pos === false) return null;

            // پیدا کردن شروع JSON بعد از نام فایل
            $jsonStart = strpos($content, '{', $pos);
            if ($jsonStart === false) return null;

            // پیدا کردن پایان JSON
            $depth = 0;
            $jsonEnd = $jsonStart;
            for ($i = $jsonStart; $i < strlen($content); $i++) {
                if ($content[$i] === '{') $depth++;
                elseif ($content[$i] === '}') {
                    $depth--;
                    if ($depth === 0) { $jsonEnd = $i; break; }
                }
            }

            $json = substr($content, $jsonStart, $jsonEnd - $jsonStart + 1);
            $decoded = json_decode($json, true);
            if (is_array($decoded) && isset($decoded['files'])) {
                return $json;
            }
        } catch (\Throwable $e) {}
        return null;
    }

    // ─────────────────────────────────────────
    // پاک کردن همه cache ها — هم Artisan هم مستقیم PHP
    // ─────────────────────────────────────────

    private function clearAllCaches(): void
    {
        // Artisan commands
        try { Artisan::call('config:clear'); } catch (\Throwable $e) {}
        try { Artisan::call('view:clear');   } catch (\Throwable $e) {}
        try { Artisan::call('cache:clear');  } catch (\Throwable $e) {}
        try { Artisan::call('route:clear');  } catch (\Throwable $e) {}

        // پاک کردن مستقیم فایل‌های view cache
        $viewCacheDir = storage_path('framework/views');
        if (is_dir($viewCacheDir)) {
            foreach (glob($viewCacheDir . '/*.php') as $file) {
                @unlink($file);
            }
        }

        // پاک کردن bootstrap cache
        foreach (['config.php', 'routes-v7.php', 'services.php', 'packages.php'] as $cf) {
            @unlink(base_path('bootstrap/cache/' . $cf));
        }

        // پاک کردن opcache اگه فعال باشه
        if (function_exists('opcache_reset')) {
            @opcache_reset();
        }
    }

    // ─────────────────────────────────────────
    // اطمینان از وجود جدول migrations
    // ─────────────────────────────────────────

    private function ensureMigrationsTable(): void
    {
        try {
            DB::select("SELECT 1 FROM migrations LIMIT 1");
        } catch (\Exception $e) {
            // جدول وجود نداره — بسازش
            DB::statement("CREATE TABLE IF NOT EXISTS `migrations` (
                `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
                `migration` varchar(255) NOT NULL,
                `batch` int NOT NULL,
                PRIMARY KEY (`id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
            Log::info('migrations table created during update');
        }
    }

    // ─────────────────────────────────────────
    // اجرای فقط migration های جدید (نه همه)
    // ─────────────────────────────────────────

    private function runPendingMigrations(): void
    {
        // migration هایی که قبلاً اجرا شدن (از جدول migrations)
        $ran = DB::table('migrations')->pluck('migration')->toArray();

        // جداول موجود در دیتابیس — برای تشخیص migration های قبلاً اجرا شده بدون ثبت
        $existingTables = collect(DB::select('SHOW TABLES'))->map(function ($t) {
            return array_values((array)$t)[0];
        })->toArray();

        $migrationPath = database_path('migrations');
        $files = glob($migrationPath . '/*.php');
        sort($files);

        $batch = (DB::table('migrations')->max('batch') ?? 0) + 1;
        $ran_count = 0;

        foreach ($files as $file) {
            $name = pathinfo($file, PATHINFO_FILENAME);

            // اگه قبلاً در جدول migrations ثبت شده، skip
            if (in_array($name, $ran)) continue;

            // اگه migration یه جدول میسازه که قبلاً وجود داره،
            // فقط ثبتش کن بدون اجرا
            $tableInName = $this->guessTableFromMigrationName($name);
            if ($tableInName && in_array($tableInName, $existingTables)) {
                DB::table('migrations')->insert(['migration' => $name, 'batch' => $batch]);
                Log::info("Migration registered (table exists): {$name}");
                continue;
            }

            try {
                $migration = require $file;
                $migration->up();
                DB::table('migrations')->insert(['migration' => $name, 'batch' => $batch]);
                $ran_count++;
                Log::info("Migration ran: {$name}");
            } catch (\Exception $e) {
                $msg = $e->getMessage();
                // خطای "already exists" یا "duplicate column" — ثبت کن و ادامه بده
                if (str_contains($msg, 'already exists') || str_contains($msg, '1050')
                    || str_contains($msg, '1060') || str_contains($msg, 'Duplicate column')) {
                    DB::table('migrations')->insert(['migration' => $name, 'batch' => $batch]);
                    Log::warning("Migration skipped (already exists): {$name}");
                } else {
                    Log::error("Migration failed: {$name} — {$msg}");
                    // خطا رو throw نکن — فقط log کن تا بقیه migration ها اجرا بشن
                    Log::error("Continuing despite error in: {$name}");
                }
            }
        }

        Log::info("Migrations complete: {$ran_count} new migrations ran");
    }

    /**
     * از اسم migration حدس بزن چه جدولی میسازه
     * مثال: 2024_01_01_create_users_table -> users
     */
    private function guessTableFromMigrationName(string $name): ?string
    {
        // فقط migration هایی که "create_X_table" دارن
        if (preg_match('/create_(\w+)_table/', $name, $m)) {
            return $m[1];
        }
        return null;
    }

    // ─────────────────────────────────────────
    // Extract فایل‌های آپدیت
    // ─────────────────────────────────────────

    private function extractUpdate(string $zipPath): void
    {
        $zip = new ZipArchive();
        if ($zip->open($zipPath) !== true) {
            throw new \Exception('باز کردن zip ناموفق بود.');
        }

        for ($i = 0; $i < $zip->numFiles; $i++) {
            $name = $zip->getNameIndex($i);

            // normalize slashes
            $name = str_replace('\\', '/', $name);

            // skip پوشه‌ها، manifest، مسیرهای خطرناک
            if (!$name
                || str_ends_with($name, '/')
                || $name === 'manifest.json'
                || str_contains($name, '..')
            ) continue;

            // basename باید یه فایل واقعی باشه
            $basename = basename($name);
            if (empty($basename) || !str_contains($basename, '.')) continue;

            $target    = base_path($name);
            $targetDir = dirname($target);

            if (!is_dir($targetDir)) {
                mkdir($targetDir, 0755, true);
            }

            $content = $zip->getFromIndex($i);
            if ($content === false) continue;

            file_put_contents($target, $content);
        }

        $zip->close();
    }

}
