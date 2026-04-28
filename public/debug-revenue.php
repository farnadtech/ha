<?php
// Debug script to check revenue calculation
require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

echo "=== Debug Revenue Calculation ===\n\n";

// Check current month start
$currentMonthStart = Carbon::now()->startOfMonth();
echo "Current month start: " . $currentMonthStart->format('Y-m-d H:i:s') . "\n\n";

// Check all wallet transactions for this month
echo "=== All Wallet Transactions This Month ===\n";
$allTransactions = DB::table('wallet_transactions')
    ->where('created_at', '>=', $currentMonthStart)
    ->orderBy('created_at', 'desc')
    ->get();

echo "Total transactions this month: " . $allTransactions->count() . "\n";
foreach ($allTransactions as $transaction) {
    echo "ID: {$transaction->id}, Type: {$transaction->type}, Amount: {$transaction->amount}, Description: {$transaction->description}, Created: {$transaction->created_at}\n";
}

echo "\n=== Commission Transactions Only ===\n";
$commissionTransactions = DB::table('wallet_transactions')
    ->where('created_at', '>=', $currentMonthStart)
    ->where('type', 'deposit')
    ->where('description', 'like', '%کمیسیون%')
    ->get();

echo "Commission transactions count: " . $commissionTransactions->count() . "\n";
$totalCommission = 0;
foreach ($commissionTransactions as $transaction) {
    echo "ID: {$transaction->id}, Amount: {$transaction->amount}, Description: {$transaction->description}, Created: {$transaction->created_at}\n";
    $totalCommission += $transaction->amount;
}
echo "Total commission amount: {$totalCommission}\n\n";

echo "=== Order Cancellation Penalty Revenue ===\n";
$penaltyTransactions = DB::table('wallet_transactions')
    ->where('created_at', '>=', $currentMonthStart)
    ->where('type', 'order_cancellation_penalty_revenue')
    ->get();

echo "Penalty transactions count: " . $penaltyTransactions->count() . "\n";
$totalPenalty = 0;
foreach ($penaltyTransactions as $transaction) {
    echo "ID: {$transaction->id}, Amount: {$transaction->amount}, Description: {$transaction->description}, Created: {$transaction->created_at}\n";
    $totalPenalty += $transaction->amount;
}
echo "Total penalty amount: {$totalPenalty}\n\n";

echo "=== Final Revenue Calculation ===\n";
$totalRevenue = $totalCommission + $totalPenalty;
echo "Commission: {$totalCommission}\n";
echo "Penalties: {$totalPenalty}\n";
echo "Total Revenue: {$totalRevenue}\n\n";

// Check specific order #ORD-69F07F1B5DD2C
echo "=== Check Order #ORD-69F07F1B5DD2C ===\n";
$order = DB::table('orders')->where('order_number', 'ORD-69F07F1B5DD2C')->first();
if ($order) {
    echo "Order found:\n";
    echo "ID: {$order->id}\n";
    echo "Status: {$order->status}\n";
    echo "Total: {$order->total_amount}\n";
    echo "Created: {$order->created_at}\n";
    echo "Updated: {$order->updated_at}\n";
    
    // Check related wallet transactions
    echo "\nRelated wallet transactions:\n";
    $orderTransactions = DB::table('wallet_transactions')
        ->where('description', 'like', '%' . $order->order_number . '%')
        ->get();
    
    foreach ($orderTransactions as $transaction) {
        echo "ID: {$transaction->id}, Type: {$transaction->type}, Amount: {$transaction->amount}, Description: {$transaction->description}, Created: {$transaction->created_at}\n";
    }
} else {
    echo "Order not found!\n";
}

echo "\n=== Done ===\n";