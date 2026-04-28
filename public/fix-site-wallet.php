<?php
// Simple script to create site wallet
require __DIR__ . '/../vendor/autoload.php';

try {
    $app = require_once __DIR__ . '/../bootstrap/app.php';
    $kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
    $kernel->bootstrap();

    use Illuminate\Support\Facades\DB;
    use App\Models\User;
    use App\Models\Wallet;

    echo "Starting site wallet creation...\n";

    // Check if user with ID=1 exists
    $siteUser = User::find(1);
    
    if (!$siteUser) {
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
    } else {
        echo "Site user exists with ID: {$siteUser->id}\n";
    }
    
    // Check if wallet exists
    $wallet = Wallet::where('user_id', $siteUser->id)->first();
    
    if (!$wallet) {
        echo "Creating site wallet...\n";
        
        // Create wallet
        $wallet = Wallet::create([
            'user_id' => $siteUser->id,
            'balance' => 0,
            'frozen' => 0,
        ]);
        
        echo "Site wallet created with ID: {$wallet->id}\n";
    } else {
        echo "Site wallet exists with ID: {$wallet->id}\n";
        echo "Balance: {$wallet->balance}\n";
        echo "Frozen: {$wallet->frozen}\n";
    }
    
    echo "SUCCESS: Site wallet is ready!\n";
    
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . "\n";
    echo "Line: " . $e->getLine() . "\n";
}
?>