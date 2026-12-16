<?php

use App\Models\User;
use App\Services\OtpService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts.store-auth')] #[Title('Register Your Medical Store')] class extends Component
{
    public string $name = '';
    public string $phone = '';
    public string $password = '';
    public string $password_confirmation = '';

    public function register(OtpService $otpService)
    {
        $cleanPhone = preg_replace('/\D+/', '', $this->phone);
        $this->phone = $cleanPhone;

        $this->validate([
            'name' => ['required', 'string', 'min:2', 'max:150'],
            'phone' => ['required', 'digits_between:10,15', 'unique:users,phone'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'phone.unique' => 'This mobile number is already registered. Please login.',
        ]);

        $user = User::create([
            'name' => trim($this->name),
            'phone' => $cleanPhone,
            'password' => Hash::make($this->password),
            'is_active' => true,
        ]);

        $otpService->send($user);

        Auth::login($user);
        session()->regenerate();

        return $this->redirectRoute('store.otp.verify', navigate: true);
    }
};
?>

<div class="bg-white ring-1 ring-slate-950/5 rounded-2xl shadow-sm p-6 sm:p-8">
    <div class="text-center mb-6">
        <div class="inline-flex items-center justify-center w-11 h-11 rounded-xl bg-emerald-50 ring-1 ring-emerald-600/20 text-emerald-600 font-bold text-xl mb-3">
            +
        </div>
        <h1 class="text-xl font-bold tracking-tight text-slate-950">Create Owner Account</h1>
        <p class="text-sm text-slate-500 mt-1">Take your medical store online in 2 minutes</p>
    </div>

    <form wire:submit="register" class="space-y-4">
        <div>
            <label for="name" class="block text-sm font-medium leading-6 text-slate-950 mb-1.5">
                Owner Full Name <span class="text-red-600">*</span>
            </label>
            <input
                id="name"
                type="text"
                wire:model.defer="name"
                placeholder="e.g. Rajesh Yadav"
                autofocus
                class="block w-full rounded-lg border-0 bg-white px-3 py-2 text-sm text-slate-950 shadow-xs ring-1 ring-inset ring-slate-950/10 placeholder:text-slate-400 focus:ring-2 focus:ring-inset focus:ring-emerald-600 outline-none transition @error('name') ring-red-600 focus:ring-red-600 @enderror"
            >
            @error('name') <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
        </div>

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
                    class="block w-full border-0 bg-transparent px-3 py-2 text-sm text-slate-950 placeholder:text-slate-400 outline-none"
                >
            </div>
            @error('phone') <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password" class="block text-sm font-medium leading-6 text-slate-950 mb-1.5">
                Create Password <span class="text-red-600">*</span>
            </label>
            <input
                id="password"
                type="password"
                wire:model.defer="password"
                placeholder="Minimum 8 characters"
                class="block w-full rounded-lg border-0 bg-white px-3 py-2 text-sm text-slate-950 shadow-xs ring-1 ring-inset ring-slate-950/10 placeholder:text-slate-400 focus:ring-2 focus:ring-inset focus:ring-emerald-600 outline-none transition @error('password') ring-red-600 focus:ring-red-600 @enderror"
            >
            @error('password') <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password_confirmation" class="block text-sm font-medium leading-6 text-slate-950 mb-1.5">
                Confirm Password <span class="text-red-600">*</span>
            </label>
            <input
                id="password_confirmation"
                type="password"
                wire:model.defer="password_confirmation"
                placeholder="Re-enter password"
                class="block w-full rounded-lg border-0 bg-white px-3 py-2 text-sm text-slate-950 shadow-xs ring-1 ring-inset ring-slate-950/10 placeholder:text-slate-400 focus:ring-2 focus:ring-inset focus:ring-emerald-600 outline-none transition"
            >
        </div>

        <button
            type="submit"
            wire:loading.attr="disabled"
            class="w-full inline-flex items-center justify-center gap-2 rounded-lg bg-emerald-600 px-3.5 py-2.5 text-sm font-semibold text-white shadow-xs hover:bg-emerald-500 active:bg-emerald-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-600 transition cursor-pointer disabled:opacity-60"
        >
            <span wire:loading.remove>Continue &amp; Verify OTP &rarr;</span>
            <span wire:loading>Sending 4-Digit OTP...</span>
        </button>
    </form>

    <div class="mt-6 pt-5 border-t border-slate-950/5 text-center text-sm text-slate-600">
        Already have an account?
        <a href="{{ route('store.login') }}" class="font-semibold text-emerald-600 hover:text-emerald-500 hover:underline">
            Login here
        </a>
    </div>
</div>
