<?php
/**
 * تست باگ محاسبه frozen در پرداخت سفارش
 * 
 * سناریو:
 * 1. کاربر 1000 تومن سپرده روی حراجی A داره که هنوز آزاد نشده
 * 2. کاربر در حراجی B برنده میشه با سپرده 400 تومن
 * 3. مبلغ باقیمانده 31,600 تومن بلاک میشه
 * 4. پرداخت انجام میشه
 * 5. باید frozen = 1000 بمونه (سپرده حراجی A)
 */

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use App\Models\Wallet;
use App\Models\WalletTransaction;

echo "=== تست باگ محاسبه Frozen ===\n\n";

// پیدا کردن کاربر با مشکل
$user = User::where('email', 'zb@gmail.com')->first();

if (!$user) {
    echo "❌ کاربر یافت نشد\n";
    exit;
}

echo "کاربر: {$user->name} ({$user->email})\n";

$wallet = $user->wallet;
echo "موجودی فعلی: " . number_format($wallet->balance) . " تومان\n";
echo "موجودی مسدود فعلی: " . number_format($wallet->frozen) . " تومان\n\n";

// نمایش تراکنش‌های freeze/release
echo "=== تراکنش‌های Freeze/Release ===\n";
$freezeTransactions = WalletTransaction::where('user_id', $user->id)
    ->whereIn('type', ['freeze_deposit', 'release_deposit', 'deduct_frozen'])
    ->orderBy('created_at', 'desc')
    ->limit(10)
    ->get();

$totalFrozen = 0;
foreach ($freezeTransactions as $tx) {
    $date = \Morilog\Jalali\Jalalian::fromDateTime($tx->created_at)->format('Y/m/d H:i');
    $amount = number_format(abs($tx->amount));
    
    if ($tx->type === 'freeze_deposit') {
        $totalFrozen += abs($tx->amount);
        echo "🔒 {$date} - بلاک: {$amount} تومان - {$tx->description}\n";
        echo "   Frozen قبل: " . number_format($tx->frozen_before) . " → بعد: " . number_format($tx->frozen_after) . "\n";
    } elseif ($tx->type === 'release_deposit') {
        $totalFrozen -= abs($tx->amount);
        echo "🔓 {$date} - آزاد: {$amount} تومان - {$tx->description}\n";
        echo "   Frozen قبل: " . number_format($tx->frozen_before) . " → بعد: " . number_format($tx->frozen_after) . "\n";
    } elseif ($tx->type === 'deduct_frozen') {
        $totalFrozen -= abs($tx->amount);
        echo "💸 {$date} - کسر: {$amount} تومان - {$tx->description}\n";
        echo "   Frozen قبل: " . number_format($tx->frozen_before) . " → بعد: " . number_format($tx->frozen_after) . "\n";
    }
}

echo "\n=== محاسبه دستی ===\n";
echo "مجموع Freeze: " . number_format($totalFrozen) . " تومان\n";
echo "Frozen واقعی در دیتابیس: " . number_format($wallet->frozen) . " تومان\n";

if ($totalFrozen != $wallet->frozen) {
    echo "\n⚠️ اختلاف: " . number_format(abs($totalFrozen - $wallet->frozen)) . " تومان\n";
} else {
    echo "\n✅ محاسبات صحیح است\n";
}

// بررسی سپرده‌های آزاد نشده
echo "\n=== سپرده‌های آزاد نشده ===\n";
$unreleased = \App\Models\AuctionParticipation::where('user_id', $user->id)
    ->whereIn('deposit_status', ['paid', 'pending'])
    ->with('listing')
    ->get();

if ($unreleased->count() > 0) {
    foreach ($unreleased as $participation) {
        echo "📦 حراجی: {$participation->listing->title}\n";
        echo "   سپرده: " . number_format($participation->deposit_amount) . " تومان\n";
        echo "   وضعیت سپرده: {$participation->deposit_status}\n";
        echo "   وضعیت حراجی: {$participation->listing->status}\n";
    }
} else {
    echo "هیچ سپرده آزاد نشده‌ای وجود ندارد\n";
}

echo "\n=== پایان تست ===\n";
