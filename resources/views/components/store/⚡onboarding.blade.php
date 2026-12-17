<?php

use App\Services\OnboardingService;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts.store-auth')] #[Title('Medical Store Setup')] class extends Component
{
    // 1 Welcome | 2 Business Type | 3 Business Profile | 4 Store Details | 5 Complete
    public int $step = 1;
    public string $business_type = 'single'; // 'single' | 'multiple'

    // Step 3: Business Profile
    public string $organization_name = '';
    public string $owner_name = '';
    public string $business_phone = '';
    public string $business_email = '';
    public string $business_address = '';

    // Step 4: Store Details
    // (property names pharmacy_* same rakhe hain taaki OnboardingService na toote)
    public string $pharmacy_name = '';
    public string $pharmacy_phone = '';
    public string $pharmacy_email = '';
    public string $address_line_1 = '';
    public string $state = '';
    public string $district = '';
    public string $city = '';
    public string $postal_code = '';

    public ?string $errorMessage = null;

    // Validation errors mein "pharmacy" ki jagah "store" dikhe
    protected $validationAttributes = [
        'pharmacy_name' => 'store name',
        'pharmacy_phone' => 'store contact',
        'pharmacy_email' => 'store email',
        'address_line_1' => 'address',
        'postal_code' => 'PIN code',
        'organization_name' => 'organization name',
        'business_phone' => 'business contact',
        'business_email' => 'business email',
    ];

    public function mount(OnboardingService $onboardingService)
    {
        $user = Auth::user();

        if (! $user) {
            return $this->redirectRoute('store.login', navigate: true);
        }

        if (! $user->phone_verified_at) {
            return $this->redirectRoute('store.otp.verify', navigate: true);
        }

        if ($onboardingService->hasCompletedOnboarding($user)) {
            return redirect('/store');
        }

        $progress = $onboardingService->getOrCreateProgress($user);
        $data = $progress->data ?? [];

        // Max 4: complete screen (5) sirf store ban jaane ke baad dikhni chahiye.
        // Purana saved step 5/6 (review/complete) yahan 4 ban jayega.
        $this->step = max(1, min(4, (int) $progress->current_step));
        $this->business_type = in_array($progress->business_type, ['single', 'multiple'], true)
            ? $progress->business_type
            : 'single';

        $this->organization_name = (string) ($data['organization_name'] ?? '');
        $this->owner_name = (string) ($data['owner_name'] ?? $user->name ?? '');
        $this->business_phone = (string) ($data['business_phone'] ?? $user->phone ?? '');
        $this->business_email = (string) ($data['business_email'] ?? $user->email ?? '');
        $this->business_address = (string) ($data['business_address'] ?? '');

        $this->pharmacy_name = (string) ($data['pharmacy_name'] ?? '');
        $this->pharmacy_phone = (string) ($data['pharmacy_phone'] ?? $user->phone ?? '');
        $this->pharmacy_email = (string) ($data['pharmacy_email'] ?? '');
        $this->address_line_1 = (string) ($data['address_line_1'] ?? '');
        $this->state = (string) ($data['state'] ?? '');
        $this->district = (string) ($data['district'] ?? '');
        $this->city = (string) ($data['city'] ?? '');
        $this->postal_code = (string) ($data['postal_code'] ?? '');
    }

    protected function payload(): array
    {
        return [
            // Single store mein organization name nahi lena:
            // purani multiple wali value leak na ho, isliye blank bhejte hain.
            // (Service blank hone par store name ko hi organization name bana deti hai.)
            'organization_name' => $this->business_type === 'single' ? '' : $this->organization_name,
            'owner_name' => $this->owner_name,
            'business_phone' => $this->business_phone,
            'business_email' => $this->business_email,
            'business_address' => $this->business_address,
            'pharmacy_name' => $this->pharmacy_name,
            'pharmacy_phone' => $this->pharmacy_phone,
            'pharmacy_email' => $this->pharmacy_email,
            'address_line_1' => $this->address_line_1,
            'state' => $this->state,
            'district' => $this->district,
            'city' => $this->city,
            'postal_code' => $this->postal_code,
        ];
    }

    public function goToStep(int $targetStep, OnboardingService $onboardingService): void
    {
        $this->errorMessage = null;
        $this->resetErrorBag();

        // Sirf peeche jaana allowed hai, aur complete screen (5) se wapas nahi.
        if ($this->step >= 5 || $targetStep < 1 || $targetStep > $this->step) {
            return;
        }

        $this->step = $targetStep;
        if ($user = Auth::user()) {
            $onboardingService->saveProgress($user, $this->step, $this->business_type, $this->payload());
        }
    }

    // Steps 1 -> 2 -> 3 -> 4 ke liye. Step 4 ka submit createStore() karta hai.
    public function nextStep(OnboardingService $onboardingService): void
    {
        $this->errorMessage = null;
        $user = Auth::user();
        if (! $user) {
            $this->redirectRoute('store.login', navigate: true);
            return;
        }

        if ($this->step === 2) {
            $this->validate([
                'business_type' => ['required', 'in:single,multiple'],
            ]);
        } elseif ($this->step === 3) {

            $this->business_phone = preg_replace('/\D+/', '', $this->business_phone);

            $rules = [
                'owner_name' => ['required', 'string', 'min:2', 'max:150'],
                'business_phone' => ['required', 'digits_between:10,15'],
                'business_email' => ['nullable', 'email', 'max:150'],
                'business_address' => ['nullable', 'string', 'max:255'],
            ];

            // Organization name sirf multiple mein poocha jata hai
            if ($this->business_type === 'multiple') {
                $rules['organization_name'] = ['required', 'string', 'min:2', 'max:150'];
            }

            $this->validate($rules);
        }

        $this->step = min(4, $this->step + 1);
        $onboardingService->saveProgress($user, $this->step, $this->business_type, $this->payload());
    }

    public function createStore(OnboardingService $onboardingService): void
    {
        $this->errorMessage = null;
        $user = Auth::user();
        if (! $user) {
            $this->redirectRoute('store.login', navigate: true);
            return;
        }

        $this->pharmacy_phone = preg_replace('/\D+/', '', $this->pharmacy_phone);
        $this->postal_code = preg_replace('/\D+/', '', $this->postal_code);

        $this->validate([
            'pharmacy_name' => ['required', 'string', 'min:2', 'max:150'],
            'pharmacy_phone' => ['required', 'digits_between:10,15'],
            'pharmacy_email' => ['nullable', 'email', 'max:150'],
            'address_line_1' => ['required', 'string', 'min:3', 'max:255'],
            'state' => ['required', 'string', 'min:2', 'max:100'],
            'district' => ['required', 'string', 'min:2', 'max:100'],
            'city' => ['required', 'string', 'min:2', 'max:100'],
            'postal_code' => ['required', 'digits:6'],
        ]);

        $startedAt = microtime(true);

        try {
            $onboardingService->complete($user, $this->business_type, $this->payload());
        } catch (\Throwable $e) {
            report($e);
            $this->errorMessage = 'Could not create your store. Please try again.';
            return;
        }

        // Loading kam se kam 1 second dikhe, phir success screen
        $elapsed = microtime(true) - $startedAt;
        if ($elapsed < 1) {
            usleep((int) ((1 - $elapsed) * 1_000_000));
        }

        $this->step = 5;
    }
};
?>

<div class="bg-white ring-1 ring-slate-950/5 rounded-2xl shadow-sm p-6 sm:p-8">
    @php
        $steps = [
            1 => 'Welcome',
            2 => 'Business Type',
            3 => 'Business Profile',
            4 => 'Store Details',
            5 => 'Complete',
        ];
        $totalSteps = count($steps);
        $percent = (int) round(($step / $totalSteps) * 100);
    @endphp

    {{-- Progress Header --}}
    <div class="mb-6">
        <div class="flex items-center justify-between text-xs font-medium text-slate-500 mb-2">
            <span>Step {{ $step }} of {{ $totalSteps }} &bull; {{ $steps[$step] }}</span>
            <span>{{ $percent }}%</span>
        </div>
        <div class="w-full h-1.5 bg-slate-100 rounded-full overflow-hidden">
            <div class="h-full bg-emerald-600 rounded-full transition-all duration-300"
                style="width: {{ $percent }}%"></div>
        </div>
    </div>

    {{-- Step 1: Welcome --}}
    @if ($step === 1)
    <div class="text-center py-2">
        <div
            class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-emerald-50 ring-1 ring-emerald-600/20 text-emerald-600 font-bold text-2xl mb-4">
            +
        </div>
        <h1 class="text-xl font-bold tracking-tight text-slate-950">
            Welcome, {{ auth()->user()?->name }}!
        </h1>
        <p class="text-sm text-slate-600 mt-2 leading-relaxed">
            Let's set up your medical store so you can start managing inventory, billing, and orders.
        </p>

        <div class="mt-5 rounded-xl bg-slate-50 ring-1 ring-slate-950/5 p-4 text-left space-y-2 text-xs text-slate-600">
            <div class="flex items-center justify-between">
                <span class="font-medium text-slate-900">Account</span>
                <span>+91 {{ auth()->user()?->phone }}</span>
            </div>
            <div class="flex items-center justify-between">
                <span class="font-medium text-slate-900">Estimated Time</span>
                <span class="text-emerald-700 font-semibold">~2 minutes</span>
            </div>
        </div>

        <button type="button" wire:click="nextStep"
            class="mt-6 w-full inline-flex items-center justify-center gap-2 rounded-lg bg-emerald-600 px-3.5 py-2.5 text-sm font-semibold text-white shadow-xs hover:bg-emerald-500 active:bg-emerald-700 transition cursor-pointer">
            Get Started &rarr;
        </button>
    </div>

    {{-- Step 2: Business Type Selection --}}
    @elseif ($step === 2)
    <div>
        <h2 class="text-lg font-bold text-slate-950">Select Business Type</h2>
        <p class="text-sm text-slate-500 mt-1 mb-5">How do you manage your medical store business?</p>

        <div class="space-y-3">
            <button type="button" wire:click="$set('business_type', 'single')"
                class="w-full p-4 rounded-xl text-left transition cursor-pointer {{ $business_type === 'single' ? 'bg-emerald-50/60 ring-2 ring-emerald-600' : 'bg-white ring-1 ring-slate-950/10 hover:ring-slate-950/20' }}">
                <div class="flex items-center justify-between">
                    <span class="text-sm font-semibold text-slate-950">Single Store</span>
                    <span
                        class="h-4 w-4 rounded-full border flex items-center justify-center {{ $business_type === 'single' ? 'border-emerald-600 bg-emerald-600' : 'border-slate-300' }}">
                        @if ($business_type === 'single')
                        <span class="h-1.5 w-1.5 rounded-full bg-white"></span>
                        @endif
                    </span>
                </div>
                <p class="text-xs text-slate-500 mt-1">
                    Ideal for an independent medical store. Your organization will be created automatically.
                </p>
            </button>

            <button type="button" wire:click="$set('business_type', 'multiple')"
                class="w-full p-4 rounded-xl text-left transition cursor-pointer {{ $business_type === 'multiple' ? 'bg-emerald-50/60 ring-2 ring-emerald-600' : 'bg-white ring-1 ring-slate-950/10 hover:ring-slate-950/20' }}">
                <div class="flex items-center justify-between">
                    <span class="text-sm font-semibold text-slate-950">Multiple Stores</span>
                    <span
                        class="h-4 w-4 rounded-full border flex items-center justify-center {{ $business_type === 'multiple' ? 'border-emerald-600 bg-emerald-600' : 'border-slate-300' }}">
                        @if ($business_type === 'multiple')
                        <span class="h-1.5 w-1.5 rounded-full bg-white"></span>
                        @endif
                    </span>
                </div>
                <p class="text-xs text-slate-500 mt-1">
                    Best for chains or groups managing multiple branches under one organization.
                </p>
            </button>
        </div>

        <div class="mt-6 flex items-center justify-between gap-3">
            <button type="button" wire:click="goToStep(1)"
                class="rounded-lg px-3.5 py-2.5 text-sm font-semibold text-slate-700 ring-1 ring-inset ring-slate-950/10 hover:bg-slate-50 cursor-pointer">
                &larr; Back
            </button>
            <button type="button" wire:click="nextStep"
                class="flex-1 rounded-lg bg-emerald-600 px-3.5 py-2.5 text-sm font-semibold text-white shadow-xs hover:bg-emerald-500 cursor-pointer">
                Continue &rarr;
            </button>
        </div>
    </div>

    {{-- Step 3: Business Profile --}}
    @elseif ($step === 3)
    <form wire:submit="nextStep" class="space-y-4">
        <div>
            <h2 class="text-lg font-bold text-slate-950">Business Profile</h2>
            <p class="text-sm text-slate-500 mt-1">
                {{ $business_type === 'multiple'
                    ? 'Tell us about your organization and owner details.'
                    : 'Tell us about the store owner.' }}
            </p>
        </div>

        {{-- Organization name: sirf Multiple Stores mein --}}
        @if ($business_type === 'multiple')
        <div>
            <label for="organization_name" class="block text-sm font-medium text-slate-950 mb-1.5">
                Business / Organization Name <span class="text-red-600">*</span>
            </label>
            <input id="organization_name" type="text" wire:model.defer="organization_name"
                placeholder="e.g. Sanjeevani Medicare Group"
                class="block w-full rounded-lg border-0 bg-white px-3 py-2 text-sm text-slate-950 shadow-xs ring-1 ring-inset ring-slate-950/10 focus:ring-2 focus:ring-emerald-600 outline-none @error('organization_name') ring-red-600 @enderror">
            @error('organization_name') <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
        </div>
        @endif

        <div>
            <label for="owner_name" class="block text-sm font-medium text-slate-950 mb-1.5">
                Owner Name <span class="text-red-600">*</span>
            </label>
            <input id="owner_name" type="text" wire:model.defer="owner_name" placeholder="Owner full name"
                class="block w-full rounded-lg border-0 bg-white px-3 py-2 text-sm text-slate-950 shadow-xs ring-1 ring-inset ring-slate-950/10 focus:ring-2 focus:ring-emerald-600 outline-none @error('owner_name') ring-red-600 @enderror">
            @error('owner_name') <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
                <label for="business_phone" class="block text-sm font-medium text-slate-950 mb-1.5">
                    Business Contact <span class="text-red-600">*</span>
                </label>
                <div @class([
                    'flex items-center rounded-lg bg-white shadow-xs ring-1 ring-inset transition',
                    'ring-slate-950/10 focus-within:ring-2 focus-within:ring-emerald-600' => !$errors->has('business_phone'),
                    'ring-red-600 focus-within:ring-2 focus-within:ring-red-600' => $errors->has('business_phone'),
                ])>
                    <label for="business_phone" class="pl-3 text-sm font-medium text-slate-500 select-none cursor-text">+91</label>
                    <input id="business_phone" type="tel" inputmode="numeric" maxlength="10"
                        wire:model.defer="business_phone" placeholder="9876543210"
                        class="block w-full border-0 bg-transparent pl-2 pr-3 py-2 text-sm text-slate-950 placeholder:text-slate-400 outline-none ring-0 shadow-none focus:ring-0 focus:outline-none focus:shadow-none">
                </div>
                @error('business_phone') <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="business_email" class="block text-sm font-medium text-slate-950 mb-1.5">
                    Business Email <span class="text-slate-400 font-normal">(Optional)</span>
                </label>
                <input id="business_email" type="email" wire:model.defer="business_email"
                    placeholder="owner@store.in"
                    class="block w-full rounded-lg border-0 bg-white px-3 py-2 text-sm text-slate-950 shadow-xs ring-1 ring-inset ring-slate-950/10 focus:ring-2 focus:ring-emerald-600 outline-none @error('business_email') ring-red-600 @enderror">
                @error('business_email') <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
            </div>
        </div>

        <div>
            <label for="business_address" class="block text-sm font-medium text-slate-950 mb-1.5">
                Business Address <span class="text-slate-400 font-normal">(Optional)</span>
            </label>
            <input id="business_address" type="text" wire:model.defer="business_address"
                placeholder="Head office / registered address"
                class="block w-full rounded-lg border-0 bg-white px-3 py-2 text-sm text-slate-950 shadow-xs ring-1 ring-inset ring-slate-950/10 focus:ring-2 focus:ring-emerald-600 outline-none">
        </div>

        <div class="pt-2 flex items-center justify-between gap-3">
            <button type="button" wire:click="goToStep(2)"
                class="rounded-lg px-3.5 py-2.5 text-sm font-semibold text-slate-700 ring-1 ring-inset ring-slate-950/10 hover:bg-slate-50 cursor-pointer">
                &larr; Back
            </button>
            <button type="submit"
                class="flex-1 rounded-lg bg-emerald-600 px-3.5 py-2.5 text-sm font-semibold text-white shadow-xs hover:bg-emerald-500 cursor-pointer">
                Continue &rarr;
            </button>
        </div>
    </form>

    {{-- Step 4: Store Details (submit = store create) --}}
    @elseif ($step === 4)
    <form wire:submit="createStore" class="space-y-4">
        <div>
            <h2 class="text-lg font-bold text-slate-950">Medical Store Details</h2>
            <p class="text-sm text-slate-500 mt-1">Register your medical store.</p>
        </div>

        <div>
            <label for="pharmacy_name" class="block text-sm font-medium text-slate-950 mb-1.5">
                Store Name <span class="text-red-600">*</span>
            </label>
            <input id="pharmacy_name" type="text" wire:model.defer="pharmacy_name"
                placeholder="e.g. Jan Aushadhi Medical Store"
                class="block w-full rounded-lg border-0 bg-white px-3 py-2 text-sm text-slate-950 shadow-xs ring-1 ring-inset ring-slate-950/10 focus:ring-2 focus:ring-emerald-600 outline-none @error('pharmacy_name') ring-red-600 @enderror">
            @error('pharmacy_name') <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
                <label for="pharmacy_phone" class="block text-sm font-medium text-slate-950 mb-1.5">
                    Store Contact <span class="text-red-600">*</span>
                </label>
                <div @class([
                    'flex items-center rounded-lg bg-white shadow-xs ring-1 ring-inset transition',
                    'ring-slate-950/10 focus-within:ring-2 focus-within:ring-emerald-600' => !$errors->has('pharmacy_phone'),
                    'ring-red-600 focus-within:ring-2 focus-within:ring-red-600' => $errors->has('pharmacy_phone'),
                ])>
                    <label for="pharmacy_phone" class="pl-3 text-sm font-medium text-slate-500 select-none cursor-text">+91</label>
                    <input id="pharmacy_phone" type="tel" inputmode="numeric" maxlength="10"
                        wire:model.defer="pharmacy_phone" placeholder="9876543210"
                        class="block w-full border-0 bg-transparent pl-2 pr-3 py-2 text-sm text-slate-950 placeholder:text-slate-400 outline-none ring-0 shadow-none focus:ring-0 focus:outline-none focus:shadow-none">
                </div>
                @error('pharmacy_phone') <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="pharmacy_email" class="block text-sm font-medium text-slate-950 mb-1.5">
                    Store Email <span class="text-slate-400 font-normal">(Optional)</span>
                </label>
                <input id="pharmacy_email" type="email" wire:model.defer="pharmacy_email"
                    placeholder="store@example.in"
                    class="block w-full rounded-lg border-0 bg-white px-3 py-2 text-sm text-slate-950 shadow-xs ring-1 ring-inset ring-slate-950/10 focus:ring-2 focus:ring-emerald-600 outline-none @error('pharmacy_email') ring-red-600 @enderror">
                @error('pharmacy_email') <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
            </div>
        </div>

        <div>
            <label for="address_line_1" class="block text-sm font-medium text-slate-950 mb-1.5">
                Address Line <span class="text-red-600">*</span>
            </label>
            <input id="address_line_1" type="text" wire:model.defer="address_line_1"
                placeholder="Shop no., street, landmark"
                class="block w-full rounded-lg border-0 bg-white px-3 py-2 text-sm text-slate-950 shadow-xs ring-1 ring-inset ring-slate-950/10 focus:ring-2 focus:ring-emerald-600 outline-none @error('address_line_1') ring-red-600 @enderror">
            @error('address_line_1') <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
                <label for="state" class="block text-sm font-medium text-slate-950 mb-1.5">
                    State <span class="text-red-600">*</span>
                </label>
                <input id="state" type="text" wire:model.defer="state" placeholder="e.g. Uttar Pradesh"
                    class="block w-full rounded-lg border-0 bg-white px-3 py-2 text-sm text-slate-950 shadow-xs ring-1 ring-inset ring-slate-950/10 focus:ring-2 focus:ring-emerald-600 outline-none @error('state') ring-red-600 @enderror">
                @error('state') <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="district" class="block text-sm font-medium text-slate-950 mb-1.5">
                    District <span class="text-red-600">*</span>
                </label>
                <input id="district" type="text" wire:model.defer="district" placeholder="e.g. Lucknow"
                    class="block w-full rounded-lg border-0 bg-white px-3 py-2 text-sm text-slate-950 shadow-xs ring-1 ring-inset ring-slate-950/10 focus:ring-2 focus:ring-emerald-600 outline-none @error('district') ring-red-600 @enderror">
                @error('district') <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
                <label for="city" class="block text-sm font-medium text-slate-950 mb-1.5">
                    City / Town <span class="text-red-600">*</span>
                </label>
                <input id="city" type="text" wire:model.defer="city" placeholder="e.g. Lucknow"
                    class="block w-full rounded-lg border-0 bg-white px-3 py-2 text-sm text-slate-950 shadow-xs ring-1 ring-inset ring-slate-950/10 focus:ring-2 focus:ring-emerald-600 outline-none @error('city') ring-red-600 @enderror">
                @error('city') <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="postal_code" class="block text-sm font-medium text-slate-950 mb-1.5">
                    PIN Code <span class="text-red-600">*</span>
                </label>
                <input id="postal_code" type="text" inputmode="numeric" maxlength="6" wire:model.defer="postal_code"
                    placeholder="226001"
                    class="block w-full rounded-lg border-0 bg-white px-3 py-2 text-sm text-slate-950 shadow-xs ring-1 ring-inset ring-slate-950/10 focus:ring-2 focus:ring-emerald-600 outline-none @error('postal_code') ring-red-600 @enderror">
                @error('postal_code') <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
            </div>
        </div>

        @if ($errorMessage)
        <div class="rounded-lg bg-red-50 ring-1 ring-red-600/20 px-3.5 py-2.5 text-xs font-medium text-red-700">
            {{ $errorMessage }}
        </div>
        @endif

        <div class="pt-2 flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-3">
            <button type="button" wire:click="goToStep(3)" wire:loading.attr="disabled" wire:target="createStore"
                class="w-full sm:w-auto rounded-lg px-4 py-2.5 text-sm font-semibold text-slate-700 ring-1 ring-inset ring-slate-950/10 hover:bg-slate-50 cursor-pointer disabled:opacity-60">
                &larr; Back
            </button>
            <button type="submit" wire:loading.attr="disabled" wire:target="createStore"
                class="w-full sm:flex-1 inline-flex items-center justify-center gap-2 rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white shadow-xs hover:bg-emerald-500 cursor-pointer disabled:opacity-60">
                <svg wire:loading wire:target="createStore" class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none"
                    aria-hidden="true">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                </svg>
                <span wire:loading.remove wire:target="createStore">Create Store &rarr;</span>
                <span wire:loading wire:target="createStore">Creating your store...</span>
            </button>
        </div>
    </form>

    {{-- Step 5: Onboarding Complete --}}
    @else
    <div class="text-center py-3">
        <div
            class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-emerald-50 ring-1 ring-emerald-600/20 text-emerald-600 text-xl font-bold mb-4">
            &#10003;
        </div>
        <h2 class="text-xl font-bold text-slate-950">Onboarding Complete!</h2>
        <p class="text-sm text-slate-600 mt-2">
            Your store <span class="font-semibold text-slate-900">{{ $pharmacy_name }}</span> is ready.
        </p>

        <a href="/store"
            class="mt-6 w-full inline-flex items-center justify-center gap-2 rounded-lg bg-emerald-600 px-3.5 py-2.5 text-sm font-semibold text-white shadow-xs hover:bg-emerald-500 transition">
            Continue &rarr;
        </a>
    </div>
    @endif
</div>
