# build-package.ps1
# ساخت پکیج نصبی کامل حراجینو
# Usage: .\build-package.ps1 -Version "1.0.0"

param(
    [Parameter(Mandatory=$true)]
    [string]$Version
)

$PackageName = "harajino-v$Version"
$OutputDir   = ".\dist"
$TempDir     = "$OutputDir\$PackageName"

# پوشه‌ها و فایل‌هایی که نباید در پکیج باشن
$Exclude = @(
    '.git',
    '.kiro',
    '.qoder',
    '.vscode',
    'node_modules',
    'storage\logs',
    'storage\framework\cache',
    'storage\framework\sessions',
    'storage\framework\views',
    'storage\backups',
    'storage\updates',
    'dist',
    'tests',
    '.env',
    'installed.lock',
    'build-update.ps1',
    'build-package.ps1',
    'UPDATE_GUIDE.md',
    'convert-to-blade.py',
    'DOCS',
    'code.html',
    'run-vite.ps1',
    'run-scheduler.bat',
    'phpunit.xml',
    'vite.config.js',
    'tailwind.config.js',
    'postcss.config.js',
    'package.json',
    'package-lock.json',
    'fix-server.php',
    'public\fix.php'
)

# فایل‌های bootstrap/cache که نباید در پکیج باشن
$ExcludeBootstrapCache = @('config.php', 'routes-v7.php', 'packages.php', 'services.php')

Write-Host "Building installation package v$Version ..." -ForegroundColor Cyan

# پاک کردن temp قبلی
if (Test-Path $TempDir) { Remove-Item -Recurse -Force $TempDir }
New-Item -ItemType Directory -Path $TempDir | Out-Null

# کپی فایل‌ها
Write-Host "Copying files..." -ForegroundColor Gray

Get-ChildItem -Path "." -Recurse | ForEach-Object {
    $relativePath = $_.FullName.Substring((Get-Location).Path.Length + 1)

    # چک exclude
    $skip = $false
    foreach ($ex in $Exclude) {
        if ($relativePath.StartsWith($ex) -or $relativePath -eq $ex) {
            $skip = $true; break
        }
    }
    if ($skip) { return }

    # حذف فایل‌های cached از bootstrap/cache
    if ($relativePath.StartsWith('bootstrap\cache\') -and -not $_.PSIsContainer) {
        if ($ExcludeBootstrapCache -contains $_.Name) { return }
    }

    # فایل‌های storage — فقط ساختار پوشه
    if ($relativePath.StartsWith('storage\') -and $_.PSIsContainer) {
        $dest = Join-Path $TempDir $relativePath
        if (-not (Test-Path $dest)) { New-Item -ItemType Directory -Path $dest -Force | Out-Null }
        return
    }
    if ($relativePath.StartsWith('storage\') -and -not $_.PSIsContainer) {
        if ($_.Name -ne '.gitignore') { return }
    }

    if ($_.PSIsContainer) {
        $dest = Join-Path $TempDir $relativePath
        if (-not (Test-Path $dest)) { New-Item -ItemType Directory -Path $dest -Force | Out-Null }
    } else {
        $dest    = Join-Path $TempDir $relativePath
        $destDir = Split-Path $dest -Parent
        if (-not (Test-Path $destDir)) { New-Item -ItemType Directory -Path $destDir -Force | Out-Null }
        Copy-Item $_.FullName $dest -Force
    }
}

# اطمینان از وجود پوشه‌های ضروری storage
$storageDirs = @(
    'storage\app\public',
    'storage\framework\cache\data',
    'storage\framework\sessions',
    'storage\framework\views',
    'storage\logs',
    'storage\backups',
    'storage\updates',
    'bootstrap\cache'
)
foreach ($dir in $storageDirs) {
    $dest = Join-Path $TempDir $dir
    if (-not (Test-Path $dest)) { New-Item -ItemType Directory -Path $dest -Force | Out-Null }
    $gi = Join-Path $dest '.gitignore'
    if (-not (Test-Path $gi)) { Set-Content $gi "*`n!.gitignore" }
}

Write-Host "Files copied." -ForegroundColor Green

# کپی install.php جداگانه
Copy-Item "install.php" "$OutputDir\install.php" -Force

# ساخت zip با Compress-Archive (از PowerShell 5+، بدون محدودیت path)
Write-Host "Creating zip..." -ForegroundColor Gray
if (-not (Test-Path $OutputDir)) { New-Item -ItemType Directory -Path $OutputDir | Out-Null }
$ZipPath = "$OutputDir\$PackageName.zip"
if (Test-Path $ZipPath) { Remove-Item $ZipPath }

# فعال کردن long path support برای zip
Add-Type -AssemblyName System.IO.Compression
Add-Type -AssemblyName System.IO.Compression.FileSystem

$TempDirFull = (Resolve-Path $TempDir).Path.TrimEnd('\')

# استفاده از ZipFile با long path — روش stream مستقیم
$fs = [System.IO.File]::Open($ZipPath, [System.IO.FileMode]::Create)
$archive = New-Object System.IO.Compression.ZipArchive($fs, [System.IO.Compression.ZipArchiveMode]::Create)

$files = Get-ChildItem -Path $TempDirFull -Recurse -File
$total = $files.Count
$done  = 0

foreach ($file in $files) {
    $entryName = $file.FullName.Substring($TempDirFull.Length + 1) -replace '\\', '/'
    try {
        # CreateEntry با کاراکترهای خاص مثل [ و ] مشکل داره — از روش مستقیم استفاده کن
        $entry = $archive.CreateEntry($entryName, [System.IO.Compression.CompressionLevel]::Optimal)
        $entryStream = $entry.Open()
        $fileBytes = [System.IO.File]::ReadAllBytes($file.FullName)
        $entryStream.Write($fileBytes, 0, $fileBytes.Length)
        $entryStream.Close()
        $done++
        if ($done % 500 -eq 0) {
            Write-Host "  $done / $total files..." -ForegroundColor Gray
        }
    } catch {
        Write-Host "  skip: $entryName ($($_.Exception.Message))" -ForegroundColor Yellow
    }
}

$archive.Dispose()
$fs.Dispose()

# پاک کردن temp
Remove-Item -Recurse -Force $TempDir

$zipSize = [math]::Round((Get-Item $ZipPath).Length / 1MB, 1)

Write-Host ""
Write-Host "Package ready! ($zipSize MB)" -ForegroundColor Green
Write-Host ""
Write-Host "Files in dist/:" -ForegroundColor Yellow
Write-Host "  install.php        <- installer (upload to server root)"
Write-Host "  $PackageName.zip   <- script files (upload to server root)"
Write-Host ""
Write-Host "Instructions for customer:" -ForegroundColor Cyan
Write-Host "  1. Upload install.php to server root"
Write-Host "  2. Upload $PackageName.zip to server root"
Write-Host "  3. Open https://yourdomain.com/install.php"
Write-Host "  4. Follow the wizard"
Write-Host "  5. Delete install.php after installation"
