<?php
/**
 * SMS Connection Diagnostic Tool
 * آدرس: /public/test-sms-connection.php
 * بعد از تست این فایل رو حذف کن!
 */

// جلوگیری از دسترسی عمومی
$secret = $_GET['key'] ?? '';
if ($secret !== 'sms_diag_2026') {
    die('Access denied. Add ?key=sms_diag_2026 to URL');
}

header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html dir="rtl">
<head><meta charset="utf-8"><title>SMS Connection Test</title>
<style>body{font-family:monospace;padding:20px;direction:rtl} .ok{color:green} .err{color:red} .warn{color:orange} pre{background:#f5f5f5;padding:10px;border-radius:4px;overflow-x:auto}</style>
</head>
<body>
<h2>تشخیص مشکل اتصال پیامک</h2>

<?php
function check(string $label, bool $result, string $detail = ''): void {
    $icon  = $result ? '✅' : '❌';
    $class = $result ? 'ok' : 'err';
    echo "<p><span class='{$class}'>{$icon} {$label}</span>";
    if ($detail) echo " — <small>{$detail}</small>";
    echo "</p>";
}

function curlGet(string $url, int $timeout = 10): array {
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => $timeout,
        CURLOPT_CONNECTTIMEOUT => 5,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => false,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_USERAGENT      => 'Mozilla/5.0',
    ]);
    $body    = curl_exec($ch);
    $code    = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $err     = curl_error($ch);
    $errno   = curl_errno($ch);
    curl_close($ch);
    return ['body' => $body, 'code' => $code, 'error' => $err, 'errno' => $errno];
}

// ─── ۱. PHP Extensions ───────────────────────────────────────────────────────
echo "<h3>۱. افزونه‌های PHP</h3>";
check('curl فعال است', extension_loaded('curl'));
check('openssl فعال است', extension_loaded('openssl'));
check('soap فعال است', extension_loaded('soap'), 'برای ملی‌پیامک لازم است');

// ─── ۲. curl info ─────────────────────────────────────────────────────────────
echo "<h3>۲. اطلاعات curl</h3>";
if (extension_loaded('curl')) {
    $info = curl_version();
    echo "<pre>curl version: {$info['version']}\nSSL: {$info['ssl_version']}\nProtocols: " . implode(', ', $info['protocols']) . "</pre>";
}

// ─── ۳. اتصال به اینترنت ─────────────────────────────────────────────────────
echo "<h3>۳. تست اتصال به اینترنت</h3>";

$tests = [
    'google.com'                          => 'https://www.google.com',
    'api.sms.ir'                          => 'https://api.sms.ir/v1',
    'rest.payamak-panel.com (ملی‌پیامک)' => 'https://rest.payamak-panel.com',
    'api.payamak-panel.com (SOAP)'        => 'http://api.payamak-panel.com/post/Send.asmx?wsdl',
];

foreach ($tests as $label => $url) {
    $r = curlGet($url, 8);
    if ($r['errno'] === 0 || $r['code'] > 0) {
        check($label, true, "HTTP {$r['code']}");
    } else {
        check($label, false, "errno={$r['errno']} — {$r['error']}");
    }
}

// ─── ۴. تست واقعی SMS.ir ─────────────────────────────────────────────────────
echo "<h3>۴. تست واقعی SMS.ir (بدون ارسال)</h3>";
$apiKey = $_GET['smsir_key'] ?? '';
if ($apiKey) {
    $ch = curl_init('https://api.sms.ir/v1/credit');
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 15,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_HTTPHEADER     => ["x-api-key: {$apiKey}", "Accept: application/json"],
    ]);
    $body = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $err  = curl_error($ch);
    curl_close($ch);

    if ($err) {
        check('SMS.ir API', false, $err);
    } else {
        $data = json_decode($body, true);
        $ok   = isset($data['status']) && $data['status'] == 1;
        check('SMS.ir API', $ok, "HTTP {$code} — " . ($ok ? "اعتبار: " . ($data['data']['credit'] ?? '?') : substr($body, 0, 100)));
    }
} else {
    echo "<p class='warn'>⚠️ برای تست SMS.ir کلید API رو به URL اضافه کن: <code>?key=sms_diag_2026&smsir_key=YOUR_API_KEY</code></p>";
}

// ─── ۵. تست واقعی ملی‌پیامک ──────────────────────────────────────────────────
echo "<h3>۵. تست واقعی ملی‌پیامک (بدون ارسال)</h3>";
$meliUser = $_GET['meli_user'] ?? '';
$meliPass = $_GET['meli_pass'] ?? '';
if ($meliUser && $meliPass) {
    $data = json_encode(['username' => $meliUser, 'password' => $meliPass]);
    $ch   = curl_init('https://rest.payamak-panel.com/api/SendSMS/GetCredit');
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => $data,
        CURLOPT_TIMEOUT        => 15,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
    ]);
    $body = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $err  = curl_error($ch);
    curl_close($ch);

    if ($err) {
        check('ملی‌پیامک REST API', false, $err);
    } else {
        $result = json_decode($body, true);
        $ok     = isset($result['Value']) && (float)$result['Value'] > 0;
        check('ملی‌پیامک REST API', $ok, "HTTP {$code} — " . substr($body, 0, 100));
    }
} else {
    echo "<p class='warn'>⚠️ برای تست ملی‌پیامک اضافه کن: <code>?key=sms_diag_2026&meli_user=USER&meli_pass=PASS</code></p>";
}

// ─── ۶. PHP timeout settings ─────────────────────────────────────────────────
echo "<h3>۶. تنظیمات PHP</h3>";
echo "<pre>";
echo "max_execution_time: " . ini_get('max_execution_time') . "\n";
echo "default_socket_timeout: " . ini_get('default_socket_timeout') . "\n";
echo "allow_url_fopen: " . ini_get('allow_url_fopen') . "\n";
echo "disable_functions: " . (ini_get('disable_functions') ?: 'none') . "\n";
echo "</pre>";
?>

<hr>
<p style="color:red"><strong>⚠️ این فایل رو بعد از تست حذف کن!</strong></p>
</body>
</html>
