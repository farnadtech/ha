<?php
/**
 * تست وضعیت سپرده‌ها و frozen
 */

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use App\Models\Listing;
use App\Models\AuctionParticipation;
use App\Models\WalletTransaction;

echo "=== تست وضعیت سپرده‌ها ===\n\n";

// بررسی کاربر زینب
$user = User::where('email', 'zb@gmail.com')->first();

if (!$user) {
    echo "❌ کاربر یافت نشد\n";
    exit;
}

echo "کاربر: {$user->name} ({$user->email})\n";
$wallet = $user->wallet;
echo "موجودی: " . number_format($wallet->balance) . " تومان\n";
echo "مسدود (frozen): " . number_format($wallet->frozen) . " تومان\n\n";

// بررسی سپرده‌های فعال
echo "=== سپرده‌های فعال (deposit_status = paid/frozen) ===\n";
$activeDeposits = AuctionParticipation::where('user_id', $user->id)
    ->whereIn('deposit_status', ['paid', 'frozen'])
    ->with('listing')
    ->get();

if ($activeDeposits->isEmpty()) {
    echo "✅ هیچ سپرده فعالی وجود ندارد\n\n";
} else {
    foreach ($activeDeposits as $p) {
        $listing = $p->listing;
        echo "📦 حراجی: {$listing->title} (ID: {$listing->id})\n";
        echo "   وضعیت حراجی: {$listing->status}\n";
        echo "   سپرده: " . number_format($p->deposit_amount) . " تومان\n";
        echo "   وضعیت سپرده: {$p->deposit_status}\n";
        echo "   برنده: " . ($listing->current_winner_id ? "کاربر {$listing->current_winner_id}" : "ندارد") . "\n";
        
        // بررسی اینکه آیا این کاربر برنده است
        if ($listing->current_winner_id == $user->id) {
            echo "   ⚠️ این کاربر برنده است - سپرده باید بلاک بمونه\n";
        } else {
            echo "   ⚠️ این کاربر برنده نیست - سپرده باید آزاد بشه\n";
        }
        echo "\n";
    }
}

// محاسبه frozen از روی تراکنش‌ها
echo "=== محاسبه frozen از روی تراکنش‌ها ===\n";
$freezeTransactions = WalletTransaction::where('user_id', $user->id)
    ->whereIn('type', ['freeze_deposit', 'release_deposit', 'deduct_frozen'])
    ->orderBy('created_at', 'asc')
    ->get();

$calculatedFrozen = 0;
$freezeByListing = [];

foreach ($freezeTransactions as $tx) {
    $listingId = $tx->reference_id;
    
    if ($tx->type === 'freeze_deposit') {
        $calculatedFrozen += abs($tx->amount);
        if (!isset($freezeByListing[$listingId])) {
            $freezeByListing[$listingId] = 0;
        }
        $freezeByListing[$listingId] += abs($tx->amount);
    } elseif (in_array($tx->type, ['release_deposit', 'deduct_frozen'])) {
        $calculatedFrozen -= abs($tx->amount);
        if (isset($freezeByListing[$listingId])) {
            $freezeByListing[$listingId] -= abs($tx->amount);
            if ($freezeByListing[$listingId] <= 0) {
                unset($freezeByListing[$listingId]);
            }
        }
    }
}

echo "Frozen محاسبه شده از تراکنش‌ها: " . number_format($calculatedFrozen) . " تومان\n";
echo "Frozen واقعی در دیتابیس: " . number_format($wallet->frozen) . " تومان\n";

if ($calculatedFrozen != $wallet->frozen) {
    echo "⚠️ اختلاف: " . number_format(abs($calculatedFrozen - $wallet->frozen)) . " تومان\n";
} else {
    echo "✅ محاسبات صحیح است\n";
}

if (!empty($freezeByListing)) {
    echo "\nFrozen به تفکیک حراجی:\n";
    foreach ($freezeByListing as $listingId => $amount) {
        $listing = Listing::find($listingId);
        $title = $listing ? $listing->title : "حذف شده";
        echo "  - حراجی {$listingId} ({$title}): " . number_format($amount) . " تومان\n";
    }
}

echo "\n=== تشخیص مشکل ===\n";

// مشکل 1: سپرده paid ولی حراجی تموم شده و کاربر برنده نیست
$problematic = AuctionParticipation::where('user_id', $user->id)
    ->whereIn('deposit_status', ['paid', 'frozen'])
    ->whereHas('listing', function($q) use ($user) {
        $q->whereIn('status', ['completed', 'failed', 'ended', 'cancelled'])
          ->where(function($q2) use ($user) {
              $q2->whereNull('current_winner_id')
                 ->orWhere('current_winner_id', '!=', $user->id);
          });
    })
    ->with('listing')
    ->get();

if ($problematic->isEmpty()) {
    echo "✅ مشکلی یافت نشد\n";
} else {
    echo "⚠️ {$problematic->count()} سپرده گیر کرده یافت شد:\n\n";
    foreach ($problematic as $p) {
        echo "  - حراجی: {$p->listing->title} (ID: {$p->listing_id})\n";
        echo "    وضعیت حراجی: {$p->listing->status}\n";
        echo "    سپرده: " . number_format($p->deposit_amount) . " تومان\n";
        echo "    وضعیت سپرده: {$p->deposit_status}\n";
        echo "    → این سپرده باید آزاد شود\n\n";
    }
    
    echo "برای فیکس این مشکل، فایل fix-orphaned-participations.php را اجرا کن:\n";
    echo "URL: " . url('/fix-orphaned-participations.php?fix=1') . "\n";
}

echo "\n=== پایان تست ===\n";
