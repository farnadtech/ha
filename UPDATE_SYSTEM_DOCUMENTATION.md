# 📚 مستندات سیستم به‌روزرسانی خودکار و دستی حراجیو

## 🎯 خلاصه معماری سیستم

این سیستم یک پکیج ** differential update ** کامل است که امکان به‌روزرسانی خودکار و دستی نرم‌افزار Laravel را فراهم می‌کند. سیستم شامل:

1. **سرور آپدیت** (Update Server) - میزبان فایل‌های آپدیت
2. **سیستم ساخت پکیج** (Build System) - ساخت ZIP آپدیت از روی Git
3. **کلاینت آپدیت** (Client Update) - نصب‌کننده آپدیت روی سرور کاربر
4. **سیستم بکاپ و رول‌بک** (Backup & Rollback) - ایمنی در برابر خطا

---

## 🗂️ ساختار فایل‌های اصلی

| فایل | مسیر | توضیحات |
|------|------|---------|
| `build-update.ps1` | Root | ساخت پکیج آپدیت از تفاوت Git commits |
| `build-package.ps1` | Root | ساخت پکیج نصب اولیه کامل |
| `UpdateController.php` | `app/Http/Controllers/Admin/` | کنترلر اصلی آپدیت |
| `version.json` | Root | نسخه فعلی سیستم |
| `UPDATE_GUIDE.md` | Root | راهنمای داخلی تیم |

---

## 🔄 فلوچارت کلی فرآیند

```
┌─────────────────┐
│   Developer     │
│  تغییرات کد    │
└────────┬────────┘
         │
         ▼
┌─────────────────┐     ┌─────────────────┐
│   Git Commit    │────▶│  build-update   │
│   & Git Tag     │     │    .ps1         │
└─────────────────┘     └────────┬────────┘
                                 │
                                 ▼
                        ┌─────────────────┐
                        │   update-vX     │
                        │    .zip         │
                        │  + version.json │
                        └────────┬────────┘
                                 │
                    ┌────────────┴────────────┐
                    ▼                         ▼
           ┌─────────────────┐        ┌─────────────────┐
           │  آپلود به      │        │   Client Side   │
           │  iranbooklet.ir │        │   (کاربر)       │
           │  /harajino/     │        └────────┬────────┘
           └─────────────────┘                 │
                                              ▼
                                    ┌─────────────────┐
                                    │  UpdateController│
                                    │     index()     │
                                    │ بررسی نسخه جدید │
                                    └────────┬────────┘
                                             │
                                    ┌────────┴────────┐
                                    ▼                 ▼
                           ┌─────────────┐   ┌─────────────┐
                           │  آپدیت خودکار │   │  آپدیت دستی  │
                           │    run()     │   │   upload()   │
                           └──────┬──────┘   └──────┬──────┘
                                  │                 │
                                  └────────┬────────┘
                                           │
                                           ▼
                                  ┌─────────────────┐
                                  │  applyUpdate()  │
                                  │                 │
                                  │ 1. بکاپ‌گیری    │
                                  │ 2. استخراج ZIP  │
                                  │ 3. مایگریشن    │
                                  │ 4. پاک‌سازی کش  │
                                  │ 5. آپدیت ورژن  │
                                  └─────────────────┘
```

---

## 📦 1. سیستم ساخت پکیج (Build System)

### 1.1 build-update.ps1 - ساخت آپدیت incremental

این اسکریپت PowerShell تفاوت بین دو نسخه Git را شناسایی و فایل ZIP آپدیت می‌سازد.

**پارامترها:**
```powershell
\build-update.ps1 -Version "1.3.32" -FromTag "v1.3.31"
```

**عملکرد:**
1. دریافت لیست فایل‌های تغییرکرده از Git diff
2. فیلتر کردن فایل‌های غیرضروری (vendor, storage, node_modules)
3. شناسایی migration files برای آپدیت دیتابیس
4. ساخت `manifest.json` شامل:
   - نسخه
   - لیست فایل‌ها
   - لیست migrationها
   - فایل‌های حذف‌شده
5. ساخت ZIP و `version.json` برای سرور

**خروجی‌ها:**
- `dist/update-v1.3.32.zip` - فایل آپدیت
- `dist/update-v1.3.32.manifest.json` - منیفست جداگانه
- `dist/version.json` - اطلاعات نسخه برای سرور

### 1.2 build-package.ps1 - ساخت پکیج نصب کامل

پکیج نصب اولیه برای کاربران جدید (همه فایل‌ها به‌جز cache و log).

**خروجی:**
- `dist/harajio-v1.x.x.zip` - پکیج کامل
- `dist/install.php` - نصب‌کننده مستقل

---

## 🌐 2. سرور آپدیت (Update Server)

### 2.1 ساختار فایل‌های روی سرور

```
https://iranbooklet.ir/harajino/
├── version.json                    # آخرین نسخه + لینک دانلود
├── update-v1.3.32.zip             # فایل آپدیت
└── update-v1.3.32.manifest.json   # منیفست برای رول‌بک
```

### 2.2 فرمت version.json (سرور)

```json
{
    "version": "1.3.32",
    "min_version": "1.3.30",
    "changelog": "توضیحات آپدیت",
    "released_at": "2026-06-02",
    "download_url": "https://iranbooklet.ir/harajino/update-v1.3.32.zip",
    "manifest_url": "https://iranbooklet.ir/harajino/update-v1.3.32.manifest.json"
}
```

**فیلدها:**
- `min_version`: حداقل نسخه‌ای که می‌تواند به این نسخه آپدیت شود
- `manifest_url`: آدرس منیفست جداگانه برای رول‌بک

### 2.3 فرمت manifest.json

```json
{
    "version": "1.3.32",
    "from_version": "1.3.31",
    "released_at": "2026-06-02",
    "changelog": "Update to version 1.3.32",
    "files": [
        "app/Http/Controllers/NewController.php",
        "resources/views/new.blade.php"
    ],
    "migrations": [
        "database/migrations/2026_06_01_xxxxxx_new_table.php"
    ],
    "delete": [
        "old_file.php"
    ]
}
```

---

## 💻 3. کلاینت آپدیت (Client Update System)

### 3.1 فایل‌های کلیدی

- `UpdateController.php` - منطق اصلی آپدیت
- `index.blade.php` - رابط کاربری

### 3.2 متدهای اصلی UpdateController

#### `index()` - صفحه مدیریت آپدیت
```php
public function index() {
    // 1. خواندن version.json محلی
    $current = $this->currentVersion(); // از version.json
    
    // 2. دریافت نسخه از سرور
    $serverData = $this->fetchUrl(self::UPDATE_SERVER . '/version.json');
    
    // 3. مقایسه نسخه
    $hasUpdate = version_compare($latest, $current, '>');
    
    // 4. نمایش لیست بکاپ‌ها
    $backups = $this->listBackups();
}
```

#### `run()` - آپدیت خودکار
```php
public function run(Request $request) {
    // 1. دریافت اطلاعات از سرور
    $meta = json_decode($this->fetchUrl(self::UPDATE_SERVER . '/version.json'), true);
    
    // 2. چک min_version
    if (version_compare($current, $minVersion, '<')) {
        return error; // نسخه کاربر خیلی قدیمی است
    }
    
    // 3. دانلود ZIP
    $content = $this->fetchUrl($downloadUrl, 120);
    file_put_contents($zipPath, $content);
    
    // 4. اعمال آپدیت
    $this->applyUpdateWithManifest($zipPath, $newVersion, $remoteManifestFiles);
}
```

#### `upload()` - آپدیت دستی
```php
public function upload(Request $request) {
    // 1. اعتبارسنجی فایل ZIP
    $request->validate(['zip_file' => 'required|file|mimes:zip|max:102400']);
    
    // 2. خواندن نسخه از manifest
    $manifest = $this->readManifestFromZip($zipPath);
    
    // 3. اعمال آپدیت
    $this->applyUpdate($zipPath, $newVersion);
}
```

### 3.3 متد اصلی `applyUpdateWithManifest()`

```php
private function applyUpdateWithManifest(string $zipPath, string $newVersion, array $remoteManifestFiles): void
{
    // 1. خواندن manifest از ZIP یا remote
    $manifestFiles = $remoteManifestFiles ?: $this->readManifestFromZip($zipPath);
    
    // 2. بکاپ کامل قبل از آپدیت
    $backupName = "backup-v{$currentVersion}-" . date('Ymd-His');
    $this->createFullBackupWithFiles($backupName, $manifestFiles);
    
    // 3. استخراج فایل‌ها از ZIP
    $this->extractUpdate($zipPath);
    
    // 4. پاک‌سازی BOM از فایل‌های PHP
    $this->removeBomFromAllPhpFiles();
    
    // 5. اصلاح composer.lock
    $this->fixComposerLockMonolog();
    
    // 6. اطمینان از وجود جدول migrations
    $this->ensureMigrationsTable();
    
    // 7. اجرای migrationهای جدید
    $this->runPendingMigrations();
    
    // 8. پاک‌سازی کش
    $this->clearAllCaches();
    
    // 9. آپدیت version.json
    file_put_contents(base_path('version.json'), json_encode([
        'version' => $newVersion,
        'released_at' => now()->toDateString(),
    ]));
    
    // 10. حذف ZIP
    @unlink($zipPath);
}
```

---

## 🗄️ 4. سیستم مایگریشن (Database Migrations)

### 4.1 منطق اجرای migration

```php
private function runPendingMigrations(): void
{
    // 1. دریافت لیست migrationهای قبلاً اجرا شده
    $ran = DB::table('migrations')->pluck('migration')->toArray();
    
    // 2. اسکن پوشه migrations
    $files = glob(database_path('migrations') . '/*.php');
    
    foreach ($files as $file) {
        $name = pathinfo($file, PATHINFO_FILENAME);
        
        // اگه قبلاً اجرا شده، skip
        if (in_array($name, $ran)) continue;
        
        // اگه جدول وجود داره، فقط ثبت کن
        $tableInName = $this->guessTableFromMigrationName($name);
        if ($tableInName && in_array($tableInName, $existingTables)) {
            DB::table('migrations')->insert(['migration' => $name, 'batch' => $batch]);
            continue;
        }
        
        // اجرای migration
        $migration = require $file;
        $migration->up();
        DB::table('migrations')->insert(['migration' => $name, 'batch' => $batch]);
    }
}
```

### 4.2 مدیریت خطا در migration

```php
try {
    $migration->up();
    DB::table('migrations')->insert(['migration' => $name, 'batch' => $batch]);
} catch (\Exception $e) {
    // خطاهای بی‌ضرر: duplicate, already exists
    $isHarmless = str_contains($msg, 'already exists')
        || str_contains($msg, '1050')   // table already exists
        || str_contains($msg, '1060');  // duplicate column
    
    if ($isHarmless) {
        // ثبت کن و ادامه بده
        DB::table('migrations')->insert(['migration' => $name, 'batch' => $batch]);
    } else {
        // لاگ خطا ولی ادامه
        Log::error("Migration failed: {$name}");
    }
}
```

---

## 💾 5. سیستم بکاپ و رول‌بک

### 5.1 ساختار بکاپ

```
storage/backups/
└── backup-v1.3.31-20260602-143052/
    ├── app/
    │   └── Http/
    │       └── Controllers/
    │           └── ChangedFile.php    ← فایل‌های تغییرکرده
    ├── database.sql                  ← دامپ دیتابیس
    ├── version.json                  ← نسخه قبل از آپدیت
    └── backup-info.json              ← متادیتا
```

### 5.2 فرآیند بکاپ‌گیری

```php
private function createFullBackupWithFiles(string $backupName, array $manifestFiles): void
{
    // 1. فایل‌های لیست‌شده در manifest
    $filesToBackup = $manifestFiles;
    
    // 2. افزودن فایل‌های حیاتی سیستم
    $criticalFiles = [
        'routes/web.php',
        'app/Http/Kernel.php',
        'version.json',
    ];
    
    // 3. کپی فایل‌ها
    foreach ($filesToBackup as $file) {
        copy(base_path($file), $backupDir . '/' . $file);
    }
    
    // 4. بکاپ دیتابیس
    $this->backupDatabase($backupDir . '/database.sql');
    
    // 5. حفظ فقط 5 بکاپ آخر
    $this->pruneOldBackups(5);
}
```

### 5.3 بکاپ دیتابیس (PHP بدون mysqldump)

```php
private function backupDatabase(string $outputPath): void
{
    // 1. دریافت لیست جداول
    $tables = DB::select('SHOW TABLES');
    
    foreach ($tables as $table) {
        // 2. دریافت ساختار جدول
        $createTable = DB::select("SHOW CREATE TABLE `{$table}`");
        
        // 3. دریافت داده‌ها
        $rows = DB::table($table)->get();
        
        // 4. تولید INSERT statements
        $sql .= "INSERT INTO `{$table}` (...) VALUES ...";
    }
    
    file_put_contents($outputPath, $sql);
}
```

### 5.4 رول‌بک

```php
public function rollback(Request $request)
{
    $backupDir = $this->backupsDir() . '/' . $backupName;
    
    // 1. بازگردانی فایل‌ها
    $restoredFiles = $this->restoreFiles($backupDir);
    
    // 2. بازگردانی دیتابیس
    if (file_exists($dbDump)) {
        $this->restoreDatabase($dbDump);
    }
    
    // 3. بازگردانی version.json
    copy($backupDir . '/version.json', base_path('version.json'));
    
    // 4. پاک‌سازی کش
    $this->clearAllCaches();
}
```

---

## 🛡️ 6. امنیت و ایمنی

### 6.1 چک‌های امنیتی

```php
private function extractUpdate(string $zipPath): void
{
    for ($i = 0; $i < $zip->numFiles; $i++) {
        $name = $zip->getNameIndex($i);
        
        // 1. رد کردن مسیرهای خطرناک
        if (str_contains($name, '..')) continue;
        if (str_starts_with($name, '/')) continue;
        
        // 2. چک Path Traversal
        $target = base_path($name);
        $realTarget = realpath(dirname($target));
        if (strpos($realTarget, $basePath) !== 0) {
            Log::warning("Blocked path traversal: {$name}");
            continue;
        }
        
        // 3. استخراج فایل
        file_put_contents($target, $zip->getFromIndex($i));
    }
}
```

### 6.2 پاک‌سازی BOM

```php
private function removeBomFromAllPhpFiles(): void
{
    foreach ($phpFiles as $file) {
        $content = file_get_contents($file);
        
        // حذف UTF-8 BOM
        $content = preg_replace('/^\xEF\xBB\xBF/', '', $content);
        
        // استانداردسازی شروع PHP
        $content = preg_replace('/^<\?php\s+/', '<?php ', $content);
        
        file_put_contents($file, $content);
    }
}
```

---

## 📋 7. راه‌اندازی در پروژه جدید

### 7.1 نیازمندی‌های سرور آپدیت

```php
// کنترلر آپدیت - UpdateController.php
const UPDATE_SERVER = 'https://your-domain.com/updates';

public function currentVersion(): string {
    $path = base_path('version.json');
    if (!file_exists($path)) return '1.0.0';
    return json_decode(file_get_contents($path), true)['version'] ?? '1.0.0';
}
```

### 7.2 ساختار version.json محلی

```json
{
    "version": "1.0.0",
    "released_at": "2026-01-01"
}
```

### 7.3 روت‌ها

```php
Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {
    // صفحه مدیریت آپدیت
    Route::get('/update', [UpdateController::class, 'index'])->name('admin.update.index');
    
    // اجرای آپدیت خودکار
    Route::post('/update/run', [UpdateController::class, 'run'])->name('admin.update.run');
    
    // آپلود دستی
    Route::post('/update/upload', [UpdateController::class, 'upload'])->name('admin.update.upload');
    
    // رول‌بک
    Route::post('/update/rollback', [UpdateController::class, 'rollback'])->name('admin.update.rollback');
});
```

### 7.4 اسکریپت ساخت آپدیت (PowerShell)

```powershell
param(
    [Parameter(Mandatory=$true)] [string]$Version,
    [Parameter(Mandatory=$true)] [string]$FromTag
)

$OutputDir = Join-Path $PSScriptRoot "dist"
$TempDir = "$OutputDir\update-v$Version"

# 1. دریافت فایل‌های تغییرکرده
$ChangedRaw = git diff --name-status "$FromTag" HEAD

# 2. ساخت manifest
$manifest = [ordered]@{
    version = $Version
    files = $FilesToInclude
    migrations = $MigrationFiles
    delete = $DeletedFiles
}

# 3. ساخت ZIP
Add-Type -AssemblyName System.IO.Compression
$zip = [System.IO.Compression.ZipFile]::Open($ZipPath, 'Create')
# ... اضافه کردن فایل‌ها

# 4. خروجی version.json برای سرور
$serverVersion = [ordered]@{
    version = $Version
    min_version = $minVersion
    download_url = "https://your-domain.com/updates/update-v$Version.zip"
    manifest_url = "https://your-domain.com/updates/update-v$Version.manifest.json"
}
```

---

## 🔧 8. دستورالعمل استفاده روزمره

### 8.1 برای توسعه‌دهنده (ساخت آپدیت)

```bash
# 1. کامیت تغییرات
git add -A
git commit -m "feat: new feature"

# 2. ساخت پکیج آپدیت
.\build-update.ps1 -Version "1.3.32" -FromTag "v1.3.31"

# 3. آپلود به سرور
# - dist/update-v1.3.32.zip
# - dist/update-v1.3.32.manifest.json  
# - dist/version.json

# 4. تگ گذاری
git tag v1.3.32
git push origin main --tags
```

### 8.2 برای کاربر (نصب آپدیت)

1. ورود به پنل ادمین → بخش "آپدیت سیستم"
2. بررسی خودکار نسخه جدید
3. کلیک روی "نصب آپدیت" (بکاپ خودکار گرفته می‌شود)
4. یا آپلود دستی فایل ZIP

---

## 📊 9. نکات کلیدی برای پیاده‌سازی

| نکته | توضیحات |
|------|---------|
| **min_version** | اجازه آپدیت از نسخه‌های خیلی قدیمی را ندهید |
| **manifest.json** | برای رول‌بک دقیق، فایل حیاتی است |
| **migrations** | همیشه چک `hasColumn` و `hasTable` داشته باشید |
| **بکاپ‌گیری** | حداقل فایل‌های لیست‌شده در manifest + فایل‌های حیاتی |
| **BOM** | همیشه BOM را از PHP پاک کنید تا خطای headers already sent ندهد |
| **Cache** | بعد از آپدیت همه کش‌ها را پاک کنید |
| **ترتیب** | ابتدا فایل‌ها، سپس migrations، سپس پاک‌سازی کش |

---

## 🎯 خلاصه برای برنامه‌نویس

این سیستم از 3 بخش اصلی تشکیل شده:

1. **Build Script** (`build-update.ps1`): تفاوت Git را می‌گیرد و ZIP + manifest می‌سازد
2. **Update Server**: فقط یک هاست ساده با 3 فایل (version.json, zip, manifest)
3. **Client Controller** (`UpdateController.php`): دانلود، بکاپ، استخراج، migration، کش‌پاک‌کن

**نقاط قوت:**
- بکاپ خودکار قبل از هر آپدیت
- قابلیت رول‌بک
- آپدیت incremental (فقط فایل‌های تغییرکرده)
- مدیریت migrationهای دیتابیس
- پشتیبانی از آپدیت دستی و خودکار
