<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $seo->meta_title ?? ($settings->website_name ?? $store->name) . ' | Medical Store' }}</title>
    <meta name="description" content="{{ $seo->meta_description ?? ($config['about_text'] ?? $settings->tagline ?? 'Licensed Retail Medical Store') }}">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-900 antialiased">
    @php
        $storeName = $settings->website_name ?? $store->name;
        $primaryColor = $settings->primary_color ?? '#059669';
        $phone = $settings->contact_phone ?? $store->phone;
        $whatsapp = $settings->whatsapp_number ?? $phone;
        $email = $settings->contact_email ?? $store->email;
        $aboutText = $config['about_text'] ?? ($storeName . ' is a licensed retail medical store committed to providing genuine medicines and reliable care.');
        $services = array_filter(array_map('trim', explode(',', $config['services_text'] ?? 'Retail Medicines, Prescription Assistance, Health Essentials')));
        $weeklyHours = $config['weekly_hours'] ?? null;
        $googleMapsUrl = $config['google_maps_url'] ?? null;
        $googleReviewUrl = $config['google_review_url'] ?? null;
        $showLicense = $config['show_license_section'] ?? true;
        $showPharmacist = $config['show_pharmacist_section'] ?? true;
    @endphp

    {{-- Top Navigation --}}
    <header class="bg-white border-b border-slate-200 sticky top-0 z-30">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3 min-w-0">
                @if (! empty($settings->logo_path))
                    <img src="{{ Storage::url($settings->logo_path) }}" alt="{{ $storeName }}" class="h-10 w-10 rounded-xl object-cover border border-slate-200">
                @else
                    <div class="h-10 w-10 rounded-xl flex items-center justify-center text-white font-bold text-lg shrink-0" style="background-color: {{ $primaryColor }};">
                        {{ strtoupper(substr($storeName, 0, 1)) }}
                    </div>
                @endif
                <span class="font-bold text-slate-900 truncate">{{ $storeName }}</span>
            </div>

            <nav class="hidden md:flex items-center gap-6 text-sm font-medium text-slate-600">
                <a href="#home" class="hover:text-emerald-700">Home</a>
                <a href="#about" class="hover:text-emerald-700">About &amp; Services</a>
                <a href="#compliance" class="hover:text-emerald-700">UP Govt. Compliance</a>
                <a href="#timings" class="hover:text-emerald-700">Timings</a>
                <a href="#contact" class="hover:text-emerald-700">Contact</a>
            </nav>

            @if ($phone)
                <a href="tel:{{ $phone }}" class="rounded-xl px-4 py-2 text-xs font-bold text-white shadow-sm shrink-0" style="background-color: {{ $primaryColor }};">
                    Call Now
                </a>
            @endif
        </div>
    </header>

    {{-- Hero Section --}}
    <section id="home" class="text-white py-12 sm:py-16" style="background: linear-gradient(135deg, {{ $primaryColor }} 0%, #0f766e 100%);">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 flex flex-col md:flex-row md:items-center md:justify-between gap-8">
            <div class="max-w-2xl space-y-4">
                <span class="inline-flex items-center gap-2 rounded-full bg-white/15 px-3 py-1 text-xs font-semibold uppercase tracking-wider">
                    Licensed Medical Store &bull; Uttar Pradesh
                </span>
                <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight">{{ $storeName }}</h1>
                <p class="text-base sm:text-lg text-white/90">{{ $settings?->tagline ?: 'Trusted Local Medical Store & Pharmacy Services' }}</p>
                <div class="flex flex-wrap gap-3 pt-2">
                    @if ($phone)
                        <a href="tel:{{ $phone }}" class="rounded-xl bg-white px-5 py-2.5 text-sm font-bold text-slate-900 shadow-sm hover:bg-slate-100">
                            Call: {{ $phone }}
                        </a>
                    @endif
                    @if ($whatsapp)
                        <a href="https://wa.me/91{{ preg_replace('/\D+/', '', $whatsapp) }}" target="_blank" rel="noopener noreferrer"
                           class="rounded-xl bg-white/15 border border-white/30 px-5 py-2.5 text-sm font-semibold text-white hover:bg-white/25">
                            WhatsApp Us
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <main class="max-w-6xl mx-auto px-4 sm:px-6 py-10 space-y-10">
        {{-- About & Services --}}
        <section id="about" class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white rounded-2xl p-6 ring-1 ring-slate-200/80 shadow-sm space-y-3">
                <h2 class="text-lg font-bold text-slate-900">About Our Medical Store</h2>
                <p class="text-sm text-slate-600 leading-relaxed">{{ $aboutText }}</p>
            </div>

            <div class="bg-white rounded-2xl p-6 ring-1 ring-slate-200/80 shadow-sm space-y-3">
                <h2 class="text-lg font-bold text-slate-900">Our Services</h2>
                <div class="flex flex-wrap gap-2">
                    @foreach ($services as $service)
                        <span class="inline-flex items-center rounded-lg bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-600/20">
                            {{ $service }}
                        </span>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- UP Govt Compliance: Drug Licence & Pharmacists --}}
        @if ($showLicense || $showPharmacist)
            <section id="compliance" class="bg-white rounded-2xl p-6 ring-1 ring-slate-200/80 shadow-sm space-y-5">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">UP Govt. Compliance &amp; Credentials</h2>
                        <p class="text-xs text-slate-500">Mandatory Drug Licence &amp; Registered Pharmacist disclosure</p>
                    </div>
                    <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-600/20">
                        FSDA UP Compliant
                    </span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @if ($showLicense)
                        <div class="rounded-xl bg-slate-50 p-4 border border-slate-200/70 space-y-1.5">
                            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500">Drug Licence Details</h3>
                            @forelse ($drugLicenses as $license)
                                <p class="text-sm font-bold text-slate-900">{{ $license->license_type }}</p>
                                <p class="text-xs text-slate-700">Licence No: <span class="font-mono font-semibold">{{ $license->license_number }}</span></p>
                                <p class="text-xs text-slate-600">Holder: {{ $license->license_holder_name }}</p>
                                <p class="text-xs text-slate-500">{{ $license->issuing_authority }}</p>
                            @empty
                                <p class="text-xs text-slate-500">Drug licence details will be updated soon.</p>
                            @endforelse
                        </div>
                    @endif

                    @if ($showPharmacist)
                        <div class="rounded-xl bg-slate-50 p-4 border border-slate-200/70 space-y-2">
                            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500">Appointed Pharmacist(s)</h3>
                            @forelse ($pharmacists as $pharmacist)
                                <div class="border-b border-slate-200/60 last:border-0 pb-2 last:pb-0">
                                    <p class="text-sm font-bold text-slate-900">{{ $pharmacist->full_name }}</p>
                                    <p class="text-xs text-slate-700">Reg. No: <span class="font-mono font-semibold">{{ $pharmacist->registration_number }}</span></p>
                                    <p class="text-xs text-slate-500">{{ $pharmacist->registration_council }}</p>
                                </div>
                            @empty
                                <p class="text-xs text-slate-500">Pharmacist details will be updated soon.</p>
                            @endforelse
                        </div>
                    @endif
                </div>
            </section>
        @endif

        {{-- 7-Day Opening Hours & Contact / Google Reviews --}}
        <section id="timings" class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white rounded-2xl p-6 ring-1 ring-slate-200/80 shadow-sm space-y-3">
                <h2 class="text-lg font-bold text-slate-900">Opening Hours</h2>
                @if (is_array($weeklyHours) && count($weeklyHours) > 0)
                    <div class="divide-y divide-slate-100 text-sm">
                        @foreach ($weeklyHours as $day => $hours)
                            <div class="py-2 flex items-center justify-between">
                                <span class="font-medium text-slate-700">{{ $day }}</span>
                                <span class="{{ ! empty($hours['closed']) ? 'text-red-600 font-semibold' : 'text-slate-600' }}">
                                    {{ ! empty($hours['closed']) ? 'Closed' : (($hours['open'] ?? '09:00') . ' - ' . ($hours['close'] ?? '21:30')) }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-slate-600">{{ $config['opening_hours'] ?? 'Mon - Sat: 9:00 AM - 9:30 PM' }}</p>
                @endif
            </div>

            <div id="contact" class="bg-white rounded-2xl p-6 ring-1 ring-slate-200/80 shadow-sm space-y-4">
                <h2 class="text-lg font-bold text-slate-900">Location &amp; Contact</h2>
                @if ($address)
                    <p class="text-sm text-slate-600">
                        {{ $address->address_line_1 }}, {{ $address->city }}, {{ $address->state }} - {{ $address->postal_code }}
                    </p>
                @endif
                <div class="space-y-1 text-sm text-slate-700">
                    @if ($phone) <p><strong>Phone:</strong> {{ $phone }}</p> @endif
                    @if ($email) <p><strong>Email:</strong> {{ $email }}</p> @endif
                </div>

                <div class="flex flex-wrap gap-3 pt-2">
                    @if ($googleMapsUrl)
                        <a href="{{ $googleMapsUrl }}" target="_blank" rel="noopener noreferrer"
                           class="rounded-xl bg-slate-900 px-4 py-2 text-xs font-semibold text-white hover:bg-slate-800">
                            Open in Google Maps
                        </a>
                    @endif
                    @if ($googleReviewUrl)
                        <a href="{{ $googleReviewUrl }}" target="_blank" rel="noopener noreferrer"
                           class="rounded-xl bg-amber-500 px-4 py-2 text-xs font-semibold text-white hover:bg-amber-600">
                            Review Us on Google
                        </a>
                    @endif
                </div>
            </div>
        </section>
    </main>

    <footer class="bg-white border-t border-slate-200 py-6 text-center text-xs text-slate-500">
        &copy; {{ date('Y') }} {{ $storeName }}. Powered by RxDesk Pharmacy SaaS.
    </footer>
</body>
</html>
