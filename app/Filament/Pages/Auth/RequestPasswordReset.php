<?php

namespace App\Filament\Pages\Auth;

use Filament\Auth\Pages\PasswordReset\RequestPasswordReset as BaseRequestPasswordReset;
use Illuminate\Contracts\Support\Htmlable;

class RequestPasswordReset extends BaseRequestPasswordReset
{
    public function getHeading(): string|Htmlable
    {
        return 'Forgot your password?';
    }

    public function getSubheading(): string|Htmlable|null
    {
        return 'Enter your email address and we will send you a password reset link.';
    }
}
