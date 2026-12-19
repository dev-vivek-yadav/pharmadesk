<?php

use App\Services\StoreWebsiteSetupService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

new #[Layout('layouts.store-full')] #[Title('Medical Store Website Setup')] class extends Component
{
    use WithFileUploads;

    public int $step = 1; // 1: Store & Logo | 2: Drug Licence | 3: Pharmacists | 4: Domain & Content | 5: Live Status

    // Step 1: Medical Store Identity & Optional Logo
    public string $website_name = '';
    public string $tagline = '';
    public $logo_file = null;
    public ?string $existing_logo_path = null;
    public string $theme = 'medical-clean';
    public string $primary_color = '#059669';
    public string $contact_phone = '';
    public string $whatsapp_number = '';
    public string $contact_email = '';

    // Step 2: Drug Licence (UP Govt)
    public string $license_type = 'Form 20 & 21 (Retail)';
    public string $license_number = '';
    public string $license_holder_name = '';
    public string $issuing_authority = 'Food Safety & Drug Administration (FSDA), Uttar Pradesh';
    public string $license_issued_at = '';
    public string $license_expires_at = '';

    // Step 3: Pharmacists (Optional, Multiple Allowed)
    public array $pharmacists = [];

    // Step 3: Subdomain / Custom Domain, Counter QR & Store Webpage Content
    public string $subdomain_slug = '';
    public string $base_domain = 'aushadhisaas.com';
    public string $custom_domain = '';
    public bool $enable_counter_qr = true;
    public string $qr_label = 'Scan for Medical Store Info';
    public string $about_text = '';
    public string $services_text = '';
    public string $opening_hours = 'Mon - Sat: 9:00 AM - 9:30 PM';
    public array $weekly_hours = [];
    public bool $show_license_section = true;
    public bool $show_pharmacist_section = true;
    public bool $show_weekly_stock_section = true;

    // Step 4: SEO & Publish Settings
    public string $meta_title = '';
    public string $meta_description = '';
    public bool $robots_index = true;
    public bool $publish_immediately = true;

    // Preview & Status
    public string $previewMode = 'desktop'; // desktop | mobile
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
        $this->existing_logo_path = $draft['logo_path'] ?? null;
        $this->theme = (string) ($draft['theme'] ?? 'medical-clean');
        $this->primary_color = (string) ($draft['primary_color'] ?? '#059669');

        $this->contact_phone = preg_replace('/\D+/', '', (string) ($draft['contact_phone'] ?? $activeStore->phone ?? $user->phone ?? ''));
        $this->whatsapp_number = preg_replace('/\D+/', '', (string) ($draft['whatsapp_number'] ?? $this->contact_phone));
        $this->contact_email = (string) ($draft['contact_email'] ?? $activeStore->email ?? $user->email ?? '');

        // Step 2: Drug Licence
        $this->license_type = (string) ($draft['license_type'] ?? 'Form 20 & 21 (Retail)');
        $this->license_number = (string) ($draft['license_number'] ?? '');
        $this->license_holder_name = (string) ($draft['license_holder_name'] ?? ($user->name ?? ''));
        $this->issuing_authority = (string) ($draft['issuing_authority'] ?? 'Food Safety & Drug Administration (FSDA), Uttar Pradesh');
        $this->license_issued_at = (string) ($draft['license_issued_at'] ?? '');
        $this->license_expires_at = (string) ($draft['license_expires_at'] ?? '');

        // Step 3: Pharmacists (multiple)
        $this->pharmacists = is_array($draft['pharmacists'] ?? null) && count($draft['pharmacists']) > 0
            ? $draft['pharmacists']
            : [[
                'name' => '',
                'reg_no' => '',
                'council' => 'Uttar Pradesh State Pharmacy Council',
                'valid_until' => '',
                'phone' => '',
            ]];

        // Domain & Content
        $slugSource = $draft['subdomain_slug'] ?? $activeStore->slug ?? $defaultStoreName;
        $this->subdomain_slug = Str::slug((string) $slugSource) ?: 'medical-store';
        $this->custom_domain = (string) ($draft['custom_domain'] ?? '');
        $this->enable_counter_qr = (bool) ($draft['enable_counter_qr'] ?? true);
        $this->qr_label = (string) ($draft['qr_label'] ?? ($this->website_name . ' — Counter QR'));

        $this->about_text = (string) ($draft['about_text'] ?? "{$this->website_name} is a licensed retail medical store committed to providing genuine medicines, clear guidance, and reliable customer care.");
        $this->services_text = (string) ($draft['services_text'] ?? "Retail Medicines, Prescription Assistance, Weekly Stock Updates, Health Essentials");
        $this->opening_hours = (string) ($draft['opening_hours'] ?? 'Mon - Sat: 9:00 AM - 9:30 PM');
        $defaultWeekly = [
            'Monday' => ['open' => '09:00', 'close' => '21:30', 'closed' => false],
            'Tuesday' => ['open' => '09:00', 'close' => '21:30', 'closed' => false],
            'Wednesday' => ['open' => '09:00', 'close' => '21:30', 'closed' => false],
            'Thursday' => ['open' => '09:00', 'close' => '21:30', 'closed' => false],
            'Friday' => ['open' => '09:00', 'close' => '21:30', 'closed' => false],
            'Saturday' => ['open' => '09:00', 'close' => '21:30', 'closed' => false],
            'Sunday' => ['open' => '10:00', 'close' => '14:00', 'closed' => true],
        ];
        $this->weekly_hours = is_array($draft['weekly_hours'] ?? null) && count($draft['weekly_hours']) === 7
            ? $draft['weekly_hours']
            : $defaultWeekly;

        $this->show_license_section = (bool) ($draft['show_license_section'] ?? true);
        $this->show_pharmacist_section = (bool) ($draft['show_pharmacist_section'] ?? true);
        $this->show_weekly_stock_section = (bool) ($draft['show_weekly_stock_section'] ?? true);

        // SEO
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

    public function updatedWeeklyHours($value, string $key): void
    {
        // When Monday's open/close/closed changes, auto-fill Tue-Sat (and Sun if not closed)
        if (str_starts_with($key, 'Monday.')) {
            $field = substr($key, strlen('Monday.'));
            foreach (['Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'] as $day) {
                if (isset($this->weekly_hours[$day])) {
                    $this->weekly_hours[$day][$field] = $value;
                }
            }
        }

        $this->syncOpeningHoursSummary();
    }

    public function copyMondayToAll(): void
    {
        $mon = $this->weekly_hours['Monday'] ?? ['open' => '09:00', 'close' => '21:30', 'closed' => false];
        foreach (array_keys($this->weekly_hours) as $day) {
            $this->weekly_hours[$day] = $mon;
        }
        $this->syncOpeningHoursSummary();
    }

    protected function syncOpeningHoursSummary(): void
    {
        $parts = [];
        foreach ($this->weekly_hours as $day => $hours) {
            $short = substr($day, 0, 3);
            $parts[] = ! empty($hours['closed'])
                ? "{$short}: Closed"
                : "{$short}: {$hours['open']} - {$hours['close']}";
        }
        $this->opening_hours = implode(' | ', $parts);
    }

    public function addPharmacist(): void
    {
        $this->pharmacists[] = [
            'name' => '',
            'reg_no' => '',
            'council' => 'Uttar Pradesh State Pharmacy Council',
            'valid_until' => '',
            'phone' => '',
        ];
    }

    public function removePharmacist(int $index): void
    {
        if (count($this->pharmacists) <= 1) {
            $this->pharmacists = [[
                'name' => '',
                'reg_no' => '',
                'council' => 'Uttar Pradesh State Pharmacy Council',
                'valid_until' => '',
                'phone' => '',
            ]];
            return;
        }

        unset($this->pharmacists[$index]);
        $this->pharmacists = array_values($this->pharmacists);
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
            'license_type' => $this->license_type,
            'license_number' => $this->license_number,
            'license_holder_name' => $this->license_holder_name,
            'issuing_authority' => $this->issuing_authority,
            'license_issued_at' => $this->license_issued_at,
            'license_expires_at' => $this->license_expires_at,
            'pharmacists' => $this->pharmacists,
            'subdomain_slug' => $this->subdomain_slug,
            'base_domain' => $this->base_domain,
            'custom_domain' => $this->custom_domain,
            'enable_counter_qr' => $this->enable_counter_qr,
            'qr_label' => $this->qr_label,
            'about_text' => $this->about_text,
            'services_text' => $this->services_text,
            'opening_hours' => $this->opening_hours,
            'weekly_hours' => $this->weekly_hours,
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
            $this->validate([
                'license_type' => ['required', 'string', 'max:100'],
                'license_number' => ['nullable', 'string', 'max:100'],
                'license_holder_name' => ['nullable', 'string', 'max:150'],
                'issuing_authority' => ['required', 'string', 'max:200'],
                'license_issued_at' => ['nullable', 'date'],
                'license_expires_at' => ['nullable', 'date'],
            ]);
        } elseif ($this->step === 3) {
            // Optional: user can skip or add 1+ pharmacists
            foreach ($this->pharmacists as $i => $p) {
                $this->pharmacists[$i]['phone'] = preg_replace('/\D+/', '', (string) ($p['phone'] ?? ''));
            }
        } elseif ($this->step === 4) {
            $this->subdomain_slug = Str::slug($this->subdomain_slug);

            $this->validate([
                'subdomain_slug' => ['required', 'string', 'min:2', 'max:100', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/'],
                'custom_domain' => ['nullable', 'string', 'max:255'],
                'enable_counter_qr' => ['boolean'],
                'qr_label' => ['nullable', 'string', 'max:150'],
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
        }

        $this->step = min(5, $this->step + 1);
        $websiteSetupService->saveDraft($user, $this->step, $this->payload());
    }

    public function skipStep(StoreWebsiteSetupService $websiteSetupService): void
    {
        $user = Auth::user();
        if (! $user) {
            $this->redirectRoute('store.login', navigate: true);
            return;
        }
        $this->resetErrorBag();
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

        $this->subdomain_slug = Str::slug($this->subdomain_slug);
        $this->validate([
            'subdomain_slug' => ['required', 'string', 'min:2', 'max:100', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/'],
            'custom_domain' => ['nullable', 'string', 'max:255'],
            'enable_counter_qr' => ['boolean'],
            'qr_label' => ['nullable', 'string', 'max:150'],
            'about_text' => ['required', 'string', 'min:10', 'max:2000'],
            'services_text' => ['required', 'string', 'min:3', 'max:1000'],
            'opening_hours' => ['required', 'string', 'min:3', 'max:200'],
            'show_license_section' => ['boolean'],
            'show_pharmacist_section' => ['boolean'],
            'show_weekly_stock_section' => ['boolean'],
        ]);

        // Auto-fill SEO in backend
        $this->meta_title = trim($this->website_name) !== ''
            ? trim($this->website_name) . ' | Medical Store & Pharmacy'
            : 'Medical Store & Pharmacy';
        $this->meta_description = Str::limit(trim($this->about_text), 155);
        $this->robots_index = true;
        $this->publish_immediately = true;

        try {
            $result = $websiteSetupService->saveAndPublish($user, $this->payload(), true);
            $this->publishedUrl = $result['url'] ?? ("https://{$this->subdomain_slug}.{$this->base_domain}");
            $this->isPublished = (bool) ($result['published'] ?? true);
            $this->step = 5;
        } catch (\Throwable $e) {
            report($e);
            $this->errorMessage = 'Could not save or publish your medical store website. Please try again.';
        }
    }
};
?>

<div class="w-full max-w-4xl mx-auto px-3 sm:px-6 py-4">
    @php
        $steps = [
            1 => 'Store & Logo',
            2 => 'Drug Licence',
            3 => 'Pharmacists',
            4 => 'Domain & Content',
            5 => 'Live Status',
        ];
        $displayStoreName = trim($website_name) !== '' ? trim($website_name) : 'Medical Store';
        $previewSubdomainUrl = ($subdomain_slug ?: 'medical-store') . '.' . $base_domain;
        $logoUrl = $logo_file
            ? $logo_file->temporaryUrl()
            : ($existing_logo_path ? Storage::url($existing_logo_path) : null);
        $servicesList = array_filter(array_map('trim', explode(',', $services_text)));
        $filledPharmacists = array_values(array_filter($pharmacists, fn ($p) => trim((string) ($p['name'] ?? '')) !== '' || trim((string) ($p['reg_no'] ?? '')) !== ''));
    @endphp

    {{-- Top Progress Card --}}
    <div class="bg-white ring-1 ring-slate-950/5 rounded-2xl shadow-sm p-4 sm:p-6 mb-5">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 text-xs font-medium text-slate-500 mb-2.5">
            <div class="flex items-center gap-2">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-md bg-emerald-50 text-emerald-700 font-semibold ring-1 ring-emerald-600/20">
                    UP Medical Store Website Builder
                </span>
                <span>Step {{ $step }} of 5 &bull; <strong class="text-slate-800">{{ $steps[$step] }}</strong></span>
            </div>
            <div class="flex items-center gap-3">
                <span>{{ (int) round(($step / 5) * 100) }}% Complete</span>
                <a href="{{ url('/store') }}" class="text-emerald-700 hover:text-emerald-800 font-semibold underline-offset-2 hover:underline">
                    Back to Dashboard
                </a>
            </div>
        </div>

        <div class="w-full h-1.5 bg-slate-100 rounded-full overflow-hidden mb-3">
            <div class="h-full bg-emerald-600 rounded-full transition-all duration-300"
                 style="width: {{ (int) round(($step / 5) * 100) }}%"></div>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-5 gap-2 text-[11px]">
            @foreach ($steps as $num => $label)
                <button type="button"
                        @if ($num < $step && $step < 5) wire:click="goToStep({{ $num }})" @endif
                        class="truncate text-left py-1.5 px-2.5 rounded-lg transition {{ $step === $num ? 'bg-emerald-50 text-emerald-700 font-semibold ring-1 ring-emerald-600/20' : ($num < $step ? 'text-slate-700 hover:bg-slate-50 cursor-pointer' : 'text-slate-400 cursor-default') }}">
                    {{ $num }}. {{ $label }}
                </button>
            @endforeach
        </div>
    </div>

    @if ($errorMessage)
        <div class="mb-4 rounded-xl bg-red-50 border border-red-200 p-3.5 text-sm text-red-700">
            {{ $errorMessage }}
        </div>
    @endif

    {{-- Full-Width Form Wizard --}}
    <div class="w-full">

        {{-- Form Wizard Card --}}
        <div class="bg-white ring-1 ring-slate-950/5 rounded-2xl shadow-sm p-6 sm:p-8">
            @if ($step === 1)
                <div class="mb-5">
                    <h2 class="text-lg font-bold text-slate-900">1. Store Identity &amp; Branding</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Set your medical store name, logo, theme color, and customer contact numbers.</p>
                </div>

                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Medical Store Name *</label>
                        <input type="text" wire:model.live.debounce.300ms="website_name"
                               class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20 transition"
                               placeholder="e.g. Yadav Medical Store">
                        @error('website_name') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Tagline</label>
                        <input type="text" wire:model.live.debounce.300ms="tagline"
                               class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20 transition"
                               placeholder="Trusted Local Medical Store & Pharmacy Services">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Theme</label>
                            <select wire:model.live="theme" class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20 transition">
                                <option value="medical-clean">Medical Clean (Recommended)</option>
                                <option value="pharmacy-modern">Pharmacy Modern</option>
                                <option value="classic-care">Classic Care</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Brand Color</label>
                            <div class="flex items-center gap-2.5 rounded-lg border border-slate-300 bg-white px-3 py-1.5 shadow-sm">
                                <input type="color" wire:model.live="primary_color" class="h-7 w-10 rounded border-0 cursor-pointer bg-transparent">
                                <span class="text-xs font-mono text-slate-600">{{ $primary_color }}</span>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Store Logo (Optional)</label>
                        <input type="file" wire:model="logo_file" accept="image/*"
                               class="block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs text-slate-600 shadow-sm file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100">
                        @error('logo_file') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Contact Phone *</label>
                            <input type="text" wire:model.live.debounce.300ms="contact_phone"
                                   class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20 transition"
                                   placeholder="9876543210">
                            @error('contact_phone') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">WhatsApp Number</label>
                            <input type="text" wire:model.live.debounce.300ms="whatsapp_number"
                                   class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20 transition"
                                   placeholder="9876543210">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Contact Email</label>
                        <input type="email" wire:model.live.debounce.300ms="contact_email"
                               class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20 transition"
                               placeholder="store@example.com">
                    </div>
                </div>

            @elseif ($step === 2)
                <div class="mb-5">
                    <h2 class="text-lg font-bold text-slate-900">2. UP Govt. Drug Licence Details</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Aligned with Uttar Pradesh FSDA norms. You can fill this now or skip and update later.</p>
                </div>

                <div class="space-y-4">
                    <div class="rounded-xl bg-emerald-50/60 border border-emerald-200/70 p-3 text-xs text-emerald-800">
                        Displaying your valid Drug Licence (Form 20/21) builds customer trust and meets UP retail pharmacy transparency standards.
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Licence Type</label>
                            <select wire:model.live="license_type" class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20 transition">
                                <option value="Form 20 & 21 (Retail)">Form 20 &amp; 21 (Retail)</option>
                                <option value="Form 20B & 21B (Wholesale)">Form 20B &amp; 21B (Wholesale)</option>
                                <option value="Form 20, 21 & 20B, 21B">Both Retail &amp; Wholesale</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Drug Licence Number</label>
                            <input type="text" wire:model.live.debounce.300ms="license_number"
                                   class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20 transition"
                                   placeholder="e.g. UP-LKO-20-123456">
                            @error('license_number') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Licence Holder Name</label>
                            <input type="text" wire:model.live.debounce.300ms="license_holder_name"
                                   class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20 transition"
                                   placeholder="Proprietor / Partner Name">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Issuing Authority</label>
                            <input type="text" wire:model.live.debounce.300ms="issuing_authority"
                                   class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20 transition">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Licence Issued Date</label>
                            <input type="date" wire:model.live="license_issued_at"
                                   class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20 transition">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Licence Valid Until</label>
                            <input type="date" wire:model.live="license_expires_at"
                                   class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20 transition">
                        </div>
                    </div>
                </div>

            @elseif ($step === 3)
                <div class="mb-5 flex items-start justify-between gap-3">
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">3. Appointed Pharmacists</h2>
                        <p class="text-xs text-slate-500 mt-0.5">Add 1 or more registered pharmacists, or skip this step if you want to add later.</p>
                    </div>
                    <button type="button" wire:click="addPharmacist"
                            class="shrink-0 rounded-lg bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-600/20 hover:bg-emerald-100">
                        + Add Pharmacist
                    </button>
                </div>

                <div class="space-y-4">
                    @foreach ($pharmacists as $idx => $pharmacist)
                        <div class="rounded-xl border border-slate-200 bg-slate-50/60 p-4 space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold text-slate-700">Pharmacist #{{ $idx + 1 }}</span>
                                @if (count($pharmacists) > 1)
                                    <button type="button" wire:click="removePharmacist({{ $idx }})"
                                            class="text-xs font-semibold text-red-600 hover:text-red-700">
                                        Remove
                                    </button>
                                @endif
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Full Name</label>
                                    <input type="text" wire:model.live.debounce.300ms="pharmacists.{{ $idx }}.name"
                                           class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20 transition"
                                           placeholder="e.g. Rajesh Kumar Verma">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Registration No.</label>
                                    <input type="text" wire:model.live.debounce.300ms="pharmacists.{{ $idx }}.reg_no"
                                           class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20 transition"
                                           placeholder="e.g. UPPC-45678">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Pharmacy Council</label>
                                    <input type="text" wire:model.live.debounce.300ms="pharmacists.{{ $idx }}.council"
                                           class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-900 shadow-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20 transition">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Valid Until</label>
                                    <input type="date" wire:model.live="pharmacists.{{ $idx }}.valid_until"
                                           class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-900 shadow-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20 transition">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Phone (Optional)</label>
                                    <input type="text" wire:model.live.debounce.300ms="pharmacists.{{ $idx }}.phone"
                                           class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20 transition"
                                           placeholder="9876543210">
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

            @elseif ($step === 4)
                <div class="mb-5">
                    <h2 class="text-lg font-bold text-slate-900">4. Domain, Counter QR &amp; Webpage Content</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Choose your free subdomain, enable counter QR, and customize your store webpage.</p>
                </div>

                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Store Subdomain *</label>
                        <div class="flex rounded-lg shadow-sm">
                            <input type="text" wire:model.live.debounce.300ms="subdomain_slug"
                                   class="flex-1 rounded-l-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20 transition">
                            <span class="inline-flex items-center px-3 rounded-r-lg border border-l-0 border-slate-300 bg-slate-50 text-slate-500 text-xs font-medium">
                                .{{ $base_domain }}
                            </span>
                        </div>
                        @error('subdomain_slug') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Custom Domain (Optional)</label>
                        <input type="text" wire:model.live.debounce.300ms="custom_domain"
                               class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20 transition"
                               placeholder="e.g. yadavmedical.in">
                    </div>

                    <div class="rounded-xl border border-slate-200 bg-slate-50/50 p-3.5 space-y-3">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-xs font-semibold text-slate-800">Enable Counter QR Code</p>
                                <p class="text-[11px] text-slate-500">Customers can scan at your counter to open your website.</p>
                            </div>
                            <input type="checkbox" wire:model.live="enable_counter_qr" class="h-4 w-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-600">
                        </div>
                        @if ($enable_counter_qr)
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Counter QR Label</label>
                                <input type="text" wire:model.live.debounce.300ms="qr_label"
                                       class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs text-slate-900 shadow-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20 transition"
                                       placeholder="Scan for Medical Store Info">
                            </div>
                        @endif
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">About Your Medical Store *</label>
                        <textarea wire:model.live.debounce.300ms="about_text" rows="3"
                                  class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20 transition"></textarea>
                        @error('about_text') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Services (comma-separated) *</label>
                        <input type="text" wire:model.live.debounce.300ms="services_text"
                               class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20 transition">
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700">Opening Hours (7 Days) *</label>
                                <p class="text-[11px] text-slate-500">Fill Monday and Tue–Sat auto-fills automatically.</p>
                            </div>
                            <button type="button" wire:click="copyMondayToAll"
                                    class="rounded-lg bg-emerald-50 px-2.5 py-1 text-[11px] font-semibold text-emerald-700 ring-1 ring-emerald-600/20 hover:bg-emerald-100">
                                Copy Monday to All
                            </button>
                        </div>

                        <div class="rounded-xl border border-slate-200 bg-slate-50/50 divide-y divide-slate-200/70">
                            @foreach ($weekly_hours as $day => $hours)
                                <div class="flex flex-wrap sm:flex-nowrap items-center justify-between gap-2 px-3 py-2">
                                    <span class="w-24 text-xs font-semibold text-slate-700">{{ $day }}</span>

                                    <div class="flex items-center gap-2 flex-1">
                                        <input type="time" wire:model.live="weekly_hours.{{ $day }}.open"
                                               @disabled(! empty($hours['closed']))
                                               class="rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs text-slate-900 shadow-sm disabled:bg-slate-100 disabled:text-slate-400 focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20">
                                        <span class="text-xs text-slate-400">to</span>
                                        <input type="time" wire:model.live="weekly_hours.{{ $day }}.close"
                                               @disabled(! empty($hours['closed']))
                                               class="rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs text-slate-900 shadow-sm disabled:bg-slate-100 disabled:text-slate-400 focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20">
                                    </div>

                                    <label class="inline-flex items-center gap-1.5 text-xs text-slate-600 cursor-pointer shrink-0">
                                        <input type="checkbox" wire:model.live="weekly_hours.{{ $day }}.closed"
                                               class="h-3.5 w-3.5 rounded border-slate-300 text-red-600 focus:ring-red-500">
                                        <span>Closed</span>
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2 pt-1">
                        <label class="flex items-center gap-2 text-xs text-slate-700 bg-slate-50 p-2.5 rounded-xl border border-slate-200 cursor-pointer">
                            <input type="checkbox" wire:model.live="show_license_section" class="rounded text-emerald-600">
                            <span>Show Licence</span>
                        </label>
                        <label class="flex items-center gap-2 text-xs text-slate-700 bg-slate-50 p-2.5 rounded-xl border border-slate-200 cursor-pointer">
                            <input type="checkbox" wire:model.live="show_pharmacist_section" class="rounded text-emerald-600">
                            <span>Show Pharmacist</span>
                        </label>
                        <label class="flex items-center gap-2 text-xs text-slate-700 bg-slate-50 p-2.5 rounded-xl border border-slate-200 cursor-pointer">
                            <input type="checkbox" wire:model.live="show_weekly_stock_section" class="rounded text-emerald-600">
                            <span>Show Stock Info</span>
                        </label>
                    </div>
                </div>

            @elseif ($step === 5)
                <div class="text-center py-6 space-y-4">
                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-emerald-100 text-emerald-600">
                        <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                        </svg>
                    </div>
                    <h2 class="text-xl font-bold text-slate-900">
                        {{ $isPublished ? 'Your Medical Store Website is Live!' : 'Website Saved as Draft' }}
                    </h2>
                    <p class="text-sm text-slate-600 max-w-md mx-auto">
                        All store details, UP Govt. Drug Licence &amp; Pharmacist compliance records, and SEO settings have been saved.
                    </p>
                    <div class="rounded-xl bg-slate-50 border border-slate-200 p-3 text-xs font-mono text-slate-700">
                        {{ $publishedUrl ?? ('https://' . $previewSubdomainUrl) }}
                    </div>
                    <div class="flex flex-wrap justify-center gap-3 pt-2">
                        <button type="button" wire:click="goToStep(1)"
                                class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                            Edit Details
                        </button>
                        <a href="{{ url('/store') }}"
                           class="rounded-xl bg-emerald-600 px-5 py-2.5 text-xs font-semibold text-white hover:bg-emerald-700">
                            Go to Dashboard
                        </a>
                    </div>
                </div>
            @endif

            {{-- Wizard Footer Navigation --}}
            @if ($step < 5)
                <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between gap-3">
                    @if ($step > 1)
                        <button type="button" wire:click="goToStep({{ $step - 1 }})"
                                class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                            &larr; Previous
                        </button>
                    @else
                        <span></span>
                    @endif

                    <div class="flex items-center gap-2.5">
                        @if (in_array($step, [2, 3]))
                            <button type="button" wire:click="skipStep"
                                    class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                                Skip for now
                            </button>
                        @endif

                        @if ($step < 4)
                            <button type="button" wire:click="nextStep"
                                    class="rounded-xl bg-emerald-600 px-5 py-2.5 text-xs font-semibold text-white shadow-sm hover:bg-emerald-700">
                                Save &amp; Continue &rarr;
                            </button>
                        @else
                            <button type="button" wire:click="publishMedicalStoreWebsite"
                                    class="rounded-xl bg-emerald-600 px-6 py-2.5 text-xs font-bold text-white shadow-sm hover:bg-emerald-700">
                                Publish Website Now
                            </button>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
