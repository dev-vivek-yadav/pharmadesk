<?php

namespace App\Services\Sms;

use App\Contracts\SmsProviderInterface;
use Illuminate\Support\Facades\Log;

class LogSmsProvider implements SmsProviderInterface
{
    public function send(string $phone, string $message): bool
    {
        if (app()->isProduction()) {
            Log::info('SMS dispatched', ['phone' => $phone]);

            return true;
        }

        Log::info('SMS dispatched (dev/test)', [
            'phone' => $phone,
            'message' => $message,
        ]);

        return true;
    }
}
