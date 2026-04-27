<?php
/**
 * Cron Job Wrapper for shared hosting (e.g. ParsaPack)
 * که فقط اجرای فایل PHP رو در cron job اجازه میده
 *
 * در cPanel این فایل رو اینطوری تنظیم کن:
 * /usr/local/bin/lsphp /home/farnad/public_html/harajino/cron.php
 */

define('LARAVEL_START', microtime(true));

// مسیر root پروژه
$basePath = __DIR__;

// بارگذاری autoloader
require $basePath . '/vendor/autoload.php';

// بوت کردن Laravel
$app = require_once $basePath . '/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);

// اجرای schedule:run
$status = $kernel->call('schedule:run');

$kernel->terminate(new Symfony\Component\Console\Input\ArrayInput([]), new Symfony\Component\Console\Output\NullOutput());
