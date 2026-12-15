<?php

namespace App\Filament\Pages\Auth;

use App\Models\User;
use App\Services\MobileOtpService;
use Filament\Actions\Action;
use Filament\Facades\Filament;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\SimplePage;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Schema;
use Illuminate\Contracts\Support\Htmlable;

/**
 * @property-read Schema $form
 */
class VerifyMobile extends SimplePage
{
    public ?array $data = [];

    protected static ?string $slug = 'mobile-verification';

    public function mount(): void
    {
        /** @var User|null $user */
        $user = Filament::auth()->user();

        if (! $user) {
            $this->redirect(Filament::getLoginUrl());

            return;
        }

        if ($user->hasVerifiedPhone() || empty($user->phone)) {
            $this->redirectIntended(Filament::getUrl());

            return;
        }

        $this->form->fill();
    }

    public function getTitle(): string|Htmlable
    {
        return 'Verify your mobile number';
    }

    public function getHeading(): string|Htmlable
    {
        return 'Verify your mobile number';
    }

    public function getSubheading(): string|Htmlable|null
    {
        /** @var User|null $user */
        $user = Filament::auth()->user();

        return $user?->phone
            ? "Enter the 4-digit verification code sent to {$user->phone}."
            : 'Enter the 4-digit verification code sent to your mobile number.';
    }

    public function content(Schema $schema): Schema
    {
        return $schema
            ->components([
                Form::make([EmbeddedSchema::make('form')])
                    ->id('form')
                    ->livewireSubmitHandler('verify')
                    ->footer([
                        Actions::make($this->getFormActions())
                            ->fullWidth(),
                    ]),
                Actions::make([$this->resendAction()]),
            ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('otp')
                    ->label('Verification Code')
                    ->placeholder('Enter 4-digit OTP')
                    ->required()
                    ->length(4)
                    ->numeric()
                    ->autocomplete('one-time-code')
                    ->autofocus(),
            ])
            ->statePath('data');
    }

    public function verify(MobileOtpService $otpService): void
    {
        /** @var User|null $user */
        $user = Filament::auth()->user();

        if (! $user) {
            $this->redirect(Filament::getLoginUrl());

            return;
        }

        $state = $this->form->getState();
        $result = $otpService->verifyOtp($user, (string) $state['otp']);

        if (! $result['success']) {
            Notification::make()
                ->title($result['message'])
                ->danger()
                ->send();

            return;
        }

        Notification::make()
            ->title($result['message'])
            ->success()
            ->send();

        $this->redirectIntended(Filament::getUrl());
    }

    public function resendAction(): Action
    {
        return Action::make('resend')
            ->label('Resend OTP')
            ->link()
            ->action(function (MobileOtpService $otpService): void {
                /** @var User|null $user */
                $user = Filament::auth()->user();

                if (! $user) {
                    return;
                }

                $result = $otpService->sendOtp($user);

                Notification::make()
                    ->title($result['message'])
                    ->color($result['success'] ? 'success' : 'danger')
                    ->send();
            });
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('verify')
                ->label('Verify Mobile')
                ->submit('verify'),
        ];
    }

    public function hasLogo(): bool
    {
        return true;
    }
}
