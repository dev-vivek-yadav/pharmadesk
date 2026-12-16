<?php

namespace App\Services;

use App\Contracts\SmsGateway;
use App\Models\User;
use App\Services\Sms\LogSmsGateway;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use InvalidArgumentException;

class OtpService
{
    public const EXPIRY_MINUTES = 5;

    public const MAX_ATTEMPTS = 5;

    public function gateway(): SmsGateway
    {
        $driver = config('services.sms.driver', 'log');

        return match ($driver) {
            'log' => app(LogSmsGateway::class),
            default => throw new InvalidArgumentException("Unsupported SMS driver [{$driver}]."),
        };
    }

    public function send(User $user): string
    {
        $otp = (string) random_int(1000, 9999);

        $user->update([
            'otp_code_hash' => Hash::make($otp),
            'otp_expires_at' => now()->addMinutes(self::EXPIRY_MINUTES),
            'otp_attempts' => 0,
        ]);

        $appName = config('app.name', 'RxDesk');
        $message = "Your {$appName} verification code is {$otp}. Valid for " . self::EXPIRY_MINUTES . ' minutes.';

        $this->gateway()->send($user->phone, $message);

        return $otp;
    }

    /**
     * @return array{ok: bool, error: ?string}
     */
    public function verify(User $user, string $code): array
    {
        if (! $user->otp_code_hash || ! $user->otp_expires_at) {
            return ['ok' => false, 'error' => 'No active OTP found. Please request a new OTP.'];
        }

        if (now()->greaterThan($user->otp_expires_at)) {
            return ['ok' => false, 'error' => 'OTP expired. Please request a new OTP.'];
        }

        if ($user->otp_attempts >= self::MAX_ATTEMPTS) {
            return ['ok' => false, 'error' => 'Too many wrong attempts. Please resend OTP.'];
        }

        if (! Hash::check($code, $user->otp_code_hash)) {
            $user->increment('otp_attempts');

            return ['ok' => false, 'error' => 'Incorrect 4-digit OTP. Please try again.'];
        }

        $user->update([
            'phone_verified_at' => $user->phone_verified_at ?? now(),
            'otp_code_hash' => null,
            'otp_expires_at' => null,
            'otp_attempts' => 0,
        ]);

        return ['ok' => true, 'error' => null];
    }

    /**
     * @return array{allowed: bool, remaining_seconds: int, count: int}
     */
    public function resendStatus(User $user): array
    {
        $state = Cache::get($this->resendCacheKey($user));

        if (! is_array($state)) {
            return ['allowed' => true, 'remaining_seconds' => 0, 'count' => 0];
        }

        $availableAt = (int) ($state['available_at'] ?? 0);
        $count = (int) ($state['count'] ?? 0);
        $remaining = max(0, $availableAt - now()->timestamp);

        if ($remaining === 0 && $count >= 3) {
            Cache::forget($this->resendCacheKey($user));

            return ['allowed' => true, 'remaining_seconds' => 0, 'count' => 0];
        }

        return [
            'allowed' => $remaining === 0,
            'remaining_seconds' => $remaining,
            'count' => $count,
        ];
    }

    public function recordResend(User $user): int
    {
        $status = $this->resendStatus($user);
        $nextCount = $status['count'] + 1;

        $cooldownSeconds = match ($nextCount) {
            1 => 60,   // 1 min
            2 => 90,   // 1.5 min
            3 => 120,  // 2 min
            default => 300, // 5 min after 3rd, then resets
        };

        Cache::put($this->resendCacheKey($user), [
            'count' => $nextCount,
            'available_at' => now()->timestamp + $cooldownSeconds,
        ], now()->addMinutes(10));

        return $cooldownSeconds;
    }

    protected function resendCacheKey(User $user): string
    {
        return "otp_resend_state:{$user->id}";
    }
}
