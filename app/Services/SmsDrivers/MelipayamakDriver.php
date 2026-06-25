<?php

namespace App\Services\SmsDrivers;

use Illuminate\Support\Facades\Log;

class MelipayamakDriver implements SmsDriverInterface
{
    protected array $config;

    const OTP_REST_URL  = 'https://rest.payamak-panel.com/api/SendSMS/SendOtp';
    const SEND_REST_URL = 'https://rest.payamak-panel.com/api/SendSMS/SendSMS';
    const SOAP_WSDL     = 'http://api.payamak-panel.com/post/Send.asmx?wsdl';

    public function __construct(array $config)
    {
        $this->config = $config;
    }

    public function isConfigured(): bool
    {
        return !empty($this->config['username']) && 
               (!empty($this->config['password']) || !empty($this->config['api_key']));
    }

    public function sendOtp(string $phone, string $code): array
    {
        if (!$this->isConfigured()) {
            return ['success' => false, 'message' => 'Melipayamak not configured.', 'response' => ''];
        }

        if (!empty($this->config['body_id'])) {
            return $this->sendByPattern($phone, $this->config['body_id'], [$code]);
        }

        return $this->sendViaSoapOtp2($phone, $code);
    }

    public function sendText(string $phone, string $text): array
    {
        if (!$this->isConfigured()) {
            return ['success' => false, 'message' => 'Melipayamak not configured.', 'response' => ''];
        }

        $data = [
            'username' => $this->config['username'],
            'password' => $this->getAuthPassword(),
            'to' => $phone,
            'from' => $this->config['from_number'] ?? '',
            'text' => $text,
            'isFlash' => false
        ];

        try {
            $result = $this->postJson(self::SEND_REST_URL, $data);
            $value = (string)($result['Value'] ?? '0');
            $status = (int)($result['RetStatus'] ?? 0);
            $success = $status === 1 && strlen($value) > 5;
            $message = $success ? "SMS sent (RecId: {$value})" : "Error: {$value}";
            
            Log::info('MelipayamakDriver::sendText', ['phone' => $phone, 'success' => $success]);
            
            return [
                'success' => $success,
                'message' => $message,
                'response' => json_encode($result, JSON_UNESCAPED_UNICODE)
            ];
        } catch (\Throwable $e) {
            return ['success' => false, 'message' => $e->getMessage(), 'response' => ''];
        }
    }

    public function sendByPattern(string $phone, string $patternId, array $params = []): array
    {
        try {
            ini_set('soap.wsdl_cache_enabled', '0');
            $client = new \SoapClient(self::SOAP_WSDL, ['exceptions' => true]);
            
            $textParams = implode(',', $params);
            
            Log::info('MelipayamakDriver::sendByPattern - Before sending', [
                'phone' => $phone,
                'patternId' => $patternId,
                'params' => $params,
                'textParams' => $textParams,
            ]);
            
            $result = $client->SendByBaseNumber2([
                'username' => $this->config['username'],
                'password' => $this->getAuthPassword(),
                'text' => $textParams,
                'to' => $phone,
                'bodyId' => (int)$patternId,
            ]);
            
            $recId = (string)($result->SendByBaseNumber2Result ?? '0');
            $success = strlen($recId) > 5 && (int)$recId > 0;
            
            Log::info('MelipayamakDriver::sendByPattern', [
                'phone' => $phone, 
                'success' => $success, 
                'recId' => $recId
            ]);
            
            return [
                'success' => $success,
                'message' => $success ? "Pattern SMS sent (RecId: {$recId})" : "Error: {$recId}",
                'response' => "SendByBaseNumber2Result: {$recId}"
            ];
        } catch (\Throwable $e) {
            Log::warning('MelipayamakDriver: Pattern failed, fallback to SendOtp2', [
                'error' => $e->getMessage()
            ]);
            return $this->sendViaSoapOtp2($phone, implode(',', $params));
        }
    }

    public function testConnection(string $testPhone): array
    {
        return $this->sendOtp($testPhone, '12345');
    }

    protected function sendViaSoapOtp2(string $phone, string $code): array
    {
        try {
            ini_set('soap.wsdl_cache_enabled', '0');
            $client = new \SoapClient(self::SOAP_WSDL, ['exceptions' => true]);
            
            $result = $client->SendOtp2([
                'username' => $this->config['username'],
                'password' => $this->getAuthPassword(),
                'to' => $phone,
                'from' => $this->config['from_number'] ?? '',
                'code' => $code,
            ]);
            
            $recId = (string)($result->SendOtp2Result ?? '0');
            $success = strlen($recId) > 10;
            
            Log::info('MelipayamakDriver::sendOtp2', [
                'phone' => $phone, 
                'success' => $success, 
                'recId' => $recId
            ]);
            
            return [
                'success' => $success,
                'message' => $success ? "OTP sent (RecId: {$recId})" : "Error: {$recId}",
                'response' => "SendOtp2Result: {$recId}"
            ];
        } catch (\Throwable $e) {
            Log::warning('MelipayamakDriver: SOAP failed, fallback to REST', [
                'error' => $e->getMessage()
            ]);
            return $this->sendOtpViaRest($phone, $code);
        }
    }

    protected function sendOtpViaRest(string $phone, string $code): array
    {
        $data = [
            'username' => $this->config['username'],
            'password' => $this->getAuthPassword(),
            'to' => $phone,
            'from' => $this->config['from_number'] ?? '',
            'code' => $code
        ];

        try {
            $result = $this->postJson(self::OTP_REST_URL, $data);
            $value = (string)($result['Value'] ?? '0');
            $status = (int)($result['RetStatus'] ?? 0);
            $success = $status === 1 && strlen($value) > 10;
            
            return [
                'success' => $success,
                'message' => $success ? "OTP sent via REST (RecId: {$value})" : "Error: {$value}",
                'response' => json_encode($result, JSON_UNESCAPED_UNICODE)
            ];
        } catch (\Throwable $e) {
            return ['success' => false, 'message' => $e->getMessage(), 'response' => ''];
        }
    }

    protected function getAuthPassword(): string
    {
        return !empty($this->config['api_key']) ? 
               $this->config['api_key'] : 
               ($this->config['password'] ?? '');
    }

    protected function postJson(string $url, array $data): array
    {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => json_encode($data),
            CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false,
            CURLOPT_TIMEOUT        => 60,
            CURLOPT_CONNECTTIMEOUT => 15,
        ]);
        
        $response = curl_exec($ch);
        $error = curl_error($ch);
        curl_close($ch);
        
        if ($error) {
            throw new \RuntimeException($error);
        }
        
        return json_decode($response, true) ?? [];
    }
}