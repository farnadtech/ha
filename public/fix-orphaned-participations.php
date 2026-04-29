<?php
/**
 * فیکس سپرده‌هایی که deposit_status = paid هستن ولی frozen کیف پول صفره
 * این حالت وقتی پیش میاد که frozen به اشتباه صفر شده ولی participation آپدیت نشده
 */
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
$pdo = new PDO(
    "mysql:host={$env['DB_HOST']};port={$env['DB_PORT']};dbname={$env['DB_DATABASE']};charset=utf8",
    $env['DB_USERNAME'],
    $env['DB_PASSWORD']
);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$dryRun = !isset($_GET['fix']);

echo "=== بررسی سپرده‌های گیر کرده ===\n";
echo ($dryRun ? "حالت: DRY RUN (برای اجرای واقعی ?fix=1 اضافه کن)" : "حالت: FIX MODE") . "\n\n";

// حالت 1: participation = paid ولی listing تموم شده و کاربر برنده نیست
$stuck = $pdo->query("
    SELECT 
        ap.id as participation_id,
        ap.user_id,
        ap.listing_id,
        ap.deposit_amount,
        ap.deposit_status,
        u.name as user_name,
        u.email,
        w.id as wallet_id,
        w.frozen as wallet_frozen,
        w.balance as wallet_balance,
        l.title as listing_title,
        l.status as listing_status,
        l.current_winner_id
    FROM auction_participations ap
    JOIN users u ON u.id = ap.user_id
    JOIN wallets w ON w.user_id = ap.user_id
    JOIN listings l ON l.id = ap.listing_id
    WHERE ap.deposit_status IN ('paid', 'frozen')
    AND l.status IN ('completed', 'failed', 'ended', 'cancelled')
    AND (l.current_winner_id IS NULL OR l.current_winner_id != ap.user_id)
    ORDER BY ap.user_id, ap.listing_id
")->fetchAll(PDO::FETCH_OBJ);

echo "تعداد سپرده‌های گیر کرده: " . count($stuck) . "\n\n";

if (empty($stuck)) {
    echo "✅ هیچ سپرده گیر کرده‌ای وجود ندارد.\n";
    exit;
}

foreach ($stuck as $s) {
    echo "---\n";
    echo "کاربر: {$s->user_name} (ID:{$s->user_id}, {$s->email})\n";
    echo "حراجی: {$s->listing_title} (ID:{$s->listing_id}, وضعیت:{$s->listing_status})\n";
    echo "سپرده: " . number_format($s->deposit_amount) . " تومان | وضعیت: {$s->deposit_status}\n";
    echo "کیف پول - frozen: " . number_format($s->wallet_frozen) . " | balance: " . number_format($s->wallet_balance) . "\n";
    
    if ($s->wallet_frozen >= $s->deposit_amount) {
        echo "→ اقدام: آزادسازی " . number_format($s->deposit_amount) . " تومان از frozen\n";
    } else {
        echo "→ اقدام: فقط آپدیت deposit_status (frozen کافی نیست - احتمالاً قبلاً صفر شده)\n";
    }
}

if ($dryRun) {
    echo "\n\nبرای اجرای فیکس، آدرس را با ?fix=1 باز کن.\n";
    exit;
}

echo "\n\n=== اجرای فیکس ===\n\n";

$fixed = 0;
$errors = 0;

foreach ($stuck as $s) {
    $pdo->beginTransaction();
    try {
        // lockForUpdate
        $wallet = $pdo->query("SELECT * FROM wallets WHERE id = {$s->wallet_id} FOR UPDATE")->fetch(PDO::FETCH_OBJ);
        $participation = $pdo->query("SELECT * FROM auction_participations WHERE id = {$s->participation_id} FOR UPDATE")->fetch(PDO::FETCH_OBJ);

        // اگه در این فاصله آپدیت شده، skip
        if (!in_array($participation->deposit_status, ['paid', 'frozen'])) {
            echo "SKIP: participation {$s->participation_id} already updated\n";
            $pdo->commit();
            continue;
        }

        $releaseAmt = min($s->deposit_amount, max(0, $wallet->frozen));

        if ($releaseAmt > 0) {
            // frozen کافیه - آزاد کن
            $newFrozen = $wallet->frozen - $releaseAmt;
            $newBalance = $wallet->balance + $releaseAmt;

            $pdo->exec("UPDATE wallets SET frozen = {$newFrozen}, balance = {$newBalance} WHERE id = {$s->wallet_id}");

            $stmt = $pdo->prepare("INSERT INTO wallet_transactions 
                (wallet_id, user_id, type, amount, final_amount, balance_before, balance_after, frozen_before, frozen_after, reference_type, reference_id, status, description, created_at, updated_at)
                VALUES (?, ?, 'release_deposit', ?, ?, ?, ?, ?, ?, 'App\\Models\\Listing', ?, 'completed', ?, NOW(), NOW())");

            $stmt->execute([
                $s->wallet_id,
                $s->user_id,
                $releaseAmt,
                $releaseAmt,
                $wallet->balance,
                $newBalance,
                $wallet->frozen,
                $newFrozen,
                $s->listing_id,
                "آزادسازی سپرده مزایده (فیکس): {$s->listing_title}"
            ]);

            echo "FIXED (release): user {$s->user_id}({$s->user_name}) | listing {$s->listing_id} | released {$releaseAmt}\n";
        } else {
            // frozen صفره - فقط status رو آپدیت کن
            echo "FIXED (status only): user {$s->user_id}({$s->user_name}) | listing {$s->listing_id} | frozen was already 0\n";
        }

        // آپدیت deposit_status
        $pdo->exec("UPDATE auction_participations SET deposit_status = 'released', updated_at = NOW() WHERE id = {$s->participation_id}");

        $pdo->commit();
        $fixed++;

    } catch (Exception $e) {
        $pdo->rollBack();
        echo "ERROR: participation {$s->participation_id}: " . $e->getMessage() . "\n";
        $errors++;
    }
}

echo "\n=== نتیجه ===\n";
echo "فیکس شده: {$fixed}\n";
echo "خطا: {$errors}\n";
echo "Done!\n";
