<?php
/**
 * تست جامع سیستم مزایده
 * این فایل همه سناریوهای مهم رو بررسی می‌کنه
 */

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use App\Models\Listing;
use App\Models\AuctionParticipation;
use App\Models\Order;
use App\Models\SiteSetting;

echo "=== تست جامع سیستم مزایده ===\n\n";

$errors = [];
$warnings = [];
$passed = [];

// 1. بررسی تنظیمات
echo "1. بررسی تنظیمات...\n";
$settings = [
    'auction_finalize_deadline_hours' => SiteSetting::get('auction_finalize_deadline_hours', 24),
    'forfeit_to_site_percentage' => SiteSetting::get('forfeit_to_site_percentage', 100),
    'loser_fee_enabled' => SiteSetting::get('loser_fee_enabled', false),
    'loser_fee_percentage' => SiteSetting::get('loser_fee_percentage', 0),
    'auction_deposit_percentage' => SiteSetting::get('auction_deposit_percentage', 20),
];

foreach ($settings as $key => $value) {
    echo "   {$key}: {$value}\n";
}
$passed[] = "تنظیمات خوانده شد";

// 2. بررسی سپرده‌های گیر کرده
echo "\n2. بررسی سپرده‌های گیر کرده...\n";
$stuckDeposits = AuctionParticipation::whereIn('deposit_status', ['paid', 'frozen'])
    ->whereHas('listing', function($q) {
        $q->whereIn('status', ['completed', 'failed'])
          ->orWhere(function($q2) {
              $q2->where('status', 'ended')
                 ->where(function($q3) {
                     $q3->whereNull('listings.current_winner_id')
                        ->orWhereColumn('auction_participations.user_id', '!=', 'listings.current_winner_id');
                 });
          });
    })
    ->with(['user', 'listing'])
    ->get();

if ($stuckDeposits->isEmpty()) {
    $passed[] = "هیچ سپرده گیر کرده‌ای وجود ندارد";
    echo "   ✅ هیچ سپرده گیر کرده‌ای وجود ندارد\n";
} else {
    $warnings[] = "{$stuckDeposits->count()} سپرده گیر کرده یافت شد";
    echo "   ⚠️ {$stuckDeposits->count()} سپرده گیر کرده یافت شد:\n";
    foreach ($stuckDeposits as $p) {
        echo "      - کاربر {$p->user->name}: {$p->listing->title} ({$p->deposit_status})\n";
    }
}

// 3. بررسی consistency frozen vs transactions
echo "\n3. بررسی consistency موجودی مسدود...\n";
$users = User::whereHas('wallet')->with('wallet')->limit(10)->get();
foreach ($users as $user) {
    $wallet = $user->wallet;
    $freezeSum = \App\Models\WalletTransaction::where('user_id', $user->id)
        ->where('type', 'freeze_deposit')
        ->sum('amount');
    $releaseSum = \App\Models\WalletTransaction::where('user_id', $user->id)
        ->whereIn('type', ['release_deposit', 'deduct_frozen'])
        ->sum('amount');
    $calculated = $freezeSum - $releaseSum;
    
    if (abs($calculated - $wallet->frozen) > 1) {
        $errors[] = "کاربر {$user->name}: frozen={$wallet->frozen} ولی محاسبه شده={$calculated}";
        echo "   ❌ کاربر {$user->name}: frozen={$wallet->frozen} ولی محاسبه شده={$calculated}\n";
    }
}
if (empty($errors)) {
    $passed[] = "موجودی مسدود همه کاربران صحیح است";
    echo "   ✅ موجودی مسدود صحیح است\n";
}

// 4. بررسی سفارشات processing با frozen
echo "\n4. بررسی سفارشات processing...\n";
$processingOrders = Order::where('status', 'processing')
    ->with(['buyer.wallet', 'items.listing'])
    ->get();

foreach ($processingOrders as $order) {
    $buyer = $order->buyer;
    if (!$buyer || !$buyer->wallet) continue;
    
    // بررسی اینکه frozen کافی باشه
    if ($buyer->wallet->frozen < $order->total) {
        $warnings[] = "سفارش {$order->order_number}: frozen کمتر از total است";
        echo "   ⚠️ سفارش {$order->order_number}: frozen={$buyer->wallet->frozen} < total={$order->total}\n";
    }
}
if (count($processingOrders) == 0) {
    echo "   ℹ️ هیچ سفارش processing وجود ندارد\n";
} else {
    $passed[] = "{$processingOrders->count()} سفارش processing بررسی شد";
}

// 5. بررسی حراجی‌های ended بدون برنده
echo "\n5. بررسی حراجی‌های ended...\n";
$endedAuctions = Listing::where('status', 'ended')
    ->whereNull('current_winner_id')
    ->get();

if ($endedAuctions->isEmpty()) {
    $passed[] = "هیچ حراجی ended بدون برنده وجود ندارد";
    echo "   ✅ همه حراجی‌های ended برنده دارند\n";
} else {
    $warnings[] = "{$endedAuctions->count()} حراجی ended بدون برنده";
    echo "   ⚠️ {$endedAuctions->count()} حراجی ended بدون برنده (باید به failed تبدیل شوند)\n";
}

// 6. بررسی timeout deadline
echo "\n6. بررسی timeout deadline...\n";
$timedOut = Listing::where('status', 'ended')
    ->whereNotNull('finalization_deadline')
    ->where('finalization_deadline', '<=', now())
    ->get();

if ($timedOut->isEmpty()) {
    $passed[] = "هیچ حراجی timeout نشده وجود ندارد";
    echo "   ✅ هیچ حراجی timeout نشده وجود ندارد\n";
} else {
    $warnings[] = "{$timedOut->count()} حراجی timeout شده (باید ProcessFinalizationTimeout اجرا شود)";
    echo "   ⚠️ {$timedOut->count()} حراجی timeout شده:\n";
    foreach ($timedOut as $auction) {
        echo "      - {$auction->title} (deadline: {$auction->finalization_deadline})\n";
    }
}

// خلاصه
echo "\n=== خلاصه ===\n";
echo "✅ موارد صحیح: " . count($passed) . "\n";
foreach ($passed as $p) {
    echo "   - {$p}\n";
}

if (!empty($warnings)) {
    echo "\n⚠️ هشدارها: " . count($warnings) . "\n";
    foreach ($warnings as $w) {
        echo "   - {$w}\n";
    }
}

if (!empty($errors)) {
    echo "\n❌ خطاها: " . count($errors) . "\n";
    foreach ($errors as $e) {
        echo "   - {$e}\n";
    }
}

echo "\n=== پایان تست ===\n";
