<?php
// Check if site wallet exists and create if needed
require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Wallet;

echo "=== Site Wallet Check ===\n\n";

// Check if user with ID=1 exists
$siteUser = User::find(1);
if ($siteUser) {
    echo "Site user found:\n";
    echo "ID: {$siteUser->id}\n";
    echo "Name: {$siteUser->name}\n";
    echo "Email: {$siteUser->email}\n";
    echo "Role: {$siteUser->role}\n\n";
    
    // Check if wallet exists
    $wallet = $siteUser->wallet;
    if ($wallet) {
        echo "Site wallet found:\n";
        echo "ID: {$wallet->id}\n";
        echo "Balance: {$wallet->balance}\n";
        echo "Frozen: {$wallet->frozen}\n\n";
    } else {
        echo "Site wallet NOT found! Creating...\n";
        
        // Create wallet for site user
        $wallet = Wallet::create([
            'user_id' => $siteUser->id,
            'balance' => 0,
            'frozen' => 0,
        ]);
        
        echo "Site wallet created with ID: {$wallet->id}\n\n";
    }
} else {
    echo "Site user (ID=1) NOT found!\n";
    echo "Creating site user...\n";
    
    // Create site user
    $siteUser = User::create([
        'name' => 'سایت',
        'email' => 'site@system.local',
        'password' => bcrypt('random_password_' . time()),
        'role' => 'admin',
        'email_verified_at' => now(),
    ]);
    
    echo "Site user created with ID: {$siteUser->id}\n";
    
    // Create wallet
    $wallet = Wallet::create([
        'user_id' => $siteUser->id,
        'balance' => 0,
        'frozen' => 0,
    ]);
    
    echo "Site wallet created with ID: {$wallet->id}\n\n";
}

echo "=== Check Recent Transactions ===\n";
if (isset($wallet)) {
    $transactions = DB::table('wallet_transactions')
        ->where('wallet_id', $wallet->id)
        ->orderBy('created_at', 'desc')
        ->limit(10)
        ->get();
    
    echo "Recent transactions count: " . $transactions->count() . "\n";
    foreach ($transactions as $transaction) {
        echo "ID: {$transaction->id}, Type: {$transaction->type}, Amount: {$transaction->amount}, Description: {$transaction->description}, Created: {$transaction->created_at}\n";
    }
}

echo "\n=== Done ===\n";