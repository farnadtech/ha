<?php
header('Content-Type: text/plain; charset=utf-8');

$envFile = __DIR__ . '/../.env';
$env = [];
foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
    if (strpos(trim($line), '#') === 0) continue;
    if (strpos($line, '=') !== false) {
        [$key, $val] = explode('=', $line, 2);
        $env[trim($key)] = trim($val, " \t\n\r\0\x0B\"'");
    }
}
$pdo = new PDO("mysql:host={$env['DB_HOST']};port={$env['DB_PORT']};dbname={$env['DB_DATABASE']};charset=utf8", $env['DB_USERNAME'], $env['DB_PASSWORD']);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

echo "=== Fixing orphaned frozen deposits ===\n\n";

// پیدا کردن freeze transactions که release ندارن
// ولی listing کامل شده و participation released هست
$orphans = $pdo->query("
    SELECT 
        wt.id as tx_id,
        wt.user_id,
        wt.amount,
        wt.reference_id as listing_id,
        u.name,
        w.id as wallet_id,
        w.frozen,
        w.balance,
        l.title as listing_title,
        l.status as listing_status
    FROM wallet_transactions wt
    JOIN users u ON u.id = wt.user_id
    JOIN wallets w ON w.user_id = wt.user_id
    JOIN listings l ON l.id = wt.reference_id
    WHERE wt.type = 'freeze_deposit'
    AND wt.reference_type = 'App\\\\Models\\\\Listing'
    AND u.is_site_account = 0
    AND w.frozen > 0
    AND l.status IN ('completed', 'failed', 'ended')
    AND NOT EXISTS (
        SELECT 1 FROM wallet_transactions wt2
        WHERE wt2.user_id = wt.user_id
        AND wt2.type IN ('release_deposit', 'deduct_frozen')
        AND wt2.reference_id = wt.reference_id
        AND wt2.reference_type = wt.reference_type
    )
    AND NOT EXISTS (
        SELECT 1 FROM auction_participations ap
        WHERE ap.user_id = wt.user_id
        AND ap.listing_id = wt.reference_id
        AND ap.deposit_status IN ('paid', 'frozen')
    )
")->fetchAll(PDO::FETCH_OBJ);

echo "Found " . count($orphans) . " orphaned frozen deposits\n\n";

foreach ($orphans as $o) {
    echo "User:{$o->user_id}({$o->name}) | listing:{$o->listing_id}({$o->listing_status}) | amount:{$o->amount} | wallet_frozen:{$o->frozen}\n";
}

if (empty($orphans)) {
    echo "Nothing to fix.\n";
    exit;
}

echo "\n=== Fixing... ===\n\n";

foreach ($orphans as $o) {
    $pdo->beginTransaction();
    try {
        // lockForUpdate
        $wallet = $pdo->query("SELECT * FROM wallets WHERE id = {$o->wallet_id} FOR UPDATE")->fetch(PDO::FETCH_OBJ);
        
        $releaseAmt = min($o->amount, max(0, $wallet->frozen));
        if ($releaseAmt <= 0) {
            echo "SKIP: user {$o->user_id} - no frozen to release\n";
            $pdo->commit();
            continue;
        }
        
        $newFrozen = $wallet->frozen - $releaseAmt;
        $newBalance = $wallet->balance + $releaseAmt;
        
        $pdo->exec("UPDATE wallets SET frozen = {$newFrozen}, balance = {$newBalance} WHERE id = {$o->wallet_id}");
        
        $stmt = $pdo->prepare("INSERT INTO wallet_transactions 
            (wallet_id, user_id, type, amount, final_amount, balance_before, balance_after, frozen_before, frozen_after, reference_type, reference_id, status, description, created_at)
            VALUES (?, ?, 'release_deposit', ?, ?, ?, ?, ?, ?, 'App\\Models\\Listing', ?, 'completed', ?, NOW())");
        
        $stmt->execute([
            $o->wallet_id,
            $o->user_id,
            $releaseAmt,
            $releaseAmt,
            $wallet->balance,
            $newBalance,
            $wallet->frozen,
            $newFrozen,
            $o->listing_id,
            "آزادسازی سپرده مزایده: {$o->listing_title}"
        ]);
        
        $pdo->commit();
        echo "FIXED: user {$o->user_id}({$o->name}) | released {$releaseAmt} | listing {$o->listing_id}\n";
        
    } catch (Exception $e) {
        $pdo->rollBack();
        echo "ERROR: user {$o->user_id}: " . $e->getMessage() . "\n";
    }
}

echo "\nDone!\n";


