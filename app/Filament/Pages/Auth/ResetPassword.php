<?php

namespace App\Filament\Pages\Auth;

use Filament\Auth\Pages\PasswordReset\ResetPassword as BaseResetPassword;
use Illuminate\Contracts\Support\Htmlable;

class ResetPassword extends BaseResetPassword
{
    public function getHeading(): string|Htmlable
    {
        return 'Reset your password';
    }

    public function getSubheading(): string|Htmlable|null
    {
        return 'Choose a strong new password for your pharmacy account.';
    }
}
