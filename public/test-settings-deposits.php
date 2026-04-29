<?php
/**
 * تست تنظیمات و سپرده‌های بلاک شده
 */

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\SiteSetting;
use App\Models\User;
use App\Models\Listing;
use App\Models\AuctionParticipation;

echo "=== تست تنظیمات و سپرده‌ها ===\n\n";

// 1. بررسی تنظیمات کارمزد بازندگان
echo "1. تنظیمات کارمزد بازندگان:\n";
$loserFeeEnabled = SiteSetting::get('loser_fee_enabled', false);
$loserFeePercentage = SiteSetting::get('loser_fee_percentage', 0);
echo "   فعال: " . ($loserFeeEnabled ? 'بله' : 'خیر') . "\n";
echo "   درصد: {$loserFeePercentage}%\n\n";

// 2. بررسی تنظیمات سپرده ضبط شده
echo "2. تنظیمات سپرده ضبط شده:\n";
$forfeitToSite = SiteSetting::get('forfeit_to_site_percentage', 100);
echo "   سهم سایت: {$forfeitToSite}%\n";
echo "   سهم فروشنده: " . (100 - $forfeitToSite) . "%\n\n";

// 3. بررسی حراجی haraj1
echo "3. بررسی حراجی haraj1:\n";
$haraj1 = Listing::where('title', 'haraj1')->first();
if ($haraj1) {
    echo "   ID: {$haraj1->id}\n";
    echo "   وضعیت: {$haraj1->status}\n";
    echo "   برنده: " . ($haraj1->current_winner_id ? "کاربر {$haraj1->current_winner_id}" : "ندارد") . "\n";
    echo "   سپرده مورد نیاز: " . number_format($haraj1->required_deposit) . " تومان\n\n";
    
    // بررسی شرکت‌کنندگان
    echo "   شرکت‌کنندگان:\n";
    $participants = AuctionParticipation::where('listing_id', $haraj1->id)
        ->with('user')
        ->get();
    
    foreach ($participants as $p) {
        $user = $p->user;
        echo "   - {$user->name} (ID: {$user->id})\n";
        echo "     سپرده: " . number_format($p->deposit_amount) . " تومان\n";
        echo "     وضعیت سپرده: {$p->deposit_status}\n";
        $isReleased = in_array($p->deposit_status, ['released', 'applied', 'forfeited']);
        echo "     آزاد شده: " . ($isReleased ? 'بله' : 'خیر') . "\n";
        
        // بررسی wallet
        $wallet = $user->wallet;
        echo "     موجودی: " . number_format($wallet->balance) . " تومان\n";
        echo "     مسدود: " . number_format($wallet->frozen) . " تومان\n\n";
    }
} else {
    echo "   ❌ حراجی haraj1 یافت نشد\n\n";
}

// 4. بررسی کاربر زینب (خریدار)
echo "4. بررسی کاربر زینب:\n";
$zeinab = User::where('email', 'zb@gmail.com')->first();
if ($zeinab) {
    echo "   نام: {$zeinab->name}\n";
    $wallet = $zeinab->wallet;
    echo "   موجودی: " . number_format($wallet->balance) . " تومان\n";
    echo "   مسدود: " . number_format($wallet->frozen) . " تومان\n\n";
    
    // سپرده‌های آزاد نشده (deposit_status = 'paid' یعنی هنوز بلاک است)
    echo "   سپرده‌های آزاد نشده:\n";
    $unreleased = AuctionParticipation::where('user_id', $zeinab->id)
        ->whereIn('deposit_status', ['paid', 'pending'])
        ->with('listing')
        ->get();
    
    if ($unreleased->count() > 0) {
        foreach ($unreleased as $p) {
            echo "   - {$p->listing->title} (ID: {$p->listing_id})\n";
            echo "     سپرده: " . number_format($p->deposit_amount) . " تومان\n";
            echo "     وضعیت: {$p->deposit_status}\n";
            echo "     وضعیت حراجی: {$p->listing->status}\n\n";
        }
    } else {
        echo "   ✅ همه سپرده‌ها آزاد شده‌اند\n\n";
    }
} else {
    echo "   ❌ کاربر یافت نشد\n\n";
}

echo "=== پایان تست ===\n";
