<?php

namespace App\Services\SmsDrivers;

interface SmsDriverInterface
{
    /**
     * ارسال کد OTP
     */
    public function sendOtp(string $phone, string $code): array;

    /**
     * ارسال پیامک ساده
     */
    public function sendText(string $phone, string $text): array;

    /**
     * ارسال با الگو/پترن
     */
    public function sendByPattern(string $phone, string $patternId, array $params = []): array;

    /**
     * بررسی پیکربندی
     */
    public function isConfigured(): bool;

    /**
     * تست اتصال
     */
    public function testConnection(string $testPhone): array;
}