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

    public function backupContents(string $backupName): \Illuminate\Http\JsonResponse
    {
        $backupDir = $this->backupsDir() . '/' . $backupName;
        if (!is_dir($backupDir)) {
            return response()->json(['error' => 'not found']);
        }

        $files = [];
        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($backupDir, \RecursiveDirectoryIterator::SKIP_DOTS)
        );
        foreach ($iterator as $file) {
            $fullPath = str_replace('\\', '/', $file->getPathname());
            $backupDirNorm = str_replace('\\', '/', rtrim($backupDir, '/\\'));
            $relativePath = ltrim(substr($fullPath, strlen($backupDirNorm)), '/');
            $files[] = $relativePath;
        }

        return response()->json(['backup' => $backupName, 'files' => $files, 'count' => count($files)]);
    }

    public function cronSetup()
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

    private function backupsDir(): string
    {
        $dir = storage_path('backups');
        if (!is_dir($dir)) mkdir($dir, 0755, true);
        return $dir;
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

            $backups = $this->listBackups();

            return view('admin.update.index', compact(
                'current', 'latest', 'hasUpdate', 'changelog', 'error', 'backups'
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
            $minVersion  = $meta['min_version'] ?? null;

            Log::info("Update check: version={$newVersion}, manifest_url=" . ($manifestUrl ?? 'none'));

            if (!$downloadUrl || !$newVersion) {
                return back()->with('error', 'اطلاعات آپدیت ناقص است.');
            }

            if (!version_compare($newVersion, $this->currentVersion(), '>')) {
                return back()->with('info', 'شما از آخرین نسخه استفاده می‌کنید.');
            }

            // چک کردن min_version
            if ($minVersion && version_compare($this->currentVersion(), $minVersion, '<')) {
                return back()->with('error', "این آپدیت نیاز به نسخه {$minVersion} یا بالاتر دارد. نسخه فعلی شما {$this->currentVersion()} است. لطفاً ابتدا آپدیت‌های میانی را نصب کنید یا با پشتیبانی تماس بگیرید.");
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

            // روش ۳: از نام فایل آپلود شده یا version_hint
            $newVersion = $manifest['version'] ?? null;
            if (!$newVersion) {
                // اول version_hint رو چک کن
                if ($request->filled('version_hint')) {
                    $hint = trim($request->version_hint);
                    if (preg_match('/^\d+\.\d+\.\d+/', $hint, $m)) {
                        $newVersion = $m[0];
                    }
                }
            }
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
    // Rollback به نسخه قبلی
    // ─────────────────────────────────────────

    public function rollback(Request $request)
    {
        $backupName = $request->input('backup');
        $backupDir  = $this->backupsDir() . '/' . $backupName;

        if (!$backupName || !is_dir($backupDir)) {
            return back()->with('error', 'بکاپ انتخاب شده یافت نشد.');
        }

        try {
            // بازگردانی فایل‌ها (فقط فایل‌هایی که در آن آپدیت تغییر کرده بودند)
            $restoredFiles = $this->restoreFiles($backupDir);

            // بازگردانی دیتابیس
            $dbDump = $backupDir . '/database.sql';
            if (file_exists($dbDump)) {
                $this->restoreDatabase($dbDump);
            }

            // بازگردانی version.json
            $versionFile = $backupDir . '/version.json';
            if (file_exists($versionFile)) {
                copy($versionFile, base_path('version.json'));
            }

            $this->clearAllCaches();

            $restoredVersion = $this->currentVersion();
            Log::info("Rollback to: {$backupName}, files restored: {$restoredFiles}");

            return back()->with('success', "بازگردانی انجام شد — نسخه {$restoredVersion} — {$restoredFiles} فایل بازگردانی شد + دیتابیس.");

        } catch (\Exception $e) {
            Log::error('Rollback failed: ' . $e->getMessage());
            return back()->with('error', 'خطا در بازگردانی: ' . $e->getMessage());
        }
    }

    // ─────────────────────────────────────────
    // حذف بکاپ
    // ─────────────────────────────────────────

    public function deleteBackup(Request $request)
    {
        $backupName = $request->input('backup');
        $backupDir  = $this->backupsDir() . '/' . $backupName;

        if ($backupName && is_dir($backupDir)) {
            $this->deleteDir($backupDir);
        }

        return back()->with('success', 'بکاپ حذف شد.');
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
        // ۱. خواندن manifest — اول از remote، بعد از zip
        $manifestFiles = $remoteManifestFiles;
        if (empty($manifestFiles)) {
            $manifestFiles = $this->readManifestFromZip($zipPath);
        }
        Log::info('applyUpdate manifest files (' . count($manifestFiles) . '): ' . implode(', ', array_slice($manifestFiles, 0, 10)));

        // ۲. بکاپ کامل قبل از آپدیت
        $currentVersion = $this->currentVersion();
        $backupName     = "backup-v{$currentVersion}-" . date('Ymd-His');
        $this->createFullBackupWithFiles($backupName, $manifestFiles);

        // ۳. extract فایل‌ها
        $this->extractUpdate($zipPath);

        // ۳.۵ حذف BOM از تمام فایل‌های PHP موجود
        $this->removeBomFromAllPhpFiles();

        // ۳.۶ اصلاح composer.lock برای Monolog (رفع مشکل PsrExt)
        $this->fixComposerLockMonolog();

        // ۴. اطمینان از وجود جدول migrations و اجرای migration های جدید
        $this->ensureMigrationsTable();
        $this->runPendingMigrations();

        // ۵. پاک کردن cache
        $this->clearAllCaches();

        // ۶. آپدیت version.json
        file_put_contents(base_path('version.json'), json_encode([
            'version'     => $newVersion,
            'released_at' => now()->toDateString(),
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        // ۷. پاک کردن zip دانلود شده
        @unlink($zipPath);

        Log::info("Update applied: v{$currentVersion} -> v{$newVersion}, backup: {$backupName}");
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
                // خطای "already exists" یا "duplicate column/key" — ثبت کن و ادامه بده
                $isHarmless = str_contains($msg, 'already exists')
                    || str_contains($msg, '1050')   // table already exists
                    || str_contains($msg, '1060')   // duplicate column
                    || str_contains($msg, '1061')   // duplicate key name
                    || str_contains($msg, 'Duplicate column')
                    || str_contains($msg, 'Duplicate key');

                // خطاهایی که migration قبلاً اجرا شده ولی ثبت نشده
                $alreadyDone = str_contains($msg, 'Unknown column')
                    || str_contains($msg, '1054')   // unknown column
                    || str_contains($msg, 'Cannot add or update a child row')
                    || str_contains($msg, '1452');  // FK constraint

                if ($isHarmless || $alreadyDone) {
                    DB::table('migrations')->insert(['migration' => $name, 'batch' => $batch]);
                    Log::warning("Migration registered despite error (harmless): {$name}");
                } else {
                    Log::error("Migration failed: {$name} — {$msg}");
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
    // بکاپ کامل با لیست فایل‌های مشخص
    // ─────────────────────────────────────────

    private function createFullBackupWithFiles(string $backupName, array $manifestFiles): void
    {
        $backupDir = $this->backupsDir() . '/' . $backupName;
        mkdir($backupDir, 0755, true);

        $filesToBackup = $manifestFiles;

        // فایل‌های مهم سیستمی
        $criticalFiles = [
            'routes/web.php',
            'routes/api.php',
            'app/Http/Kernel.php',
            'app/Providers/AppServiceProvider.php',
            'version.json',
        ];
        foreach ($criticalFiles as $f) {
            if (!in_array($f, $filesToBackup)) {
                $filesToBackup[] = $f;
            }
        }

        $backedUp = [];
        foreach ($filesToBackup as $file) {
            if (empty($file) || str_contains($file, '..')) continue;
            $src = base_path($file);
            if (!file_exists($src) || is_dir($src)) {
                Log::warning("Backup: file not found: {$src}");
                continue;
            }
            $dest    = $backupDir . '/' . $file;
            $destDir = dirname($dest);
            if (!is_dir($destDir)) mkdir($destDir, 0755, true);
            copy($src, $dest);
            $backedUp[] = $file;
        }

        Log::info('Backup files saved (' . count($backedUp) . '): ' . implode(', ', $backedUp));

        // بکاپ دیتابیس
        $this->backupDatabase($backupDir . '/database.sql');

        // metadata
        file_put_contents($backupDir . '/backup-info.json', json_encode([
            'version'    => $this->currentVersion(),
            'created_at' => now()->toDateTimeString(),
            'name'       => $backupName,
            'files'      => $filesToBackup,
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        // نگه داشتن فقط ۵ بکاپ آخر
        $this->pruneOldBackups(5);
    }

    // ─────────────────────────────────────────
    // بکاپ کامل (فایل‌ها + دیتابیس) — legacy
    // ─────────────────────────────────────────

    private function createFullBackup(string $backupName, string $zipPath): void
    {
        $backupDir = $this->backupsDir() . '/' . $backupName;
        mkdir($backupDir, 0755, true);

        $filesToBackup = [];

        // ۱. فایل‌هایی که در zip آپدیت هستن
        $zip = new ZipArchive();
        if ($zip->open($zipPath) === true) {
            $manifestJson = $zip->getFromName('manifest.json');
            $zip->close();

            if ($manifestJson) {
                $manifest = json_decode($manifestJson, true);
                Log::info('Backup manifest files: ' . implode(', ', $manifest['files'] ?? []));
                foreach ($manifest['files'] ?? [] as $file) {
                    $filesToBackup[] = ltrim(str_replace('\\', '/', $file), '/');
                }
            }
        }

        // ۲. فایل‌های مهم سیستمی که همیشه باید بکاپ داشته باشن
        $criticalFiles = [
            'routes/web.php',
            'routes/api.php',
            'app/Http/Kernel.php',
            'app/Providers/AppServiceProvider.php',
            'version.json',
        ];
        foreach ($criticalFiles as $f) {
            if (!in_array($f, $filesToBackup)) {
                $filesToBackup[] = $f;
            }
        }

        // کپی همه فایل‌ها
        foreach ($filesToBackup as $file) {
            if (empty($file) || str_contains($file, '..')) continue;
            $src = base_path($file);
            if (!file_exists($src) || is_dir($src)) {
                Log::warning("Backup: file not found or is dir: {$src}");
                continue;
            }
            $dest    = $backupDir . '/' . $file;
            $destDir = dirname($dest);
            if (!is_dir($destDir)) mkdir($destDir, 0755, true);
            copy($src, $dest);
        }

        // بکاپ version.json فعلی
        if (file_exists(base_path('version.json'))) {
            copy(base_path('version.json'), $backupDir . '/version.json');
        }

        // بکاپ دیتابیس
        $this->backupDatabase($backupDir . '/database.sql');

        // ذخیره metadata بکاپ
        file_put_contents($backupDir . '/backup-info.json', json_encode([
            'version'    => $this->currentVersion(),
            'created_at' => now()->toDateTimeString(),
            'name'       => $backupName,
            'files'      => $filesToBackup,
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        // نگه داشتن فقط ۵ بکاپ آخر
        $this->pruneOldBackups(5);
    }

    // ─────────────────────────────────────────
    // بکاپ دیتابیس
    // ─────────────────────────────────────────

    private function backupDatabase(string $outputPath): void
    {
        try {
            $db     = config('database.default');
            $config = config("database.connections.{$db}");

            if ($config['driver'] !== 'mysql') return;

            $host     = $config['host'];
            $port     = $config['port'] ?? 3306;
            $database = $config['database'];
            $username = $config['username'];
            $password = $config['password'];

            // بکاپ با PHP بدون نیاز به mysqldump
            $tables = DB::select('SHOW TABLES');
            $sql    = "-- Harajino Database Backup\n";
            $sql   .= "-- Date: " . now()->toDateTimeString() . "\n\n";
            $sql   .= "SET FOREIGN_KEY_CHECKS=0;\n\n";

            foreach ($tables as $tableObj) {
                $table = array_values((array)$tableObj)[0];

                // ساختار جدول
                $createTable = DB::select("SHOW CREATE TABLE `{$table}`");
                $createSql   = array_values((array)$createTable[0])[1];
                $sql .= "DROP TABLE IF EXISTS `{$table}`;\n";
                $sql .= $createSql . ";\n\n";

                // داده‌ها
                $rows = DB::table($table)->get();
                if ($rows->isEmpty()) continue;

                $columns = array_keys((array)$rows->first());
                $colList = '`' . implode('`, `', $columns) . '`';

                $sql .= "INSERT INTO `{$table}` ({$colList}) VALUES\n";
                $values = [];
                foreach ($rows as $row) {
                    $rowArr = (array)$row;
                    $vals   = array_map(function ($v) {
                        if ($v === null) return 'NULL';
                        return "'" . addslashes((string)$v) . "'";
                    }, $rowArr);
                    $values[] = '(' . implode(', ', $vals) . ')';
                }
                $sql .= implode(",\n", $values) . ";\n\n";
            }

            $sql .= "SET FOREIGN_KEY_CHECKS=1;\n";
            file_put_contents($outputPath, $sql);

        } catch (\Exception $e) {
            Log::warning('DB backup failed: ' . $e->getMessage());
        }
    }

    // ─────────────────────────────────────────
    // بازگردانی دیتابیس
    // ─────────────────────────────────────────

    private function restoreDatabase(string $sqlPath): void
    {
        $sql = file_get_contents($sqlPath);
        DB::unprepared($sql);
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

        $basePath = realpath(base_path()) . DIRECTORY_SEPARATOR;

        for ($i = 0; $i < $zip->numFiles; $i++) {
            $name = $zip->getNameIndex($i);

            // normalize slashes
            $name = str_replace('\\', '/', $name);

            // skip پوشه‌ها، manifest، مسیرهای خطرناک
            if (!$name
                || str_ends_with($name, '/')
                || $name === 'manifest.json'
                || str_contains($name, '..')
                || str_starts_with($name, '/')
            ) continue;

            // basename باید یه فایل واقعی باشه
            $basename = basename($name);
            if (empty($basename) || !str_contains($basename, '.')) continue;

            $target    = base_path($name);
            $targetDir = dirname($target);

            // Path traversal check: ensure target is within base_path
            $realTarget = realpath($targetDir);
            if ($realTarget === false) {
                // Directory doesn't exist yet, check the normalized path
                $normalizedTarget = realpath(dirname($targetDir)) . DIRECTORY_SEPARATOR . basename($targetDir);
                if (strpos($normalizedTarget . DIRECTORY_SEPARATOR, $basePath) !== 0) {
                    Log::warning("Blocked path traversal attempt in zip: {$name}");
                    continue;
                }
            } elseif (strpos($realTarget . DIRECTORY_SEPARATOR, $basePath) !== 0) {
                Log::warning("Blocked path traversal attempt in zip: {$name}");
                continue;
            }

            if (!is_dir($targetDir)) {
                mkdir($targetDir, 0755, true);
            }

            $content = $zip->getFromIndex($i);
            if ($content === false) continue;

            // حذف BOM از فایل‌های PHP
            if (str_ends_with($target, '.php')) {
                $content = preg_replace('/^\xEF\xBB\xBF/', '', $content);
                // حذف whitespace اضافی بعد از <?php
                $content = preg_replace('/^<\?php\s+/', '<?php ', $content);
                // حذف خط خالی بعد از <?php
                $content = preg_replace('/^<\?php\s*\n\s*\n/', "<?php\n", $content);
            }

            file_put_contents($target, $content);
        }

        $zip->close();
    }

    // ─────────────────────────────────────────
    // بازگردانی فایل‌ها از بکاپ
    // ─────────────────────────────────────────

    private function restoreFiles(string $backupDir): int
    {
        $backupDir = rtrim($backupDir, '/\\');
        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($backupDir, \RecursiveDirectoryIterator::SKIP_DOTS)
        );

        $count = 0;
        $restoredList = [];
        foreach ($iterator as $file) {
            // مسیر نسبی با forward slash
            $fullPath = str_replace('\\', '/', $file->getPathname());
            $backupDirNorm = str_replace('\\', '/', $backupDir);
            $relativePath = ltrim(substr($fullPath, strlen($backupDirNorm)), '/');

            // فایل‌های metadata بکاپ رو skip کن
            if (in_array($relativePath, ['database.sql', 'backup-info.json', 'version.json'])) continue;
            if (empty($relativePath)) continue;

            $target    = base_path($relativePath);
            $targetDir = dirname($target);
            if (!is_dir($targetDir)) mkdir($targetDir, 0755, true);

            if (copy($file->getPathname(), $target)) {
                $count++;
                $restoredList[] = $relativePath;
            }
        }

        Log::info('Rollback restored files (' . $count . '): ' . implode(', ', $restoredList));
        return $count;
    }

    // ─────────────────────────────────────────
    // لیست بکاپ‌ها
    // ─────────────────────────────────────────

    // ─────────────────────────────────────────
    // حذف BOM از تمام فایل‌های PHP
    // ─────────────────────────────────────────

    private function removeBomFromAllPhpFiles(): void
    {
        $directories = [
            base_path('app'),
            base_path('config'),
            base_path('database'),
            base_path('resources'),
            base_path('routes'),
        ];

        $totalFixed = 0;

        foreach ($directories as $dir) {
            if (!is_dir($dir)) continue;

            $iterator = new \RecursiveIteratorIterator(
                new \RecursiveDirectoryIterator($dir, \RecursiveDirectoryIterator::SKIP_DOTS),
                \RecursiveIteratorIterator::SELF_FIRST
            );

            foreach ($iterator as $file) {
                if ($file->isFile() && $file->getExtension() === 'php') {
                    $content = file_get_contents($file->getPathname());
                    $newContent = preg_replace('/^\xEF\xBB\xBF/', '', $content);
                    $newContent = preg_replace('/^<\?php\s+/', '<?php ', $newContent);
                    $newContent = preg_replace('/^<\?php\s*\n\s*\n/', "<?php\n", $newContent);

                    if ($newContent !== $content) {
                        file_put_contents($file->getPathname(), $newContent);
                        $totalFixed++;
                    }
                }
            }
        }

        if ($totalFixed > 0) {
            Log::info("BOM removed from {$totalFixed} PHP files after update");
        }
    }

    // ─────────────────────────────────────────
    // اصلاح composer.lock برای Monolog
    // ─────────────────────────────────────────

    private function fixComposerLockMonolog(): void
    {
        $composerLockPath = base_path('composer.lock');
        if (!file_exists($composerLockPath)) {
            Log::warning('composer.lock not found, skipping Monolog fix');
            return;
        }

        $lockContent = file_get_contents($composerLockPath);
        $lockData = json_decode($lockContent, true);

        if (!isset($lockData['packages'])) {
            Log::warning('Invalid composer.lock format, skipping Monolog fix');
            return;
        }

        $monologFixed = false;
        foreach ($lockData['packages'] as &$package) {
            if ($package['name'] === 'monolog/monolog') {
                // اطمینان از نسخه 3.x
                if (!isset($package['version']) || !str_starts_with($package['version'], '3.')) {
                    $package['version'] = '3.5.0';
                    $monologFixed = true;
                    Log::info('Monolog version fixed to 3.5.0 in composer.lock');
                }
            }
        }

        // حذف PsrExt اگر وجود دارد
        $lockData['packages'] = array_filter($lockData['packages'], function($package) {
            if ($package['name'] === 'psr-ext/log') {
                Log::info('Removed psr-ext/log from composer.lock to fix Monolog conflict');
                return false;
            }
            return true;
        });

        // بازسازی آرایه
        $lockData['packages'] = array_values($lockData['packages']);

        if ($monologFixed) {
            file_put_contents($composerLockPath, json_encode($lockData, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
            Log::info('composer.lock updated for Monolog compatibility');
        }
    }

    private function pruneOldBackups(int $keep = 5): void
    {
        $backups = $this->listBackups();
        // listBackups جدیدترین اول برمیگردونه
        $toDelete = array_slice($backups, $keep);
        foreach ($toDelete as $backup) {
            $dir = $this->backupsDir() . '/' . $backup['name'];
            if (is_dir($dir)) {
                $this->deleteDir($dir);
                Log::info("Old backup pruned: {$backup['name']}");
            }
        }
    }

    private function listBackups(): array
    {
        $backups = [];
        $dir     = $this->backupsDir();

        foreach (glob($dir . '/backup-*') as $path) {
            if (!is_dir($path)) continue;
            $infoFile = $path . '/backup-info.json';
            $info     = file_exists($infoFile)
                ? json_decode(file_get_contents($infoFile), true)
                : [];

            $backups[] = [
                'name'       => basename($path),
                'version'    => $info['version'] ?? '?',
                'created_at' => $info['created_at'] ?? '',
                'size'       => $this->dirSize($path),
            ];
        }

        // جدیدترین اول
        usort($backups, fn($a, $b) => strcmp($b['created_at'], $a['created_at']));
        return $backups;
    }

    private function dirSize(string $dir): string
    {
        $size = 0;
        foreach (new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($dir, \RecursiveDirectoryIterator::SKIP_DOTS)) as $file) {
            $size += $file->getSize();
        }
        if ($size < 1024) return $size . ' B';
        if ($size < 1048576) return round($size / 1024, 1) . ' KB';
        return round($size / 1048576, 1) . ' MB';
    }

    private function deleteDir(string $dir): void
    {
        foreach (new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($dir, \RecursiveDirectoryIterator::SKIP_DOTS),
            \RecursiveIteratorIterator::CHILD_FIRST
        ) as $file) {
            $file->isDir() ? rmdir($file->getPathname()) : unlink($file->getPathname());
        }
        rmdir($dir);
    }
}
