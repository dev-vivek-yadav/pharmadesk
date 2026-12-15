<?php

namespace App\Filament\Pages\Auth;

use App\Models\User;
use App\Services\MobileOtpService;
use Filament\Actions\Action;
use Filament\Auth\Http\Responses\Contracts\LoginResponse;
use Filament\Auth\Pages\Login as BaseLogin;
use Filament\Facades\Filament;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Schema;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class Login extends BaseLogin
{
    public bool $otpSent = false;

    public function getHeading(): string|Htmlable
    {
        return 'Sign in to your Store';
    }

    public function getSubheading(): string|Htmlable|null
    {
        return 'Enter your mobile number to receive a 4-digit OTP, or sign in with Google.';
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('login')
                    ->label('Mobile Number or Email')
                    ->placeholder('Enter 10-digit mobile number or email')
                    ->required()
                    ->autocomplete('username')
                    ->autofocus()
                    ->suffixAction(
                        Action::make('sendOtp')
                            ->label('Send OTP')
                            ->action(function (): void {
                                $login = trim((string) ($this->data['login'] ?? ''));

                                if ($login === '' || filter_var($login, FILTER_VALIDATE_EMAIL)) {
                                    Notification::make()
                                        ->title('Please enter a valid mobile number to receive an OTP.')
                                        ->danger()
                                        ->send();

                                    return;
                                }

                                $user = User::query()->where('phone', $login)->first();

                                if (! $user) {
                                    Notification::make()
                                        ->title('No account found with this mobile number.')
                                        ->danger()
                                        ->send();

                                    return;
                                }

                                if (! $user->is_active) {
                                    Notification::make()
                                        ->title('Your account has been disabled. Please contact support.')
                                        ->danger()
                                        ->send();

                                    return;
                                }

                                $result = app(MobileOtpService::class)->sendOtp($user);

                                if ($result['success']) {
                                    $this->otpSent = true;
                                }

                                Notification::make()
                                    ->title($result['message'])
                                    ->color($result['success'] ? 'success' : 'danger')
                                    ->send();
                            })
                    )
                    ->extraInputAttributes(['tabindex' => 1]),

                TextInput::make('otp')
                    ->label('4-Digit OTP')
                    ->placeholder('Enter 4-digit OTP')
                    ->numeric()
                    ->length(4)
                    ->nullable()
                    ->autocomplete('one-time-code')
                    ->visible(fn (): bool => $this->otpSent || ! filter_var(trim((string) ($this->data['login'] ?? '')), FILTER_VALIDATE_EMAIL)),

                TextInput::make('password')
                    ->label('Password (if using email)')
                    ->password()
                    ->revealable(filament()->arePasswordsRevealable())
                    ->nullable()
                    ->visible(fn (): bool => (bool) filter_var(trim((string) ($this->data['login'] ?? '')), FILTER_VALIDATE_EMAIL)),

                $this->getRememberFormComponent(),
            ]);
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function getCredentialsFromFormData(array $data): array
    {
        $login = trim((string) $data['login']);
        $field = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'phone';

        return [
            $field => $login,
            'password' => $data['password'] ?? '',
        ];
    }

    protected function throwFailureValidationException(): never
    {
        throw ValidationException::withMessages([
            'data.login' => __('filament-panels::auth/pages/login.messages.failed'),
        ]);
    }

    public function authenticate(): ?LoginResponse
    {
        $data = $this->form->getState();
        $login = trim((string) ($data['login'] ?? ''));
        $otp = trim((string) ($data['otp'] ?? ''));

        // Mobile + 4-digit OTP login flow
        if ($otp !== '' && ! filter_var($login, FILTER_VALIDATE_EMAIL)) {
            $user = User::query()->where('phone', $login)->first();

            if (! $user) {
                $this->throwFailureValidationException();
            }

            if (! $user->is_active) {
                throw ValidationException::withMessages([
                    'data.login' => 'Your account has been disabled. Please contact support.',
                ]);
            }

            $result = app(MobileOtpService::class)->verifyOtp($user, $otp);

            if (! $result['success']) {
                throw ValidationException::withMessages([
                    'data.otp' => $result['message'],
                ]);
            }

            Auth::guard('web')->login($user, (bool) ($data['remember'] ?? false));
            session()->regenerate();
            $user->forceFill(['last_login_at' => now()])->save();

            return app(LoginResponse::class);
        }

        // Fallback to standard email/password or phone/password login
        $response = parent::authenticate();

        if ($response === null) {
            return null;
        }

        /** @var User|null $user */
        $user = Filament::auth()->user();

        if ($user && ! $user->is_active) {
            Filament::auth()->logout();
            session()->invalidate();
            session()->regenerateToken();

            throw ValidationException::withMessages([
                'data.login' => 'Your account has been disabled. Please contact support.',
            ]);
        }

        if ($user) {
            $user->forceFill(['last_login_at' => now()])->save();
        }

        return $response;
    }

    public function googleLoginAction(): Action
    {
        return Action::make('googleLogin')
            ->label('Continue with Google')
            ->color('gray')
            ->outlined()
            ->url('/store/auth/google');
    }

    public function content(Schema $schema): Schema
    {
        return parent::content($schema)
            ->components([
                ...parent::content($schema)->getComponents(),
                Actions::make([
                    $this->googleLoginAction(),
                ])->fullWidth(),
            ]);
    }
}
