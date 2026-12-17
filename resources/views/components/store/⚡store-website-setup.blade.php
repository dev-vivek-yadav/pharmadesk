<?php

use App\Services\StoreWebsiteSetupService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

new #[Layout('layouts.store-full')] #[Title('Medical Store Website Setup')] class extends Component
{
    use WithFileUploads;

    public int $step = 1; // 1: Identity & Logo | 2: Domain & QR | 3: Store Webpage Content | 4: SEO & Go Live | 5: Published

    // Step 1: Medical Store Identity & Optional Logo
    public string $website_name = '';
    public string $tagline = '';
    public $logo_file = null; // Optional upload; if empty, medical store name renders
    public ?string $existing_logo_path = null;
    public string $theme = 'medical-clean';
    public string $primary_color = '#059669'; // emerald-600
    public string $contact_phone = '';
    public string $whatsapp_number = '';
    public string $contact_email = '';

    // Step 2: Subdomain / Custom Domain & Counter QR
    public string $subdomain_slug = '';
    public string $base_domain = 'aushadhisaas.com';
    public string $custom_domain = '';
    public bool $enable_counter_qr = true;
    public string $qr_label = 'Scan for Medical Store Info';

    // Step 3: Medical Store Webpage Content (About, Services, Timings, Compliance Display)
    public string $about_text = '';
    public string $services_text = '';
    public string $opening_hours = 'Mon - Sat: 9:00 AM - 9:30 PM';
    public bool $show_license_section = true;
    public bool $show_pharmacist_section = true;
    public bool $show_weekly_stock_section = true;

    // Step 4: SEO & Publish Settings
    public string $meta_title = '';
    public string $meta_description = '';
    public bool $robots_index = true;
    public bool $publish_immediately = true;

    public ?string $errorMessage = null;
    public ?string $publishedUrl = null;
    public bool $isPublished = false;

    public function mount(StoreWebsiteSetupService $websiteSetupService)
    {
        $user = Auth::user();

        if (! $user) {
            return $this->redirectRoute('store.login', navigate: true);
        }

        if (! $user->phone_verified_at) {
            return $this->redirectRoute('store.otp.verify', navigate: true);
        }

        $activeStore = $websiteSetupService->getActiveMedicalStore($user);
        if (! $activeStore) {
            return $this->redirectRoute('store.onboarding', navigate: true);
        }

        $draft = $websiteSetupService->loadDraftForStore($activeStore);

        $this->step = max(1, min(5, (int) ($draft['step'] ?? 1)));

        $defaultStoreName = (string) ($activeStore->name ?? 'Medical Store');
        $this->website_name = (string) ($draft['website_name'] ?? $defaultStoreName);
        $this->tagline = (string) ($draft['tagline'] ?? 'Trusted Local Medical Store & Pharmacy Services');
        $this->existing_logo_path = $draft['logo_path'] ?? null; // Kept empty unless uploaded
        $this->theme = (string) ($draft['theme'] ?? 'medical-clean');
        $this->primary_color = (string) ($draft['primary_color'] ?? '#059669');

        $this->contact_phone = preg_replace('/\D+/', '', (string) ($draft['contact_phone'] ?? $activeStore->phone ?? $user->phone ?? ''));
        $this->whatsapp_number = preg_replace('/\D+/', '', (string) ($draft['whatsapp_number'] ?? $this->contact_phone));
        $this->contact_email = (string) ($draft['contact_email'] ?? $activeStore->email ?? $user->email ?? '');

        $slugSource = $draft['subdomain_slug'] ?? $activeStore->slug ?? $defaultStoreName;
        $this->subdomain_slug = Str::slug((string) $slugSource) ?: 'medical-store';
        $this->custom_domain = (string) ($draft['custom_domain'] ?? '');
        $this->enable_counter_qr = (bool) ($draft['enable_counter_qr'] ?? true);
        $this->qr_label = (string) ($draft['qr_label'] ?? ($this->website_name . ' — Counter QR'));

        $this->about_text = (string) ($draft['about_text'] ?? "{$this->website_name} is a retail medical store committed to providing genuine medicines, clear guidance, and reliable customer care.");
        $this->services_text = (string) ($draft['services_text'] ?? "Retail Medicines, Prescription Assistance, Weekly Stock Updates, Health Essentials");
        $this->opening_hours = (string) ($draft['opening_hours'] ?? 'Mon - Sat: 9:00 AM - 9:30 PM');

        $this->show_license_section = (bool) ($draft['show_license_section'] ?? true);
        $this->show_pharmacist_section = (bool) ($draft['show_pharmacist_section'] ?? true);
        $this->show_weekly_stock_section = (bool) ($draft['show_weekly_stock_section'] ?? true);

        $this->meta_title = (string) ($draft['meta_title'] ?? ($this->website_name . ' | Medical Store'));
        $this->meta_description = (string) ($draft['meta_description'] ?? Str::limit($this->about_text, 155));
        $this->robots_index = (bool) ($draft['robots_index'] ?? true);
        $this->publish_immediately = (bool) ($draft['publish_immediately'] ?? true);
    }

    public function updatedWebsiteName(string $value): void
    {
        if (blank($this->subdomain_slug)) {
            $this->subdomain_slug = Str::slug($value) ?: 'medical-store';
        }
        if (blank($this->meta_title)) {
            $this->meta_title = trim($value) !== '' ? trim($value) . ' | Medical Store' : '';
        }
    }

    public function updatedSubdomainSlug(string $value): void
    {
        $this->subdomain_slug = Str::slug($value);
    }

    protected function payload(): array
    {
        return [
            'website_name' => $this->website_name,
            'tagline' => $this->tagline,
            'logo_path' => $this->existing_logo_path,
            'theme' => $this->theme,
            'primary_color' => $this->primary_color,
            'contact_phone' => $this->contact_phone,
            'whatsapp_number' => $this->whatsapp_number,
            'contact_email' => $this->contact_email,
            'subdomain_slug' => $this->subdomain_slug,
            'base_domain' => $this->base_domain,
            'custom_domain' => $this->custom_domain,
            'enable_counter_qr' => $this->enable_counter_qr,
            'qr_label' => $this->qr_label,
            'about_text' => $this->about_text,
            'services_text' => $this->services_text,
            'opening_hours' => $this->opening_hours,
            'show_license_section' => $this->show_license_section,
            'show_pharmacist_section' => $this->show_pharmacist_section,
            'show_weekly_stock_section' => $this->show_weekly_stock_section,
            'meta_title' => $this->meta_title,
            'meta_description' => $this->meta_description,
            'robots_index' => $this->robots_index,
            'publish_immediately' => $this->publish_immediately,
        ];
    }

    public function goToStep(int $targetStep, StoreWebsiteSetupService $websiteSetupService): void
    {
        $this->errorMessage = null;
        $this->resetErrorBag();

        if ($targetStep < 1 || $targetStep > $this->step) {
            return;
        }

        $this->step = $targetStep;
        if ($user = Auth::user()) {
            $websiteSetupService->saveDraft($user, $this->step, $this->payload());
        }
    }

    public function nextStep(StoreWebsiteSetupService $websiteSetupService): void
    {
        $this->errorMessage = null;
        $user = Auth::user();

        if (! $user) {
            $this->redirectRoute('store.login', navigate: true);
            return;
        }

        if ($this->step === 1) {
            $this->contact_phone = preg_replace('/\D+/', '', $this->contact_phone);
            $this->whatsapp_number = preg_replace('/\D+/', '', $this->whatsapp_number);

            $this->validate([
                'website_name' => ['required', 'string', 'min:2', 'max:200'],
                'tagline' => ['nullable', 'string', 'max:255'],
                'logo_file' => ['nullable', 'image', 'max:2048'],
                'theme' => ['required', 'string', 'max:100'],
                'contact_phone' => ['required', 'digits_between:10,15'],
                'whatsapp_number' => ['nullable', 'digits_between:10,15'],
                'contact_email' => ['nullable', 'email', 'max:255'],
            ]);

            if ($this->logo_file) {
                $activeStore = $websiteSetupService->getActiveMedicalStore($user);
                $this->existing_logo_path = $websiteSetupService->storeLogoUpload($activeStore, $this->logo_file);
                $this->logo_file = null;
            }
        } elseif ($this->step === 2) {
            $this->subdomain_slug = Str::slug($this->subdomain_slug);

            $this->validate([
                'subdomain_slug' => ['required', 'string', 'min:2', 'max:100', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/'],
                'custom_domain' => ['nullable', 'string', 'max:255'],
                'enable_counter_qr' => ['boolean'],
                'qr_label' => ['nullable', 'string', 'max:150'],
            ]);
        } elseif ($this->step === 3) {
            $this->validate([
                'about_text' => ['required', 'string', 'min:10', 'max:2000'],
                'services_text' => ['required', 'string', 'min:3', 'max:1000'],
                'opening_hours' => ['required', 'string', 'min:3', 'max:200'],
                'show_license_section' => ['boolean'],
                'show_pharmacist_section' => ['boolean'],
                'show_weekly_stock_section' => ['boolean'],
            ]);

            if (blank($this->meta_title)) {
                $this->meta_title = $this->website_name . ' | Medical Store';
            }
            if (blank($this->meta_description)) {
                $this->meta_description = Str::limit($this->about_text, 155);
            }
        } elseif ($this->step === 4) {
            $this->validate([
                'meta_title' => ['required', 'string', 'min:2', 'max:255'],
                'meta_description' => ['nullable', 'string', 'max:500'],
                'robots_index' => ['boolean'],
                'publish_immediately' => ['boolean'],
            ]);
        }

        $this->step = min(5, $this->step + 1);
        $websiteSetupService->saveDraft($user, $this->step, $this->payload());
    }

    public function publishMedicalStoreWebsite(StoreWebsiteSetupService $websiteSetupService): void
    {
        $this->errorMessage = null;
        $user = Auth::user();

        if (! $user) {
            $this->redirectRoute('store.login', navigate: true);
            return;
        }

        try {
            $result = $websiteSetupService->saveAndPublish($user, $this->payload(), $this->publish_immediately);
            $this->publishedUrl = $result['url'] ?? ("https://{$this->subdomain_slug}.{$this->base_domain}");
            $this->isPublished = (bool) ($result['published'] ?? $this->publish_immediately);
            $this->step = 5;
        } catch (\Throwable $e) {
            report($e);
            $this->errorMessage = 'Could not save or publish your medical store website. Please try again.';
        }
    }
};
?>

<div class="w-full max-w-6xl mx-auto px-3 sm:px-6 py-4">
    @php
    $steps = [
    1 => 'Store & Logo',
    2 => 'Domain & QR',
    3 => 'Store Webpage',
    4 => 'SEO & Publish',
    5 => 'Live Status',
    ];
    $displayStoreName = trim($website_name) !== '' ? trim($website_name) : 'Medical Store';
    $previewSubdomainUrl = ($subdomain_slug ?: 'medical-store') . '.' . $base_domain;
    $logoUrl = $logo_file
    ? $logo_file->temporaryUrl()
    : ($existing_logo_path ? Storage::url($existing_logo_path) : null);
    @endphp

    {{-- Top Progress Card --}}
    <div class="bg-white ring-1 ring-slate-950/5 rounded-2xl shadow-sm p-4 sm:p-6 mb-5">
        <div
            class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 text-xs font-medium text-slate-500 mb-2.5">
            <div class="flex items-center gap-2">
                <span
                    class="inline-flex items-center px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 font-semibold ring-1 ring-emerald-600/20">
                    Medical Store Website
                </span>
                <span>Step {{ $step }} of 5 &bull; <strong class="text-slate-800">{{ $steps[$step] }}</strong></span>
            </div>
            <span>{{ (int) round(($step / 5) * 100) }}% Complete</span>
        </div>

        <div class="w-full h-1.5 bg-slate-100 rounded-full overflow-hidden mb-3">
            <div class="h-full bg-emerald-600 rounded-full transition-all duration-300"
                style="width: {{ (int) round(($step / 5) * 100) }}%"></div>
        </div>

        <div class="grid grid-cols-5 gap-2 text-[11px]">
            @foreach ($steps as $num => $label)
            <button type="button" @if ($num < $step && $step < 5) wire:click="goToStep({{ $num }})" @endif
                class="truncate text-left py-1 px-2 rounded-lg transition {{ $step === $num ? 'bg-emerald-50 text-emerald-700 font-semibold ring-1 ring-emerald-600/20' : ($num < $step ? 'text-slate-700 hover:bg-slate-50 cursor-pointer' : 'text-slate-400 cursor-default') }}">
                {{ $num }}. {{ $label }}
            </button>
            @endforeach
        </div>
    </div>

    {{-- Full-Page 2-Column Workspace: Left Form Wizard | Right Live Medical Store Preview --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">

        {{-- Left Column (7 cols): Form Steps --}}
        <div class="lg:col-span-7 bg-white ring-1 ring-slate-950/5 rounded-2xl shadow-sm p-6 sm:p-8">

            {{-- Step 1: Medical Store Identity & Logo --}}
            @if ($step === 1)
            <form wire:submit="nextStep" class="space-y-4">
                <div>
                    <h1 class="text-xl font-bold tracking-tight text-slate-950">Medical Store Identity &amp; Logo</h1>
                    <p class="text-sm text-slate-500 mt-1">
                        Set up your medical store webpage identity. Logo is optional—if left empty, your medical store
                        name will display automatically.
                    </p>
                </div>

                <div>
                    <label for="website_name" class="block text-sm font-medium text-slate-950 mb-1.5">
                        Medical Store Name <span class="text-red-600">*</span>
                    </label>
                    <input id="website_name" type="text" wire:model.live.debounce.250ms="website_name"
                        placeholder="e.g. Yadav Medical Store"
                        class="block w-full rounded-lg border-0 bg-white px-3 py-2 text-sm text-slate-950 shadow-xs ring-1 ring-inset ring-slate-950/10 focus:ring-2 focus:ring-emerald-600 outline-none @error('website_name') ring-red-600 @enderror">
                    @error('website_name') <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="tagline" class="block text-sm font-medium text-slate-950 mb-1.5">
                        Tagline / Short Line <span class="text-slate-400 font-normal">(Optional)</span>
                    </label>
                    <input id="tagline" type="text" wire:model.defer="tagline"
                        placeholder="e.g. Genuine Medicines & Licensed Pharmacist Care"
                        class="block w-full rounded-lg border-0 bg-white px-3 py-2 text-sm text-slate-950 shadow-xs ring-1 ring-inset ring-slate-950/10 focus:ring-2 focus:ring-emerald-600 outline-none">
                </div>

                {{-- Optional Logo Upload (Empty by default; falls back to Medical Store Name) --}}
                <div>
                    <label for="logo_file" class="block text-sm font-medium text-slate-950 mb-1.5">
                        Medical Store Logo <span class="text-slate-400 font-normal">(Optional — leave empty to show
                            store name)</span>
                    </label>
                    <div class="flex items-center gap-3 rounded-xl bg-slate-50 ring-1 ring-slate-950/10 p-3">
                        @if ($logoUrl)
                        <img src="{{ $logoUrl }}" alt="{{ $displayStoreName }}"
                            class="h-12 w-12 rounded-lg object-cover bg-white ring-1 ring-slate-950/10 shrink-0">
                        @else
                        <div
                            class="h-12 px-3 rounded-lg bg-emerald-600 text-white font-bold text-xs flex items-center justify-center shrink-0 max-w-[140px] truncate">
                            {{ $displayStoreName }}
                        </div>
                        @endif

                        <div class="flex-1 min-w-0">
                            <input id="logo_file" type="file" wire:model="logo_file" accept="image/*"
                                class="block w-full text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 cursor-pointer">
                            <p class="text-[11px] text-slate-500 mt-1">
                                PNG, JPG, WebP up to 2MB. No logo needed to publish your medical store page.
                            </p>
                        </div>
                    </div>
                    @error('logo_file') <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="contact_phone" class="block text-sm font-medium text-slate-950 mb-1.5">
                            Medical Store Phone <span class="text-red-600">*</span>
                        </label>
                        <div
                            class="flex rounded-lg bg-white shadow-xs ring-1 ring-inset ring-slate-950/10 focus-within:ring-2 focus-within:ring-inset focus-within:ring-emerald-600 overflow-hidden @error('contact_phone') ring-red-600 @enderror">
                            <span
                                class="inline-flex items-center px-3 bg-slate-50 text-slate-500 text-sm font-medium border-r border-slate-950/10 select-none">+91</span>
                            <input id="contact_phone" type="tel" inputmode="numeric" maxlength="15"
                                wire:model.defer="contact_phone" placeholder="9876543210"
                                class="block w-full border-0 bg-transparent px-3 py-2 text-sm text-slate-950 outline-none">
                        </div>
                        @error('contact_phone') <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="whatsapp_number" class="block text-sm font-medium text-slate-950 mb-1.5">
                            WhatsApp Number <span class="text-slate-400 font-normal">(Optional)</span>
                        </label>
                        <input id="whatsapp_number" type="tel" inputmode="numeric" maxlength="15"
                            wire:model.defer="whatsapp_number" placeholder="9876543210"
                            class="block w-full rounded-lg border-0 bg-white px-3 py-2 text-sm text-slate-950 shadow-xs ring-1 ring-inset ring-slate-950/10 focus:ring-2 focus:ring-emerald-600 outline-none">
                    </div>
                </div>

                <div>
                    <label for="contact_email" class="block text-sm font-medium text-slate-950 mb-1.5">
                        Contact Email <span class="text-slate-400 font-normal">(Optional)</span>
                    </label>
                    <input id="contact_email" type="email" wire:model.defer="contact_email"
                        placeholder="store@medicalstore.in"
                        class="block w-full rounded-lg border-0 bg-white px-3 py-2 text-sm text-slate-950 shadow-xs ring-1 ring-inset ring-slate-950/10 focus:ring-2 focus:ring-emerald-600 outline-none @error('contact_email') ring-red-600 @enderror">
                    @error('contact_email') <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-2 flex justify-end">
                    <button type="submit"
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 rounded-lg bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white shadow-xs hover:bg-emerald-500 transition cursor-pointer">
                        Save &amp; Continue to Domain &amp; QR &rarr;
                    </button>
                </div>
            </form>

            {{-- Step 2: Subdomain / Custom Domain & Counter QR --}}
            @elseif ($step === 2)
            <form wire:submit="nextStep" class="space-y-4">
                <div>
                    <h2 class="text-lg font-bold text-slate-950">Medical Store Domain &amp; Counter QR</h2>
                    <p class="text-sm text-slate-500 mt-1">
                        Choose your medical store web address and enable a counter QR code for customers.
                    </p>
                </div>

                <div>
                    <label for="subdomain_slug" class="block text-sm font-medium text-slate-950 mb-1.5">
                        Medical Store Subdomain <span class="text-red-600">*</span>
                    </label>
                    <div
                        class="flex rounded-lg bg-white shadow-xs ring-1 ring-inset ring-slate-950/10 focus-within:ring-2 focus-within:ring-inset focus-within:ring-emerald-600 overflow-hidden @error('subdomain_slug') ring-red-600 @enderror">
                        <input id="subdomain_slug" type="text" wire:model.live="subdomain_slug"
                            placeholder="yadav-medical-store"
                            class="block w-full border-0 bg-transparent px-3 py-2 text-sm text-slate-950 outline-none">
                        <span
                            class="inline-flex items-center px-3 bg-slate-50 text-slate-500 text-xs sm:text-sm font-medium border-l border-slate-950/10 select-none">
                            .{{ $base_domain }}
                        </span>
                    </div>
                    @error('subdomain_slug') <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="custom_domain" class="block text-sm font-medium text-slate-950 mb-1.5">
                        Custom Domain <span class="text-slate-400 font-normal">(Optional)</span>
                    </label>
                    <input id="custom_domain" type="text" wire:model.defer="custom_domain"
                        placeholder="e.g. www.yadavmedicalstore.in"
                        class="block w-full rounded-lg border-0 bg-white px-3 py-2 text-sm text-slate-950 shadow-xs ring-1 ring-inset ring-slate-950/10 focus:ring-2 focus:ring-emerald-600 outline-none">
                </div>

                <div class="rounded-xl bg-slate-50 ring-1 ring-slate-950/5 p-4 space-y-3">
                    <label class="flex items-center justify-between gap-3 cursor-pointer">
                        <div>
                            <div class="text-sm font-semibold text-slate-950">Generate Counter QR Code</div>
                            <div class="text-xs text-slate-500">Permanent redirect QR so customers can open your medical
                                store page from the counter.</div>
                        </div>
                        <input type="checkbox" wire:model.live="enable_counter_qr"
                            class="h-4 w-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-600">
                    </label>

                    @if ($enable_counter_qr)
                    <div>
                        <label for="qr_label" class="block text-xs font-medium text-slate-700 mb-1">
                            QR Label on Counter Standee
                        </label>
                        <input id="qr_label" type="text" wire:model.defer="qr_label"
                            class="block w-full rounded-lg border-0 bg-white px-3 py-2 text-xs text-slate-950 shadow-xs ring-1 ring-inset ring-slate-950/10 focus:ring-2 focus:ring-emerald-600 outline-none">
                    </div>
                    @endif
                </div>

                <div class="pt-2 flex items-center justify-between gap-3">
                    <button type="button" wire:click="goToStep(1)"
                        class="rounded-lg px-4 py-2.5 text-sm font-semibold text-slate-700 ring-1 ring-inset ring-slate-950/10 hover:bg-slate-50 cursor-pointer">
                        &larr; Back
                    </button>
                    <button type="submit"
                        class="flex-1 rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white shadow-xs hover:bg-emerald-500 cursor-pointer">
                        Continue to Webpage Content &rarr;
                    </button>
                </div>
            </form>

            {{-- Step 3: Medical Store Webpage Content & Disclosure Sections --}}
            @elseif ($step === 3)
            <form wire:submit="nextStep" class="space-y-4">
                <div>
                    <h2 class="text-lg font-bold text-slate-950">Medical Store Webpage Content</h2>
                    <p class="text-sm text-slate-500 mt-1">
                        Fill simple details for your medical store webpage and choose which compliance/store blocks to
                        display.
                    </p>
                </div>

                <div>
                    <label for="about_text" class="block text-sm font-medium text-slate-950 mb-1.5">
                        About the Medical Store <span class="text-red-600">*</span>
                    </label>
                    <textarea id="about_text" rows="3" wire:model.live.debounce.250ms="about_text"
                        class="block w-full rounded-lg border-0 bg-white px-3 py-2 text-sm text-slate-950 shadow-xs ring-1 ring-inset ring-slate-950/10 focus:ring-2 focus:ring-emerald-600 outline-none @error('about_text') ring-red-600 @enderror"></textarea>
                    @error('about_text') <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="services_text" class="block text-sm font-medium text-slate-950 mb-1.5">
                            Medical Store Services <span class="text-red-600">*</span>
                        </label>
                        <input id="services_text" type="text" wire:model.defer="services_text"
                            placeholder="Retail Medicines, OTC, Weekly Stock"
                            class="block w-full rounded-lg border-0 bg-white px-3 py-2 text-sm text-slate-950 shadow-xs ring-1 ring-inset ring-slate-950/10 focus:ring-2 focus:ring-emerald-600 outline-none @error('services_text') ring-red-600 @enderror">
                        @error('services_text') <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="opening_hours" class="block text-sm font-medium text-slate-950 mb-1.5">
                            Store Timings <span class="text-red-600">*</span>
                        </label>
                        <input id="opening_hours" type="text" wire:model.defer="opening_hours"
                            placeholder="Mon - Sat: 9:00 AM - 9:30 PM"
                            class="block w-full rounded-lg border-0 bg-white px-3 py-2 text-sm text-slate-950 shadow-xs ring-1 ring-inset ring-slate-950/10 focus:ring-2 focus:ring-emerald-600 outline-none @error('opening_hours') ring-red-600 @enderror">
                        @error('opening_hours') <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="rounded-xl bg-slate-50 ring-1 ring-slate-950/5 p-4 space-y-2.5 text-xs">
                    <div class="font-semibold text-slate-900">Medical Store Webpage Sections (UP FSDA Ready)</div>

                    <label class="flex items-center justify-between cursor-pointer">
                        <span class="text-slate-700">Display Drug Licence &amp; Premises Details</span>
                        <input type="checkbox" wire:model.live="show_license_section"
                            class="h-4 w-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-600">
                    </label>

                    <label class="flex items-center justify-between cursor-pointer">
                        <span class="text-slate-700">Display Registered Pharmacist (Name, Reg. No. &amp; Photo)</span>
                        <input type="checkbox" wire:model.live="show_pharmacist_section"
                            class="h-4 w-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-600">
                    </label>

                    <label class="flex items-center justify-between cursor-pointer">
                        <span class="text-slate-700">Display Weekly Updated Medicine Stock Section</span>
                        <input type="checkbox" wire:model.live="show_weekly_stock_section"
                            class="h-4 w-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-600">
                    </label>
                </div>

                <div class="pt-2 flex items-center justify-between gap-3">
                    <button type="button" wire:click="goToStep(2)"
                        class="rounded-lg px-4 py-2.5 text-sm font-semibold text-slate-700 ring-1 ring-inset ring-slate-950/10 hover:bg-slate-50 cursor-pointer">
                        &larr; Back
                    </button>
                    <button type="submit"
                        class="flex-1 rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white shadow-xs hover:bg-emerald-500 cursor-pointer">
                        Continue to SEO &amp; Go Live &rarr;
                    </button>
                </div>
            </form>

            {{-- Step 4: SEO & Go Live --}}
            @elseif ($step === 4)
            <div class="space-y-4">
                <div>
                    <h2 class="text-lg font-bold text-slate-950">SEO &amp; Publish Medical Store Website</h2>
                    <p class="text-sm text-slate-500 mt-1">
                        Review search settings and publish your medical store webpage.
                    </p>
                </div>

                <div>
                    <label for="meta_title" class="block text-sm font-medium text-slate-950 mb-1.5">
                        SEO Page Title <span class="text-red-600">*</span>
                    </label>
                    <input id="meta_title" type="text" wire:model.defer="meta_title"
                        class="block w-full rounded-lg border-0 bg-white px-3 py-2 text-sm text-slate-950 shadow-xs ring-1 ring-inset ring-slate-950/10 focus:ring-2 focus:ring-emerald-600 outline-none @error('meta_title') ring-red-600 @enderror">
                    @error('meta_title') <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="meta_description" class="block text-sm font-medium text-slate-950 mb-1.5">
                        SEO Meta Description <span class="text-slate-400 font-normal">(Optional)</span>
                    </label>
                    <textarea id="meta_description" rows="2" wire:model.defer="meta_description"
                        class="block w-full rounded-lg border-0 bg-white px-3 py-2 text-sm text-slate-950 shadow-xs ring-1 ring-inset ring-slate-950/10 focus:ring-2 focus:ring-emerald-600 outline-none"></textarea>
                </div>

                <div class="rounded-xl bg-slate-50 ring-1 ring-slate-950/5 p-4 space-y-2.5 text-xs">
                    <label class="flex items-center justify-between cursor-pointer">
                        <span class="text-slate-700 font-medium">Allow Search Engines (Google) to Index Medical Store
                            Page</span>
                        <input type="checkbox" wire:model.live="robots_index"
                            class="h-4 w-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-600">
                    </label>

                    <label class="flex items-center justify-between cursor-pointer">
                        <span class="text-slate-700 font-medium">Publish Medical Store Website Immediately</span>
                        <input type="checkbox" wire:model.live="publish_immediately"
                            class="h-4 w-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-600">
                    </label>
                </div>

                @if ($errorMessage)
                <div class="rounded-lg bg-red-50 ring-1 ring-red-600/20 px-3.5 py-2.5 text-xs font-medium text-red-700">
                    {{ $errorMessage }}
                </div>
                @endif

                <div class="pt-2 flex items-center justify-between gap-3">
                    <button type="button" wire:click="goToStep(3)"
                        class="rounded-lg px-4 py-2.5 text-sm font-semibold text-slate-700 ring-1 ring-inset ring-slate-950/10 hover:bg-slate-50 cursor-pointer">
                        &larr; Back
                    </button>
                    <button type="button" wire:click="publishMedicalStoreWebsite" wire:loading.attr="disabled"
                        class="flex-1 rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white shadow-xs hover:bg-emerald-500 cursor-pointer disabled:opacity-60">
                        <span wire:loading.remove>
                            {{ $publish_immediately ? 'Publish Medical Store Website →' : 'Save Medical Store Draft →'
                            }}
                        </span>
                        <span wire:loading>Saving medical store website...</span>
                    </button>
                </div>
            </div>

            {{-- Step 5: Completed / Published --}}
            @else
            <div class="text-center py-4">
                <div
                    class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-emerald-50 ring-1 ring-emerald-600/20 text-emerald-600 text-xl font-bold mb-4">
                    &#10003;
                </div>
                <h2 class="text-xl font-bold text-slate-950">
                    {{ $isPublished ? 'Medical Store Website is Live!' : 'Medical Store Draft Saved!' }}
                </h2>
                <p class="text-sm text-slate-600 mt-2">
                    Your webpage for <span class="font-semibold text-slate-900">{{ $displayStoreName }}</span> has been
                    configured.
                </p>

                <div class="mt-4 rounded-xl bg-slate-50 ring-1 ring-slate-950/5 p-3.5 text-xs text-slate-700 break-all">
                    <span class="font-semibold text-slate-900">Website URL:</span>
                    <span class="text-emerald-700 font-medium">{{ $publishedUrl ?: ('https://' . $previewSubdomainUrl)
                        }}</span>
                </div>

                <div class="mt-6 flex flex-col sm:flex-row gap-3">
                    <a href="/store"
                        class="flex-1 inline-flex items-center justify-center gap-2 rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white shadow-xs hover:bg-emerald-500 transition">
                        Go to Medical Store Dashboard &rarr;
                    </a>
                </div>
            </div>
            @endif
        </div>

        {{-- Right Column (5 cols): Live Medical Store Webpage Preview --}}
        <div class="lg:col-span-5 bg-white ring-1 ring-slate-950/5 rounded-2xl shadow-sm p-5 sm:p-6 lg:sticky lg:top-5">
            <div class="flex items-center justify-between gap-2 pb-3 mb-4 border-b border-slate-950/5">
                <div>
                    <div class="text-xs font-semibold text-slate-900">Live Medical Store Preview</div>
                    <div class="text-[11px] text-slate-500 truncate">https://{{ $previewSubdomainUrl }}</div>
                </div>
                <span
                    class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium bg-emerald-50 text-emerald-700 ring-1 ring-emerald-600/20">
                    Preview
                </span>
            </div>

            {{-- Mock Medical Store Webpage Card --}}
            <div class="rounded-xl ring-1 ring-slate-950/10 overflow-hidden bg-slate-50/50">
                {{-- Header: Logo if uploaded, otherwise Medical Store Name --}}
                <div class="bg-white p-4 border-b border-slate-950/5 flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3 min-w-0">
                        @if ($logoUrl)
                        <img src="{{ $logoUrl }}" alt="{{ $displayStoreName }}"
                            class="h-10 w-10 rounded-lg object-cover ring-1 ring-slate-950/10 shrink-0">
                        @endif
                        <div class="min-w-0">
                            <div class="text-sm font-bold text-slate-950 truncate">{{ $displayStoreName }}</div>
                            @if (filled($tagline))
                            <div class="text-[11px] text-slate-500 truncate">{{ $tagline }}</div>
                            @endif
                        </div>
                    </div>
                    @if (filled($contact_phone))
                    <span
                        class="shrink-0 inline-flex items-center px-2.5 py-1 rounded-lg bg-emerald-600 text-white text-[11px] font-semibold">
                        +91 {{ $contact_phone }}
                    </span>
                    @endif
                </div>

                {{-- Body Sections --}}
                <div class="p-4 space-y-3 text-xs">
                    <div class="bg-white rounded-lg p-3 ring-1 ring-slate-950/5">
                        <div class="font-semibold text-slate-900 mb-1">About {{ $displayStoreName }}</div>
                        <p class="text-slate-600 leading-relaxed">{{ $about_text ?: 'Medical store overview will appear
                            here.' }}</p>
                    </div>

                    <div class="bg-white rounded-lg p-3 ring-1 ring-slate-950/5 space-y-1.5">
                        <div class="font-semibold text-slate-900">Store Timings &amp; Services</div>
                        <div class="text-slate-600"><span class="text-slate-400">Hours:</span> {{ $opening_hours ?: '—'
                            }}</div>
                        <div class="text-slate-600"><span class="text-slate-400">Services:</span> {{ $services_text ?:
                            '—' }}</div>
                    </div>

                    <div class="grid grid-cols-1 gap-2">
                        @if ($show_license_section)
                        <div
                            class="bg-emerald-50/60 rounded-lg px-3 py-2 ring-1 ring-emerald-600/15 text-emerald-900 flex items-center justify-between">
                            <span class="font-medium">Drug Licence &amp; Premises</span>
                            <span class="text-[11px] font-semibold">Displayed</span>
                        </div>
                        @endif

                        @if ($show_pharmacist_section)
                        <div
                            class="bg-emerald-50/60 rounded-lg px-3 py-2 ring-1 ring-emerald-600/15 text-emerald-900 flex items-center justify-between">
                            <span class="font-medium">Registered Pharmacist Details</span>
                            <span class="text-[11px] font-semibold">Displayed</span>
                        </div>
                        @endif

                        @if ($show_weekly_stock_section)
                        <div
                            class="bg-emerald-50/60 rounded-lg px-3 py-2 ring-1 ring-emerald-600/15 text-emerald-900 flex items-center justify-between">
                            <span class="font-medium">Weekly Medicine Stock</span>
                            <span class="text-[11px] font-semibold">Enabled</span>
                        </div>
                        @endif
                    </div>

                    @if ($enable_counter_qr)
                    <div
                        class="bg-white rounded-lg p-3 ring-1 ring-slate-950/5 flex items-center justify-between gap-2">
                        <div class="min-w-0">
                            <div class="font-semibold text-slate-900 truncate">{{ $qr_label ?: 'Counter QR Code' }}
                            </div>
                            <div class="text-[11px] text-slate-500 truncate">{{ $previewSubdomainUrl }}</div>
                        </div>
                        <span class="px-2 py-1 rounded bg-slate-100 text-slate-700 text-[11px] font-semibold shrink-0">
                            QR Ready
                        </span>
                    </div>
                    @endif
                </div>
            </div>
        </div>

    </div>
</div>
