<?php
/**
 * اسکریپت حذف BOM از فایل‌های PHP
 * این اسکریپت را در روت پروژه اجرا کنید
 */

echo "در حال حذف BOM از فایل‌های PHP...\n";

$directories = [
    __DIR__,
    __DIR__ . '/app',
    __DIR__ . '/config',
    __DIR__ . '/database',
    __DIR__ . '/resources',
    __DIR__ . '/routes',
];

$totalFixed = 0;

foreach ($directories as $dir) {
    if (!is_dir($dir)) {
        continue;
    }

    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($dir, RecursiveDirectoryIterator::SKIP_DOTS),
        RecursiveIteratorIterator::SELF_FIRST
    );

    foreach ($iterator as $file) {
        if ($file->isFile() && $file->getExtension() === 'php') {
            $content = file_get_contents($file->getPathname());
            
            // حذف BOM
            $newContent = preg_replace('/^\xEF\xBB\xBF/', '', $content);
            
            // حذف whitespace اضافی بعد از <?php
            $newContent = preg_replace('/^<\?php\s+/', '<?php ', $newContent);
            
            // حذف خط خالی بعد از <?php
            $newContent = preg_replace('/^<\?php\s*\n\s*\n/', "<?php\n", $newContent);
            
            if ($newContent !== $content) {
                file_put_contents($file->getPathname(), $newContent);
                $totalFixed++;
                echo "✓ اصلاح شد: " . $file->getPathname() . "\n";
            }
        }
    }
}

echo "\n✓ تعداد فایل‌های اصلاح شده: {$totalFixed}\n";
echo "✓ تمام فایل‌های PHP از BOM پاکسازی شدند.\n";
