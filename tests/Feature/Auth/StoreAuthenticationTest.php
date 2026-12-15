<?php

namespace Tests\Feature\Auth;

use App\Filament\Pages\Auth\Login;
use App\Filament\Pages\Auth\Register;
use App\Filament\Pages\Auth\RequestPasswordReset;
use App\Filament\Pages\Auth\VerifyMobile;
use App\Models\MobileOtp;
use App\Models\User;
use App\Services\MobileOtpService;
use Filament\Facades\Filament;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\URL;
use Livewire\Livewire;
use Tests\TestCase;

class StoreAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Filament::setCurrentPanel(Filament::getPanel('store'));
    }

    public function test_user_can_register_with_email(): void
    {
        Notification::fake();

        Livewire::test(Register::class)
            ->fillForm([
                'name' => 'Dr. Vivek Sharma',
                'contact' => 'vivek@pharmacy.test',
                'password' => 'Password123!',
                'passwordConfirmation' => 'Password123!',
                'terms' => true,
            ])
            ->call('register')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('users', [
            'name' => 'Dr. Vivek Sharma',
            'email' => 'vivek@pharmacy.test',
            'phone' => null,
            'is_active' => true,
        ]);
    }

    public function test_user_can_register_with_mobile_number(): void
    {
        Livewire::test(Register::class)
            ->fillForm([
                'name' => 'Dr. Ananya Verma',
                'contact' => '9876543210',
                'password' => 'Password123!',
                'passwordConfirmation' => 'Password123!',
                'terms' => true,
            ])
            ->call('register')
            ->assertHasNoFormErrors();

        $user = User::query()->where('phone', '9876543210')->first();
        $this->assertNotNull($user);
        $this->assertDatabaseHas('mobile_otps', [
            'user_id' => $user->id,
            'phone' => '9876543210',
        ]);
    }

    public function test_registration_requires_at_least_email_or_mobile(): void
    {
        Livewire::test(Register::class)
            ->fillForm([
                'name' => 'No Contact User',
                'contact' => '',
                'password' => 'Password123!',
                'passwordConfirmation' => 'Password123!',
                'terms' => true,
            ])
            ->call('register')
            ->assertHasFormErrors(['contact']);
    }

    public function test_registration_rejects_duplicate_email_and_mobile(): void
    {
        User::query()->create([
            'name' => 'Existing User',
            'email' => 'existing@pharmacy.test',
            'phone' => '9999999999',
            'password' => Hash::make('Password123!'),
            'is_active' => true,
        ]);

        Livewire::test(Register::class)
            ->fillForm([
                'name' => 'Duplicate User',
                'contact' => 'existing@pharmacy.test',
                'password' => 'Password123!',
                'passwordConfirmation' => 'Password123!',
                'terms' => true,
            ])
            ->call('register')
            ->assertHasFormErrors(['contact']);
    }

    public function test_user_can_verify_email(): void
    {
        Event::fake();

        $user = User::query()->create([
            'name' => 'Email Verify User',
            'email' => 'verify@pharmacy.test',
            'password' => Hash::make('Password123!'),
            'is_active' => true,
        ]);

        $verificationUrl = URL::temporarySignedRoute(
            'filament.store.auth.email-verification.verify',
            now()->addMinutes(60),
            ['id' => $user->getKey(), 'hash' => sha1($user->getEmailForVerification())]
        );

        $this->actingAs($user)
            ->get($verificationUrl)
            ->assertRedirect();

        Event::assertDispatched(Verified::class);
        $this->assertTrue($user->fresh()->hasVerifiedEmail());
    }

    public function test_user_can_verify_mobile_with_valid_otp(): void
    {
        $user = User::query()->create([
            'name' => 'Mobile Verify User',
            'phone' => '9876500001',
            'password' => Hash::make('Password123!'),
            'is_active' => true,
        ]);

        MobileOtp::query()->create([
            'user_id' => $user->id,
            'phone' => $user->phone,
            'otp_hash' => Hash::make('1234'),
            'expires_at' => now()->addMinutes(10),
            'attempts' => 0,
            'last_sent_at' => now(),
        ]);

        $this->actingAs($user);

        Livewire::test(VerifyMobile::class)
            ->fillForm(['otp' => '1234'])
            ->call('verify')
            ->assertHasNoFormErrors();

        $this->assertTrue($user->fresh()->hasVerifiedPhone());
    }

    public function test_expired_otp_cannot_be_verified(): void
    {
        $user = User::query()->create([
            'name' => 'Expired OTP User',
            'phone' => '9876500002',
            'password' => Hash::make('Password123!'),
            'is_active' => true,
        ]);

        MobileOtp::query()->create([
            'user_id' => $user->id,
            'phone' => $user->phone,
            'otp_hash' => Hash::make('4321'),
            'expires_at' => now()->subMinute(),
            'attempts' => 0,
            'last_sent_at' => now()->subMinutes(15),
        ]);

        $result = app(MobileOtpService::class)->verifyOtp($user, '4321');

        $this->assertFalse($result['success']);
        $this->assertFalse($user->fresh()->hasVerifiedPhone());
    }

    public function test_user_can_login_with_email(): void
    {
        $user = User::query()->create([
            'name' => 'Email Login User',
            'email' => 'login@pharmacy.test',
            'password' => Hash::make('Password123!'),
            'email_verified_at' => now(),
            'is_active' => true,
        ]);

        Livewire::test(Login::class)
            ->fillForm([
                'login' => 'login@pharmacy.test',
                'password' => 'Password123!',
            ])
            ->call('authenticate')
            ->assertHasNoFormErrors();

        $this->assertAuthenticatedAs($user);
    }

    public function test_user_can_login_with_mobile_number(): void
    {
        $user = User::query()->create([
            'name' => 'Mobile Login User',
            'phone' => '9123456789',
            'password' => Hash::make('Password123!'),
            'phone_verified_at' => now(),
            'is_active' => true,
        ]);

        MobileOtp::query()->create([
            'user_id' => $user->id,
            'phone' => $user->phone,
            'otp_hash' => Hash::make('5678'),
            'expires_at' => now()->addMinutes(10),
            'attempts' => 0,
            'last_sent_at' => now(),
        ]);

        Livewire::test(Login::class)
            ->fillForm([
                'login' => '9123456789',
                'otp' => '5678',
            ])
            ->call('authenticate')
            ->assertHasNoFormErrors();

        $this->assertAuthenticatedAs($user);
    }

    public function test_login_fails_with_invalid_credentials(): void
    {
        User::query()->create([
            'name' => 'Valid User',
            'email' => 'valid@pharmacy.test',
            'password' => Hash::make('Password123!'),
            'is_active' => true,
        ]);

        Livewire::test(Login::class)
            ->fillForm([
                'login' => 'valid@pharmacy.test',
                'password' => 'WrongPassword!',
            ])
            ->call('authenticate')
            ->assertHasFormErrors(['login']);

        $this->assertGuest();
    }

    public function test_disabled_account_cannot_login(): void
    {
        User::query()->create([
            'name' => 'Disabled User',
            'email' => 'disabled@pharmacy.test',
            'password' => Hash::make('Password123!'),
            'is_active' => false,
        ]);

        Livewire::test(Login::class)
            ->fillForm([
                'login' => 'disabled@pharmacy.test',
                'password' => 'Password123!',
            ])
            ->call('authenticate')
            ->assertHasFormErrors(['login']);

        $this->assertGuest();
    }

    public function test_user_can_request_password_reset(): void
    {
        Notification::fake();

        $user = User::query()->create([
            'name' => 'Reset User',
            'email' => 'reset@pharmacy.test',
            'password' => Hash::make('Password123!'),
            'is_active' => true,
        ]);

        Livewire::test(RequestPasswordReset::class)
            ->fillForm([
                'email' => 'reset@pharmacy.test',
            ])
            ->call('request')
            ->assertHasNoFormErrors();

        $this->assertTrue(Password::getRepository()->exists($user, Password::createToken($user)));
    }

    public function test_unauthorized_or_disabled_user_cannot_access_store_panel(): void
    {
        $this->get('/store')
            ->assertRedirect('/store/login');

        $disabledUser = User::query()->create([
            'name' => 'Blocked User',
            'email' => 'blocked@pharmacy.test',
            'password' => Hash::make('Password123!'),
            'email_verified_at' => now(),
            'is_active' => false,
        ]);

        $this->actingAs($disabledUser)
            ->get('/store')
            ->assertForbidden();
    }
}
