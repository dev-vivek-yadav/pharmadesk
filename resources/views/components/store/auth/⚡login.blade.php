<?php

use App\Models\User;
use App\Services\OtpService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts.store-auth')] #[Title('Medical Store Login')] class extends Component
{
    public string $mode = 'password'; // 'password' | 'otp'
    public string $phone = '';
    public string $password = '';
    public array $otpDigits = ['', '', '', ''];
    public bool $otpSent = false;

    public ?string $brandName = null;
    public ?string $brandLogoUrl = null;
    public bool $isSubdomain = false;

    public function mount(): void
    {
        $this->resolveSubdomainBrand();
    }

    protected function resolveSubdomainBrand(): void
    {
        $host = request()->getHost();
        $appHost = parse_url(config('app.url'), PHP_URL_HOST);

        if (! $appHost || $host === $appHost) {
            return;
        }

        $domainRow = DB::table('store_domains')
            ->where('domain', $host)
            ->where('type', 'subdomain')
            ->whereNull('deleted_at')
            ->first();

        if (! $domainRow) {
            return;
        }

        $this->isSubdomain = true;

        $settings = DB::table('website_settings')
            ->where('store_id', $domainRow->store_id)
            ->first();

        $store = DB::table('stores')
            ->where('id', $domainRow->store_id)
            ->whereNull('deleted_at')
            ->first();

        $this->brandName = $settings?->website_name ?: $store?->name;

        if ($settings?->logo_path) {
            $this->brandLogoUrl = Storage::disk('public')->url($settings->logo_path);
        }
    }

    public function switchMode(string $mode): void
    {
        $this->mode = $mode;
        $this->resetErrorBag();
    }

    public function sendOtp(OtpService $otpService): void
    {
        $cleanPhone = preg_replace('/\D+/', '', $this->phone);
        $this->phone = $cleanPhone;

        $this->validate([
            'phone' => ['required', 'digits_between:10,15'],
        ]);

        $user = User::where('phone', $cleanPhone)->first();

        if (! $user || ! $user->is_active) {
            $this->addError('phone', 'No active account found with this mobile number.');
            return;
        }

        $otpService->send($user);

        $this->otpSent = true;
        $this->otpDigits = ['', '', '', ''];
        session()->flash('login_status', '4-digit OTP sent to your mobile number.');
    }

    public function login(OtpService $otpService)
    {
        $cleanPhone = preg_replace('/\D+/', '', $this->phone);
        $this->phone = $cleanPhone;

        if ($this->mode === 'otp') {
            $this->validate([
                'phone' => ['required', 'digits_between:10,15'],
            ]);

            $code = implode('', $this->otpDigits);
            if (strlen($code) !== 4 || ! ctype_digit($code)) {
                $this->addError('otp', 'Please enter all 4 digits of the OTP.');
                return;
            }

            $user = User::where('phone', $cleanPhone)->first();

            if (! $user || ! $user->is_active) {
                $this->addError('otp', 'No active account found with this mobile number.');
                return;
            }

            $result = $otpService->verify($user, $code);
            if (! $result['ok']) {
                $this->addError('otp', $result['error']);
                return;
            }

            $user->update(['last_login_at' => now()]);

            Auth::login($user, true);
            session()->regenerate();

            return redirect()->intended('/store');
        }

        $this->validate([
            'phone' => ['required', 'digits_between:10,15'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('phone', $cleanPhone)->first();

        if (! $user || ! $user->is_active || ! Auth::attempt(['phone' => $cleanPhone, 'password' => $this->password], true)) {
            $this->addError('phone', 'Invalid mobile number or password.');
            return;
        }

        $user->update(['last_login_at' => now()]);
        session()->regenerate();

        return redirect()->intended('/store');
    }
};
?>

<div class="bg-white ring-1 ring-slate-950/5 rounded-2xl shadow-sm p-6 sm:p-8">
    <div class="text-center mb-6">
        @if ($brandLogoUrl)
            <img src="{{ $brandLogoUrl }}" alt="{{ $brandName }}" class="h-14 w-auto mx-auto mb-3 object-contain rounded-lg">
        @else
            <div class="inline-flex items-center justify-center w-11 h-11 rounded-xl bg-emerald-50 ring-1 ring-emerald-600/20 text-emerald-600 font-bold text-xl mb-3">
                +
            </div>
        @endif

        <h1 class="text-xl font-bold tracking-tight text-slate-950">
            {{ $brandName ?: 'Medical Store Login' }}
        </h1>
        <p class="text-sm text-slate-500 mt-1">
            {{ $isSubdomain ? 'Sign in to manage your pharmacy portal' : 'Access your pharmacy dashboard' }}
        </p>
    </div>

    <div class="grid grid-cols-2 gap-1 p-1 bg-slate-100 ring-1 ring-slate-950/5 rounded-xl mb-5 text-xs font-semibold">
        <button
            type="button"
            wire:click="switchMode('password')"
            class="py-2 rounded-lg transition cursor-pointer {{ $mode === 'password' ? 'bg-white text-slate-950 shadow-xs ring-1 ring-slate-950/5' : 'text-slate-600 hover:text-slate-950' }}"
        >
            Password Login
        </button>
        <button
            type="button"
            wire:click="switchMode('otp')"
            class="py-2 rounded-lg transition cursor-pointer {{ $mode === 'otp' ? 'bg-white text-slate-950 shadow-xs ring-1 ring-slate-950/5' : 'text-slate-600 hover:text-slate-950' }}"
        >
            4-Digit OTP Login
        </button>
    </div>

    @if (session('login_status'))
        <div class="mb-4 rounded-lg bg-emerald-50 ring-1 ring-emerald-600/20 px-3.5 py-2.5 text-xs font-medium text-emerald-800 text-center">
            {{ session('login_status') }}
        </div>
    @endif

    <form wire:submit="login" class="space-y-4">
        <div>
            <label for="phone" class="block text-sm font-medium leading-6 text-slate-950 mb-1.5">
                Mobile Number <span class="text-red-600">*</span>
            </label>
            <div class="flex rounded-lg bg-white shadow-xs ring-1 ring-inset ring-slate-950/10 focus-within:ring-2 focus-within:ring-inset focus-within:ring-emerald-600 overflow-hidden transition @error('phone') ring-red-600 focus-within:ring-red-600 @enderror">
                <span class="inline-flex items-center px-3 bg-slate-50 text-slate-500 text-sm font-medium border-r border-slate-950/10 select-none">+91</span>
                <input
                    id="phone"
                    type="tel"
                    inputmode="numeric"
                    maxlength="10"
                    wire:model.defer="phone"
                    placeholder="9876543210"
                    autofocus
                    class="block w-full border-0 bg-transparent px-3 py-2 text-sm text-slate-950 placeholder:text-slate-400 outline-none"
                >
            </div>
            @error('phone') <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
        </div>

        @if ($mode === 'password')
            <div>
                <label for="password" class="block text-sm font-medium leading-6 text-slate-950 mb-1.5">
                    Password <span class="text-red-600">*</span>
                </label>
                <input
                    id="password"
                    type="password"
                    wire:model.defer="password"
                    placeholder="Enter your password"
                    class="block w-full rounded-lg border-0 bg-white px-3 py-2 text-sm text-slate-950 shadow-xs ring-1 ring-inset ring-slate-950/10 placeholder:text-slate-400 focus:ring-2 focus:ring-inset focus:ring-emerald-600 outline-none transition @error('password') ring-red-600 focus:ring-red-600 @enderror"
                >
                @error('password') <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
            </div>

            <button
                type="submit"
                wire:loading.attr="disabled"
                class="w-full inline-flex items-center justify-center gap-2 rounded-lg bg-emerald-600 px-3.5 py-2.5 text-sm font-semibold text-white shadow-xs hover:bg-emerald-500 active:bg-emerald-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-600 transition cursor-pointer disabled:opacity-60"
            >
                <span wire:loading.remove>Login to Dashboard &rarr;</span>
                <span wire:loading>Signing in...</span>
            </button>
        @else
            <div class="flex justify-end">
                <button
                    type="button"
                    wire:click="sendOtp"
                    wire:loading.attr="disabled"
                    class="text-xs font-semibold text-emerald-600 hover:text-emerald-500 hover:underline cursor-pointer disabled:opacity-60"
                >
                    {{ $otpSent ? 'Resend 4-Digit OTP' : 'Send 4-Digit OTP' }}
                </button>
            </div>

            <div x-data="{
                onInput(e, i) {
                    e.target.value = e.target.value.replace(/\D/g, '').slice(0, 1);
                    $wire.set('otpDigits.' + i, e.target.value);
                    if (e.target.value && i < 3) $refs['lbox' + (i + 1)].focus();
                },
                onKeydown(e, i) {
                    if (e.key === 'Backspace' && !e.target.value && i > 0) $refs['lbox' + (i - 1)].focus();
                },
                onPaste(e) {
                    const text = (e.clipboardData || window.clipboardData).getData('text').replace(/\D/g, '').slice(0, 4);
                    if (text.length === 4) {
                        e.preventDefault();
                        for (let i = 0; i < 4; i++) {
                            $wire.set('otpDigits.' + i, text[i]);
                            if ($refs['lbox' + i]) $refs['lbox' + i].value = text[i];
                        }
                        $refs['lbox3'].focus();
                    }
                }
            }" @paste="onPaste">
                <label class="block text-sm font-medium leading-6 text-slate-950 mb-2 text-center">Enter 4-Digit OTP</label>
                <div class="flex justify-center gap-3">
                    @for ($i = 0; $i < 4; $i++)
                        <input
                            type="text"
                            inputmode="numeric"
                            maxlength="1"
                            x-ref="lbox{{ $i }}"
                            @input="onInput($event, {{ $i }})"
                            @keydown="onKeydown($event, {{ $i }})"
                            class="w-12 h-12 text-center text-xl font-bold rounded-lg border-0 bg-white text-slate-950 shadow-xs ring-1 ring-inset ring-slate-950/10 focus:ring-2 focus:ring-inset focus:ring-emerald-600 outline-none transition"
                        >
                    @endfor
                </div>
                @error('otp') <p class="mt-2 text-center text-xs font-medium text-red-600">{{ $message }}</p> @enderror
            </div>

            <button
                type="submit"
                wire:loading.attr="disabled"
                class="w-full inline-flex items-center justify-center gap-2 rounded-lg bg-emerald-600 px-3.5 py-2.5 text-sm font-semibold text-white shadow-xs hover:bg-emerald-500 active:bg-emerald-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-600 transition cursor-pointer disabled:opacity-60"
            >
                <span wire:loading.remove>Verify OTP &amp; Login &rarr;</span>
                <span wire:loading>Verifying...</span>
            </button>
        @endif
    </form>

    @if (! $isSubdomain)
        <div class="mt-6 pt-5 border-t border-slate-950/5 text-center text-sm text-slate-600">
            New medical store owner?
            <a href="{{ route('store.register') }}" class="font-semibold text-emerald-600 hover:text-emerald-500 hover:underline">
                Register now
            </a>
        </div>
    @endif
</div>
