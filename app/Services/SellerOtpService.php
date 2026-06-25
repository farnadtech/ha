<?php

namespace App\Services;

use App\Models\OtpCode;
use App\Models\User;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\Log;

class SellerOtpService
{
    protected SmsService $sms;

    public function __construct(SmsService $sms)
    {
        $this->sms = $sms;
    }

    /**
     * Generate a 6-digit OTP code for contract verification
     */
    public function generateOtp(User $user, ?string $targetPhone = null): string
    {
        $phone = $targetPhone ?? $user->phone;

        // Invalidate any previous OTPs for this phone/purpose
        OtpCode::where('phone', $phone)
            ->where('purpose', 'seller_contract')
            ->where('used', false)
            ->update(['used' => true]);

        // Generate 6-digit code
        $code = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        // Store OTP (expires in 10 minutes)
        OtpCode::create([
            'phone' => $phone,
            'email' => $user->email,
            'code' => $code,
            'purpose' => 'seller_contract',
            'expires_at' => now()->addMinutes(10),
            'used' => false,
        ]);

        return $code;
    }

    /**
     * Send OTP code via SMS
     */
    public function sendOtp(User $user, string $code, ?string $targetPhone = null): bool
    {
        $phone = $targetPhone ?? $user->phone;
        
        // Get pattern ID from notification settings
        $notificationSetting = \App\Models\NotificationSetting::forEvent('seller_contract_verification');
        $patternId = $notificationSetting?->sms_pattern_id;

        try {
            if ($patternId) {
                // Send via pattern from notification settings
                $this->sms->sendByPatternId($phone, $patternId, [
                    'code' => $code,
                    'expiration_minutes' => '10',
                ]);
            } else {
                // Send as plain text
                $text = "کد تایید قرارداد فروشندگی شما: {$code}\nاعتبار: ۱۰ دقیقه";
                $this->sms->sendText($phone, $text);
            }

            Log::info("Seller contract OTP sent", [
                'user_id' => $user->id,
                'phone' => $phone,
                'pattern_id' => $patternId,
            ]);

            return true;
        } catch (\Exception $e) {
            Log::error("Failed to send seller contract OTP", [
                'user_id' => $user->id,
                'error' => $e->getMessage(),
            ]);
            return false;
        }
    }

    /**
     * Verify OTP code
     */
    public function verifyOtp(User $user, string $code, ?string $targetPhone = null): bool
    {
        $phone = $targetPhone ?? $user->phone;

        $otp = OtpCode::where('phone', $phone)
            ->where('purpose', 'seller_contract')
            ->where('code', $code)
            ->where('used', false)
            ->orderBy('created_at', 'desc')
            ->first();

        if (!$otp) {
            return false;
        }

        if (!$otp->isValid()) {
            return false;
        }

        // Mark as used
        $otp->update(['used' => true]);

        return true;
    }

    /**
     * Check if user has an unexpired, unused OTP
     */
    public function hasActiveOtp(User $user): bool
    {
        return OtpCode::where('phone', $user->phone)
            ->where('purpose', 'seller_contract')
            ->where('used', false)
            ->where('expires_at', '>', now())
            ->exists();
    }

    /**
     * Get the latest active OTP expiration time for user
     */
    public function getActiveOtpExpiry(User $user): ?\Carbon\Carbon
    {
        $otp = OtpCode::where('phone', $user->phone)
            ->where('purpose', 'seller_contract')
            ->where('used', false)
            ->where('expires_at', '>', now())
            ->orderBy('created_at', 'desc')
            ->first();

        return $otp ? $otp->expires_at : null;
    }
}
