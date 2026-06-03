<?php
/**
 * Harajino Storage Linker (Verbose Version)
 */

// فعال‌سازی نمایش خطاها
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>Harajino Storage Linker</h2>";

$baseDir = __DIR__;
$target = $baseDir . '/storage/app/public';
$link = $baseDir . '/public/storage';

echo "<b>Debug Info:</b><br>";
echo "Base Directory: " . $baseDir . "<br>";
echo "Target Path (Source): " . $target . " (" . (is_dir($target) ? "✅ exists" : "❌ NOT found") . ")<br>";
echo "Link Path (Destination): " . $link . "<br>";

if (file_exists($link)) {
    echo "Current Status: Destination already exists.<br>";
    if (is_link($link)) {
        echo "✅ It is already a symbolic link. Target: " . readlink($link) . "<br>";
    } else {
        echo "⚠️ It exists but is a DIRECTORY. Attempting to remove it...<br>";
        
        function deleteDir($dirPath) {
            if (!is_dir($dirPath)) return false;
            $files = array_diff(scandir($dirPath), array('.','..'));
            foreach ($files as $file) {
                (is_dir("$dirPath/$file")) ? deleteDir("$dirPath/$file") : unlink("$dirPath/$file");
            }
            return rmdir($dirPath);
        }

        if (deleteDir($link)) {
            echo "✅ Directory removed successfully.<br>";
        } else {
            echo "❌ FAILED to remove directory. Please delete 'public/storage' folder manually via FTP/File Manager.<br>";
        }
    }
} else {
    echo "Current Status: Destination does not exist. Good.<br>";
}

if (!file_exists($link)) {
    echo "<b>Attempting to create link...</b><br>";
    
    // روش ۱: symlink
    if (function_exists('symlink')) {
        if (@symlink($target, $link)) {
            echo "✅ SUCCESS: Symbolic link created using symlink() function.<br>";
        } else {
            $err = error_get_last();
            echo "❌ symlink() failed: " . ($err['message'] ?? 'Unknown error') . "<br>";
        }
    } else {
        echo "❌ symlink() function is DISABLED on this server.<br>";
    }

    // روش ۲: Artisan (اگر روش ۱ شکست خورد)
    if (!file_exists($link)) {
        echo "<b>Attempting via Artisan...</b><br>";
        $php = PHP_BINARY ?: 'php';
        $artisan = $baseDir . '/artisan';
        if (file_exists($artisan)) {
            $output = shell_exec("$php $artisan storage:link 2>&1");
            echo "Artisan Output: <pre>" . htmlspecialchars($output) . "</pre>";
            if (file_exists($link)) {
                echo "✅ SUCCESS: Link created via Artisan.<br>";
            } else {
                echo "❌ Artisan also failed.<br>";
            }
        } else {
            echo "❌ artisan file NOT found in root.<br>";
        }
    }
}

if (file_exists($link)) {
    echo "<br><b style='color:green'>Done! Please check your images now.</b>";
} else {
    echo "<br><b style='color:red'>Still failing. Please ask your hosting provider to create a symlink from '$target' to '$link'.</b>";
}

echo "<br><br><a href='/'>Back to Site</a>";
