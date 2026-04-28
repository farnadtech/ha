<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use App\Models\User;

header('Content-Type: text/plain; charset=utf-8');

// 1. Find site account
$siteUser = User::where('is_site_account', true)->first();
echo "=== Site Account ===\n";
if ($siteUser) {
    echo "ID: {$siteUser->id}, Email: {$siteUser->email}\n";
    $wallet = $siteUser->wallet;
    echo "Wallet ID: " . ($wallet?->id ?? 'NOT FOUND') . "\n";
    echo "Balance: " . ($wallet?->balance ?? 0) . "\n\n";
} else {
    echo "NOT FOUND!\n\n";
}

// 2. All wallet transactions for site wallet
echo "=== All Site Wallet Transactions ===\n";
if ($siteUser?->wallet) {
    $txs = DB::table('wallet_transactions')
        ->where('wallet_id', $siteUser->wallet->id)
        ->orderBy('created_at', 'desc')
        ->get();
    echo "Count: " . $txs->count() . "\n";
    foreach ($txs as $tx) {
        echo "ID:{$tx->id} Type:{$tx->type} Amount:{$tx->amount} Desc:{$tx->description} Date:{$tx->created_at}\n";
    }
} else {
    echo "No wallet found\n";
}

// 3. Check order
echo "\n=== Order ORD-69F07F1B5DD2C ===\n";
$order = DB::table('orders')->where('order_number', 'ORD-69F07F1B5DD2C')->first();
if ($order) {
    echo "ID:{$order->id} Status:{$order->status} Total:{$order->total} payment_released_at:" . ($order->payment_released_at ?? 'NULL') . "\n";
    
    // All transactions related to this order
    echo "\nAll transactions for this order:\n";
    $txs = DB::table('wallet_transactions')
        ->where('reference_type', 'App\Models\Order')
        ->where('reference_id', $order->id)
        ->get();
    foreach ($txs as $tx) {
        echo "WalletID:{$tx->wallet_id} Type:{$tx->type} Amount:{$tx->amount} Desc:{$tx->description}\n";
    }
    
    // Transactions with order number in description
    $txs2 = DB::table('wallet_transactions')
        ->where('description', 'like', '%' . $order->order_number . '%')
        ->get();
    echo "\nTransactions with order number in description:\n";
    foreach ($txs2 as $tx) {
        echo "WalletID:{$tx->wallet_id} Type:{$tx->type} Amount:{$tx->amount} Desc:{$tx->description}\n";
    }
} else {
    echo "NOT FOUND\n";
}

// 4. All wallets
echo "\n=== All Wallets ===\n";
$wallets = DB::table('wallets')->join('users', 'wallets.user_id', '=', 'users.id')
    ->select('wallets.*', 'users.email', 'users.role', 'users.is_site_account')
    ->get();
foreach ($wallets as $w) {
    echo "WalletID:{$w->id} UserID:{$w->user_id} Email:{$w->email} Role:{$w->role} SiteAccount:{$w->is_site_account} Balance:{$w->balance}\n";
}
