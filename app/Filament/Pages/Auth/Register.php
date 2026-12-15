<?php

namespace App\Filament\Pages\Auth;

use App\Models\User;
use App\Services\MobileOtpService;
use Closure;
use Filament\Actions\Action;
use Filament\Auth\Pages\Register as BaseRegister;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class Register extends BaseRegister
{
    public function getHeading(): string|Htmlable
    {
        return 'Start your pharmacy on PharmaDesk';
    }

    public function getSubheading(): string|Htmlable|null
    {
        return 'Create your free account with your email or mobile number — takes less than a minute.';
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Full Name')
                    ->required()
                    ->maxLength(255)
                    ->autofocus(),

                TextInput::make('contact')
                    ->label('Email or Mobile Number')
                    ->placeholder('Enter email address or 10-digit mobile number')
                    ->required()
                    ->maxLength(255)
                    ->rule(function (): Closure {
                        return function (string $attribute, mixed $value, Closure $fail): void {
                            $contact = trim((string) $value);

                            if (filter_var($contact, FILTER_VALIDATE_EMAIL)) {
                                if (User::query()->where('email', $contact)->exists()) {
                                    $fail('This email address is already registered.');
                                }

                                return;
                            }

                            if (! preg_match('/^[0-9+\-\s]{7,20}$/', $contact)) {
                                $fail('Please enter a valid email address or mobile number.');

                                return;
                            }

                            if (User::query()->where('phone', $contact)->exists()) {
                                $fail('This mobile number is already registered.');
                            }
                        };
                    }),

                TextInput::make('password')
                    ->label('Password')
                    ->password()
                    ->revealable(filament()->arePasswordsRevealable())
                    ->required()
                    ->rule(Password::default())
                    ->same('passwordConfirmation')
                    ->validationAttribute('password'),

                TextInput::make('passwordConfirmation')
                    ->label('Confirm Password')
                    ->password()
                    ->revealable(filament()->arePasswordsRevealable())
                    ->required()
                    ->dehydrated(false),

                Checkbox::make('terms')
                    ->label('I accept the Terms & Conditions')
                    ->accepted()
                    ->validationMessages([
                        'accepted' => 'You must accept the Terms & Conditions to register.',
                    ])
                    ->dehydrated(false),
            ]);
    }

    protected function handleRegistration(array $data): Model
    {
        $contact = trim((string) $data['contact']);
        $isEmail = (bool) filter_var($contact, FILTER_VALIDATE_EMAIL);

        /** @var User $user */
        $user = $this->getUserModel()::create([
            'name' => $data['name'],
            'email' => $isEmail ? $contact : null,
            'phone' => $isEmail ? null : $contact,
            'password' => Hash::make($data['password']),
            'is_active' => true,
        ]);

        if (! empty($user->phone)) {
            app(MobileOtpService::class)->sendOtp($user);
        }

        return $user;
    }

    public function getRegisterFormAction(): Action
    {
        return parent::getRegisterFormAction()
            ->label('Get Started');
    }

    protected function getRedirectUrl(): ?string
    {
        /** @var User|null $user */
        $user = filament()->auth()->user();

        if ($user && ! empty($user->phone) && ! $user->hasVerifiedPhone()) {
            return url('/store/mobile-verification');
        }

        return parent::getRedirectUrl();
    }
}
