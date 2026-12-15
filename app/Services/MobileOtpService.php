<?php

namespace App\Services;

use App\Contracts\SmsProviderInterface;
use App\Models\MobileOtp;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;

class MobileOtpService
{
    public const OTP_EXPIRY_MINUTES = 10;

    public const RESEND_COOLDOWN_SECONDS = 60;

    public const MAX_ATTEMPTS = 5;

    public const RATE_LIMIT_MAX_ATTEMPTS = 10;

    public function __construct(
        protected SmsProviderInterface $smsProvider,
    ) {}

    /**
     * Generate and send a new OTP to the user's phone.
     *
     * @return array{success: bool, message: string, retry_after?: int}
     */
    public function sendOtp(User $user): array
    {
        if (empty($user->phone)) {
            return [
                'success' => false,
                'message' => 'No mobile number is associated with this account.',
            ];
        }

        $rateLimitKey = 'mobile-otp-send:' . $user->id;
        if (RateLimiter::tooManyAttempts($rateLimitKey, self::RATE_LIMIT_MAX_ATTEMPTS)) {
            $seconds = RateLimiter::availableIn($rateLimitKey);

            return [
                'success' => false,
                'message' => "Too many OTP requests. Please try again in {$seconds} seconds.",
                'retry_after' => $seconds,
            ];
        }

        $latest = MobileOtp::query()
            ->where('user_id', $user->id)
            ->where('phone', $user->phone)
            ->whereNull('verified_at')
            ->latest('id')
            ->first();

        if ($latest && $latest->last_sent_at->addSeconds(self::RESEND_COOLDOWN_SECONDS)->isFuture()) {
            $seconds = (int) now()->diffInSeconds($latest->last_sent_at->addSeconds(self::RESEND_COOLDOWN_SECONDS));

            return [
                'success' => false,
                'message' => "Please wait {$seconds} seconds before requesting a new OTP.",
                'retry_after' => $seconds,
            ];
        }

        RateLimiter::hit($rateLimitKey, 3600);

        $otp = str_pad((string) random_int(0, 9999), 4, '0', STR_PAD_LEFT);
    //    \Log::info("otp is " . $user->phone . " - " . $otp);
        MobileOtp::query()->create([
            'user_id' => $user->id,
            'phone' => $user->phone,
            'otp_hash' => Hash::make($otp),
            'expires_at' => now()->addMinutes(self::OTP_EXPIRY_MINUTES),
            'attempts' => 0,
            'last_sent_at' => now(),
        ]);

        $this->smsProvider->send(
            $user->phone,
            "Your verification code is {$otp}. It expires in " . self::OTP_EXPIRY_MINUTES . ' minutes.'
        );

        return [
            'success' => true,
            'message' => 'A verification code has been sent to your mobile number.',
        ];
    }

    /**
     * Verify the provided OTP for the user.
     *
     * @return array{success: bool, message: string}
     */
    public function verifyOtp(User $user, string $otp): array
    {
        $rateLimitKey = 'mobile-otp-verify:' . $user->id;
        if (RateLimiter::tooManyAttempts($rateLimitKey, self::RATE_LIMIT_MAX_ATTEMPTS)) {
            $seconds = RateLimiter::availableIn($rateLimitKey);

            return [
                'success' => false,
                'message' => "Too many verification attempts. Please try again in {$seconds} seconds.",
            ];
        }

        RateLimiter::hit($rateLimitKey, 900);

        $record = MobileOtp::query()
            ->where('user_id', $user->id)
            ->where('phone', $user->phone)
            ->whereNull('verified_at')
            ->latest('id')
            ->first();

        if (! $record) {
            return [
                'success' => false,
                'message' => 'No active OTP found. Please request a new code.',
            ];
        }

        if ($record->isExpired()) {
            return [
                'success' => false,
                'message' => 'This OTP has expired. Please request a new code.',
            ];
        }

        if ($record->attempts >= self::MAX_ATTEMPTS) {
            return [
                'success' => false,
                'message' => 'Maximum verification attempts exceeded. Please request a new code.',
            ];
        }

        $record->increment('attempts');

        if (! Hash::check($otp, $record->otp_hash)) {
            return [
                'success' => false,
                'message' => 'The provided OTP is invalid.',
            ];
        }

        $record->forceFill(['verified_at' => now()])->save();
        $user->markPhoneAsVerified();

        return [
            'success' => true,
            'message' => 'Mobile number verified successfully.',
        ];
    }
}
