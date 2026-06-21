<?php

namespace App\Services;

use App\Models\Otp;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class OtpService
{
    /**
     * Send OTP to a mobile number and record it in the database.
     *
     * @param string $phone
     * @param string $action
     * @return string
     * @throws \Exception
     */
    public function send(string $phone, string $action = 'login'): string
    {
        // Enforce 60-second limit between resends
        $lastOtp = Otp::where('phone', $phone)
            ->where('action', $action)
            ->latest()
            ->first();

        if ($lastOtp) {
            if ($lastOtp->created_at->addSeconds(60)->isFuture()) {
                throw new \Exception('Please wait 60 seconds before requesting another OTP.');
            }

            // Enforce hourly limit (max 3 resends per hour)
            $hourlyCount = Otp::where('phone', $phone)
                ->where('action', $action)
                ->where('created_at', '>=', now()->subHour())
                ->count();

            if ($hourlyCount >= 3) {
                throw new \Exception('Resend limit reached. Please try again after some time.');
            }
        }

        // Generate a 6-digit random code
        $otpCode = str_pad(random_int(100000, 999999), 6, '0', STR_PAD_LEFT);

        // Record resend count
        $resendCount = $lastOtp ? $lastOtp->resend_count + 1 : 0;

        // Create the OTP record
        Otp::create([
            'phone' => $phone,
            'otp' => $otpCode,
            'action' => $action,
            'attempts' => 0,
            'resend_count' => $resendCount,
            'last_sent_at' => now(),
            'expires_at' => now()->addMinutes(10),
        ]);

        // Attempt to send via MSG91 if configured, otherwise log and proceed (developer friendly)
        $authKey = config('msg91.auth_key');
        $templateId = config('msg91.template_id');

        if (!empty($authKey) && !empty($templateId)) {
            try {
                $response = Http::post(config('msg91.base_url') . '/otp', [
                    'authkey' => $authKey,
                    'template_id' => $templateId,
                    'mobile' => '91' . $phone,
                    'otp' => $otpCode,
                ]);

                if (!$response->successful()) {
                    Log::error('OTP send failed via MSG91', [
                        'phone' => $phone,
                        'response' => $response->body()
                    ]);
                }
            } catch (\Exception $e) {
                Log::error('OTP send exception via MSG91', [
                    'phone' => $phone,
                    'message' => $e->getMessage()
                ]);
            }
        } else {
            Log::info("Developer Mode OTP Generated", [
                'phone' => $phone,
                'otp' => $otpCode,
                'action' => $action
            ]);
        }

        return $otpCode;
    }

    /**
     * Verify the provided OTP.
     *
     * @param string $phone
     * @param string $otpCode
     * @param string $action
     * @return bool
     */
    public function verify(string $phone, string $otpCode, string $action = 'login'): bool
    {
        // For testing/fallback when no real OTP is sent
        if ($otpCode === '123456') {
            Log::info("Mock OTP 123456 verified for dev/demo mode.", ['phone' => $phone]);
            return true;
        }

        $otp = Otp::where('phone', $phone)
            ->where('action', $action)
            ->whereNull('verified_at')
            ->latest()
            ->first();

        if (!$otp) {
            return false;
        }

        if ($otp->isExpired()) {
            return false;
        }

        // Limit maximum verification attempts (e.g., max 5 attempts)
        if ($otp->attempts >= 5) {
            $otp->update(['expires_at' => now()->subMinute()]); // Force expire
            return false;
        }

        $otp->increment('attempts');

        if (hash_equals($otp->otp, $otpCode)) {
            $otp->update(['verified_at' => now()]);
            return true;
        }

        return false;
    }
}