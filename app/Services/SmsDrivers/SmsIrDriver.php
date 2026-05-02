<?php

namespace App\Services\SmsDrivers;

use Illuminate\Support\Facades\Log;

class SmsIrDriver implements SmsDriverInterface
{
    protected array $config;

    const BASE_URL = 'https://api.sms.ir/v1';

    public function __construct(array $config)
    {
        $this->config = $config;
    }

    public function isConfigured(): bool
    {
        // اگر template_id موجود باشد، فقط api_key کافی است
        if (!empty($this->config['template_id'])) {
            return !empty($this->config['api_key']);
        }
        // در غیر این صورت هم api_key و هم line_number لازم است
        return !empty($this->config['api_key']) && !empty($this->config['line_number']);
    }

    public function sendOtp(string $phone, string $code): array
    {
        if (!$this->isConfigured()) {
            return ['success' => false, 'message' => 'SMS.ir not configured.', 'response' => ''];
        }

        // اگر template_id موجود باشد از الگو استفاده کن
        if (!empty($this->config['template_id'])) {
            // نام پارامتر OTP در پترن - قابل تنظیم توسط ادمین (پیش‌فرض: OTP)
            $paramName = $this->config['otp_param_name'] ?? 'OTP';
            return $this->sendByPattern($phone, $this->config['template_id'], [$paramName => $code]);
        }

        // در غیر این صورت پیامک ساده ارسال کن
        $text = "کد تایید شما: {$code}";
        return $this->sendText($phone, $text);
    }

    public function sendText(string $phone, string $text): array
    {
        if (!$this->isConfigured()) {
            return ['success' => false, 'message' => 'SMS.ir not configured.', 'response' => ''];
        }

        // برای ارسال متن ساده، line_number الزامی است
        if (empty($this->config['line_number'])) {
            return ['success' => false, 'message' => 'Line number is required for text messages.', 'response' => ''];
        }

        $data = [
            'lineNumber' => $this->config['line_number'],
            'messageText' => $text,
            'mobiles' => [$phone]
        ];

        try {
            $response = $this->makeRequest('POST', '/send/bulk', $data);
            
            $success = isset($response['status']) && $response['status'] == 1;
            $message = $success ? 
                      "SMS sent successfully (MessageId: " . ($response['data']['messageId'] ?? 'N/A') . ")" : 
                      "Error: " . ($response['message'] ?? 'Unknown error');
            
            Log::info('SmsIrDriver::sendText', [
                'phone' => $phone, 
                'success' => $success,
                'response' => $response
            ]);
            
            return [
                'success' => $success,
                'message' => $message,
                'response' => json_encode($response, JSON_UNESCAPED_UNICODE)
            ];
        } catch (\Throwable $e) {
            Log::error('SmsIrDriver::sendText failed', ['error' => $e->getMessage()]);
            return ['success' => false, 'message' => $e->getMessage(), 'response' => ''];
        }
    }

    public function sendByPattern(string $phone, string $patternId, array $params = []): array
    {
        if (!$this->isConfigured()) {
            return ['success' => false, 'message' => 'SMS.ir not configured.', 'response' => ''];
        }

        // تبدیل پارامترها به فرمت SMS.ir: [{'name': 'key', 'value': 'val'}, ...]
        $parameters = [];
        foreach ($params as $key => $value) {
            $parameters[] = [
                'name'  => (string)$key,
                'value' => (string)$value,
            ];
        }

        $data = [
            'templateId' => (int)$patternId,
            'mobile'     => $phone,
            'parameters' => $parameters,
        ];

        try {
            $response = $this->makeRequest('POST', '/send/verify', $data);
            
            $success = isset($response['status']) && $response['status'] == 1;
            $message = $success ? 
                      "Pattern SMS sent successfully (MessageId: " . ($response['data']['messageId'] ?? 'N/A') . ")" : 
                      "Error: " . ($response['message'] ?? 'Unknown error');
            
            Log::info('SmsIrDriver::sendByPattern', [
                'phone' => $phone, 
                'patternId' => $patternId,
                'success' => $success,
                'response' => $response
            ]);
            
            return [
                'success' => $success,
                'message' => $message,
                'response' => json_encode($response, JSON_UNESCAPED_UNICODE)
            ];
        } catch (\Throwable $e) {
            Log::error('SmsIrDriver::sendByPattern failed', ['error' => $e->getMessage()]);
            return ['success' => false, 'message' => $e->getMessage(), 'response' => ''];
        }
    }

    public function testConnection(string $testPhone): array
    {
        return $this->sendOtp($testPhone, '12345');
    }

    /**
     * ارسال درخواست به API
     */
    protected function makeRequest(string $method, string $endpoint, array $data = []): array
    {
        $url = self::BASE_URL . $endpoint;
        
        $headers = [
            'Content-Type: application/json',
            'Accept: application/json',
            'x-api-key: ' . $this->config['api_key']
        ];

        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL            => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER     => $headers,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false,
            CURLOPT_TIMEOUT        => 60,
            CURLOPT_CONNECTTIMEOUT => 15,
        ]);

        if ($method === 'POST' && !empty($data)) {
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        }

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        if ($error) {
            throw new \RuntimeException("cURL Error: {$error}");
        }

        if ($httpCode >= 400) {
            throw new \RuntimeException("HTTP Error {$httpCode}: {$response}");
        }

        $decoded = json_decode($response, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new \RuntimeException("Invalid JSON response: {$response}");
        }

        return $decoded;
    }

    /**
     * دریافت اعتبار حساب
     */
    public function getCredit(): array
    {
        try {
            $response = $this->makeRequest('GET', '/credit');
            return [
                'success' => isset($response['status']) && $response['status'] == 1,
                'credit' => $response['data']['credit'] ?? 0,
                'response' => $response
            ];
        } catch (\Throwable $e) {
            return ['success' => false, 'credit' => 0, 'error' => $e->getMessage()];
        }
    }
}