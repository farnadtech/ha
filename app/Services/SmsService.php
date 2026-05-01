<?php

namespace App\Services;

use App\Models\SmsProvider;
use App\Services\SmsDrivers\SmsDriverInterface;
use Illuminate\Support\Facades\Log;

class SmsService
{
    protected ?SmsProvider $provider = null;
    protected ?SmsDriverInterface $driver = null;
    protected bool $loaded = false;

    public function __construct() {}

    protected function getProvider(): ?SmsProvider
    {
        if (!$this->loaded) {
            try {
                $this->provider = SmsProvider::getActive() ?? SmsProvider::getDefault();
            } catch (\Throwable $e) {
                $this->provider = null;
            }
            $this->loaded = true;
        }
        return $this->provider;
    }

    protected function getDriver(): ?SmsDriverInterface
    {
        if ($this->driver === null) {
            $provider = $this->getProvider();
            if (!$provider) return null;

            $driverClass = $provider->getDriverClass();
            if (!$driverClass || !class_exists($driverClass)) return null;

            $this->driver = new $driverClass($provider->config ?? []);
        }
        return $this->driver;
    }

    public function isConfigured(): bool
    {
        $driver = $this->getDriver();
        return $driver && $driver->isConfigured();
    }

    /** ارسال کد OTP - درگاه خودش فرمت رو میدونه */
    public function sendOtp(string $phone, string $code): bool
    {
        return $this->sendOtpWithLog($phone, $code)['success'];
    }

    public function sendOtpWithLog(string $phone, string $code): array
    {
        $driver = $this->getDriver();
        if (!$driver) {
            return ['success' => false, 'message' => 'درگاه پیامک تنظیم نشده!', 'response' => ''];
        }
        return $driver->sendOtp($phone, $code);
    }

    public function send(string $phone, string $text): array
    {
        $driver = $this->getDriver();
        if (!$driver) {
            return ['success' => false, 'message' => 'درگاه پیامک تنظیم نشده!', 'response' => ''];
        }
        return $driver->sendText($phone, $text);
    }

    public function sendText(string $phone, string $text): bool
    {
        return $this->send($phone, $text)['success'];
    }

    /**
     * ارسال با پترن - پارامترها رو بر اساس درگاه فعال تبدیل می‌کند
     *
     * ورودی: associative array مثل ['order_number' => 'ORD-1', 'amount' => '100,000']
     * ملی‌پیامک: indexed values → {0}, {1}, {2}
     * SMS.ir:    associative → #order_number#, #amount#
     */
    public function sendByPatternId(string $phone, string $patternId, array $params = []): bool
    {
        $driver = $this->getDriver();
        if (!$driver) return false;

        $providerName = $this->getProvider()?->name;
        $converted = ($providerName === 'melipayamak')
            ? array_values($params)
            : $params;

        return $driver->sendByPattern($phone, $patternId, $converted)['success'];
    }

    /** نام کوتاه درگاه فعال (melipayamak / smsir) */
    public function getActiveProviderName(): ?string
    {
        return $this->getProvider()?->name;
    }

    /** نام نمایشی درگاه فعال */
    public function getActiveProviderDisplayName(): ?string
    {
        return $this->getProvider()?->display_name;
    }

    public function testConnection(string $testPhone): array
    {
        $driver = $this->getDriver();
        if (!$driver) {
            return ['success' => false, 'message' => 'درگاه پیامک تنظیم نشده!', 'response' => ''];
        }
        return $driver->testConnection($testPhone);
    }

    public function forgetInstance(): void
    {
        $this->provider = null;
        $this->driver   = null;
        $this->loaded   = false;
    }
}
