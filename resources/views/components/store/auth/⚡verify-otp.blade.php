<?php

use App\Services\OtpService;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts.store-auth')] #[Title('Verify Mobile OTP')] class extends Component
{
    public array $digits = ['', '', '', ''];
    public ?string $errorMessage = null;
    public int $resendRemaining = 0;

    public function mount(OtpService $otpService)
    {
        $user = Auth::user();

        if (! $user) {
            return $this->redirectRoute('store.login', navigate: true);
        }

        if ($user->phone_verified_at) {
            return $this->redirectRoute('store.onboarding', navigate: true);
        }

        $this->resendRemaining = $otpService->resendStatus($user)['remaining_seconds'];
    }

    public function verify(OtpService $otpService)
    {
        $this->errorMessage = null;
        $code = implode('', $this->digits);

        if (strlen($code) !== 4 || ! ctype_digit($code)) {
            $this->errorMessage = 'Please enter all 4 digits of the OTP.';
            return;
        }

        $user = Auth::user();
        if (! $user) {
            return $this->redirectRoute('store.login', navigate: true);
        }

        $result = $otpService->verify($user, $code);

        if (! $result['ok']) {
            $this->errorMessage = $result['error'];
            return;
        }

        return $this->redirectRoute('store.onboarding', navigate: true);
    }

    public function resendOtp(OtpService $otpService): void
    {
        $user = Auth::user();
        if (! $user) {
            return;
        }

        $status = $otpService->resendStatus($user);
        if (! $status['allowed']) {
            $this->resendRemaining = $status['remaining_seconds'];
            $this->dispatch('otp-cooldown-started', seconds: $this->resendRemaining);
            return;
        }

        $otpService->send($user);
        $this->resendRemaining = $otpService->recordResend($user);

        $this->digits = ['', '', '', ''];
        $this->errorMessage = null;

        $this->dispatch('otp-cooldown-started', seconds: $this->resendRemaining);
        session()->flash('otp_resent', 'A fresh 4-digit OTP has been sent to your mobile.');
    }
};
?>

<div class="bg-white ring-1 ring-slate-950/5 rounded-2xl shadow-sm p-6 sm:p-8">
    <div class="text-center mb-6">
        <div class="inline-flex items-center justify-center w-11 h-11 rounded-xl bg-emerald-50 ring-1 ring-emerald-600/20 text-emerald-600 font-bold text-xl mb-3">
            #
        </div>
        <h1 class="text-xl font-bold tracking-tight text-slate-950">Verify Mobile Number</h1>
        <p class="text-sm text-slate-500 mt-1">
            Enter the 4-digit OTP sent to
            <span class="font-semibold text-slate-800">+91 {{ auth()->user()?->phone }}</span>
        </p>
    </div>

    @if (session('otp_resent'))
        <div class="mb-4 rounded-lg bg-emerald-50 ring-1 ring-emerald-600/20 px-3.5 py-2.5 text-xs font-medium text-emerald-800 text-center">
            {{ session('otp_resent') }}
        </div>
    @endif

    <form wire:submit="verify" x-data="{
        onInput(e, i) {
            e.target.value = e.target.value.replace(/\D/g, '').slice(0, 1);
            $wire.set('digits.' + i, e.target.value);
            if (e.target.value && i < 3) {
                $refs['box' + (i + 1)].focus();
            }
        },
        onKeydown(e, i) {
            if (e.key === 'Backspace' && !e.target.value && i > 0) {
                $refs['box' + (i - 1)].focus();
            }
        },
        onPaste(e) {
            const text = (e.clipboardData || window.clipboardData).getData('text').replace(/\D/g, '').slice(0, 4);
            if (text.length === 4) {
                e.preventDefault();
                for (let i = 0; i < 4; i++) {
                    $wire.set('digits.' + i, text[i]);
                    if ($refs['box' + i]) $refs['box' + i].value = text[i];
                }
                $refs['box3'].focus();
            }
        }
    }" @paste="onPaste">
        <div class="flex justify-center gap-3 my-6">
            @for ($i = 0; $i < 4; $i++)
                <input
                    type="text"
                    inputmode="numeric"
                    maxlength="1"
                    x-ref="box{{ $i }}"
                    @if($i === 0) autofocus @endif
                    @input="onInput($event, {{ $i }})"
                    @keydown="onKeydown($event, {{ $i }})"
                    class="w-14 h-14 text-center text-2xl font-bold rounded-lg border-0 bg-white text-slate-950 shadow-xs ring-1 ring-inset ring-slate-950/10 focus:ring-2 focus:ring-inset focus:ring-emerald-600 outline-none transition"
                >
            @endfor
        </div>

        @if ($errorMessage)
            <p class="mb-4 text-center text-xs font-medium text-red-600">{{ $errorMessage }}</p>
        @endif

        <button
            type="submit"
            wire:loading.attr="disabled"
            class="w-full inline-flex items-center justify-center gap-2 rounded-lg bg-emerald-600 px-3.5 py-2.5 text-sm font-semibold text-white shadow-xs hover:bg-emerald-500 active:bg-emerald-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-600 transition cursor-pointer disabled:opacity-60"
        >
            <span wire:loading.remove>Continue &rarr;</span>
            <span wire:loading>Verifying...</span>
        </button>
    </form>

    <div
        class="mt-5 text-center"
        x-data="{
            remaining: {{ $resendRemaining }},
            timer: null,
            start(sec) {
                this.remaining = sec;
                if (this.timer) clearInterval(this.timer);
                if (this.remaining <= 0) return;
                this.timer = setInterval(() => {
                    if (this.remaining > 0) {
                        this.remaining--;
                    } else {
                        clearInterval(this.timer);
                        this.timer = null;
                    }
                }, 1000);
            },
            formatTime(sec) {
                const m = String(Math.floor(sec / 60)).padStart(2, '0');
                const s = String(sec % 60).padStart(2, '0');
                return `${m}:${s}`;
            }
        }"
        x-init="start(remaining)"
        @otp-cooldown-started.window="start($event.detail.seconds)"
    >
        <template x-if="remaining > 0">
            <p class="text-xs font-medium text-slate-500">
                Resend OTP available in <span class="font-semibold text-slate-800 tabular-nums" x-text="formatTime(remaining)"></span>
            </p>
        </template>
        <template x-if="remaining <= 0">
            <button type="button" wire:click="resendOtp" wire:loading.attr="disabled" class="text-xs font-semibold text-emerald-600 hover:text-emerald-500 hover:underline cursor-pointer disabled:opacity-60">
                Didn't receive code? Resend OTP
            </button>
        </template>
    </div>
</div>
