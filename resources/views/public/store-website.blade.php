<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $seo?->meta_title ?: ($settings?->website_name ?: $store->name) }}</title>
    @if ($seo?->meta_description)
        <meta name="description" content="{{ $seo->meta_description }}">
    @endif
    @if ($seo?->og_title)
        <meta property="og:title" content="{{ $seo->og_title }}">
    @endif
    @if ($seo?->og_description)
        <meta property="og:description" content="{{ $seo->og_description }}">
    @endif
    @if ($settings?->favicon_path)
        <link rel="icon" href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($settings->favicon_path) }}">
    @endif
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @php
        $brandColor = $settings?->primary_color ?: '#059669';
    @endphp
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 antialiased">
    @if ($settings?->maintenance_mode)
        <div class="min-h-screen flex items-center justify-center px-4">
            <div class="max-w-md w-full bg-white rounded-2xl shadow-sm ring-1 ring-slate-950/5 p-8 text-center">
                <div class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-amber-50 text-amber-600 font-bold text-xl mb-4">!</div>
                <h1 class="text-xl font-bold text-slate-950">{{ $settings?->website_name ?: $store->name }}</h1>
                <p class="text-sm text-slate-600 mt-2">Our online portal is currently undergoing scheduled maintenance. Please call us directly for urgent medicine needs.</p>
                @if ($settings?->contact_phone ?: $store->phone)
                    <a href="tel:{{ $settings?->contact_phone ?: $store->phone }}" class="mt-5 inline-flex items-center justify-center rounded-lg px-4 py-2.5 text-sm font-semibold text-white shadow-xs" style="background-color: {{ $brandColor }}">
                        Call {{ $settings?->contact_phone ?: $store->phone }}
                    </a>
                @endif
            </div>
        </div>
    @else
        {{-- Header --}}
        <header class="bg-white border-b border-slate-950/5">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 py-4 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    @if ($settings?->logo_path)
                        <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($settings->logo_path) }}" alt="{{ $settings?->website_name ?: $store->name }}" class="h-10 w-auto rounded-lg object-contain">
                    @else
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center text-white font-bold text-lg shadow-xs" style="background-color: {{ $brandColor }}">
                            +
                        </div>
                    @endif
                    <div>
                        <div class="font-bold text-slate-950 leading-tight">{{ $settings?->website_name ?: $store->name }}</div>
                        @if ($address?->city)
                            <div class="text-xs text-slate-500">{{ $address->city }}, {{ $address->state }}</div>
                        @endif
                    </div>
                </div>

                @if ($settings?->whatsapp_number ?: $settings?->contact_phone ?: $store->phone)
                    <a
                        href="tel:{{ $settings?->contact_phone ?: $store->phone }}"
                        class="inline-flex items-center rounded-lg px-3.5 py-2 text-xs sm:text-sm font-semibold text-white shadow-xs transition"
                        style="background-color: {{ $brandColor }}"
                    >
                        Call Store
                    </a>
                @endif
            </div>
        </header>

        {{-- Hero --}}
        <section class="bg-white border-b border-slate-950/5">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 py-10 sm:py-14">
                <span class="inline-flex items-center rounded-full bg-emerald-50 px-3 py-1 text-xs font-medium text-emerald-700 ring-1 ring-inset ring-emerald-600/20 mb-4">
                    Licensed Retail Pharmacy &bull; Uttar Pradesh
                </span>
                <h1 class="text-2xl sm:text-4xl font-bold tracking-tight text-slate-950">
                    {{ $settings?->website_name ?: $store->name }}
                </h1>
                <p class="mt-3 text-base text-slate-600 max-w-2xl">
                    {{ $settings?->tagline ?: 'Genuine medicines, healthcare essentials, and trusted pharmacist guidance.' }}
                </p>

                <div class="mt-6 flex flex-wrap gap-3">
                    @if ($settings?->whatsapp_number)
                        <a
                            href="https://wa.me/91{{ preg_replace('/\D+/', '', $settings->whatsapp_number) }}"
                            target="_blank"
                            class="inline-flex items-center justify-center rounded-lg px-4 py-2.5 text-sm font-semibold text-white shadow-xs transition"
                            style="background-color: {{ $brandColor }}"
                        >
                            Order on WhatsApp
                        </a>
                    @endif
                    @if ($settings?->contact_phone ?: $store->phone)
                        <a
                            href="tel:{{ $settings?->contact_phone ?: $store->phone }}"
                            class="inline-flex items-center justify-center rounded-lg bg-white px-4 py-2.5 text-sm font-semibold text-slate-900 ring-1 ring-inset ring-slate-950/10 hover:bg-slate-50 transition"
                        >
                            Call: {{ $settings?->contact_phone ?: $store->phone }}
                        </a>
                    @endif
                </div>
            </div>
        </section>

        {{-- Details Grid --}}
        <main class="max-w-5xl mx-auto px-4 sm:px-6 py-10 grid grid-cols-1 md:grid-cols-2 gap-6">
            {{-- Store Location & Contact --}}
            <div class="bg-white rounded-2xl ring-1 ring-slate-950/5 p-6 shadow-xs">
                <h2 class="text-base font-bold text-slate-950 mb-4">Store Address &amp; Contact</h2>
                <div class="space-y-2.5 text-sm text-slate-600">
                    @if ($address)
                        <p>
                            {{ $address->address_line_1 }}<br>
                            {{ $address->city }}, {{ $address->district }}<br>
                            {{ $address->state }} - {{ $address->postal_code }}
                        </p>
                    @else
                        <p class="text-slate-400">Address not updated yet.</p>
                    @endif

                    @if ($settings?->contact_phone ?: $store->phone)
                        <p><span class="font-medium text-slate-900">Phone:</span> {{ $settings?->contact_phone ?: $store->phone }}</p>
                    @endif
                    @if ($settings?->contact_email ?: $store->email)
                        <p><span class="font-medium text-slate-900">Email:</span> {{ $settings?->contact_email ?: $store->email }}</p>
                    @endif
                </div>
            </div>

            {{-- UP Compliance: Drug Licenses & Pharmacist --}}
            <div class="bg-white rounded-2xl ring-1 ring-slate-950/5 p-6 shadow-xs">
                <h2 class="text-base font-bold text-slate-950 mb-4">Compliance &amp; Licensing</h2>
                <div class="space-y-4 text-sm">
                    <div>
                        <div class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1.5">Drug Licenses</div>
                        @forelse ($drugLicenses as $license)
                            <div class="rounded-lg bg-slate-50 p-3 ring-1 ring-slate-950/5 mb-2">
                                <div class="font-semibold text-slate-900">{{ $license->license_number }}</div>
                                <div class="text-xs text-slate-500">
                                    Holder: {{ $license->license_holder_name }}
                                    @if ($license->expires_at)
                                        &bull; Valid till {{ $license->expires_at->format('d M Y') }}
                                    @endif
                                </div>
                            </div>
                        @empty
                            <p class="text-xs text-slate-400">Drug license details will appear here once added.</p>
                        @endforelse
                    </div>

                    <div>
                        <div class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1.5">Registered Pharmacist</div>
                        @forelse ($pharmacists as $pharmacist)
                            <div class="rounded-lg bg-slate-50 p-3 ring-1 ring-slate-950/5 mb-2">
                                <div class="font-semibold text-slate-900">{{ $pharmacist->full_name }}</div>
                                <div class="text-xs text-slate-500">
                                    Reg. No: {{ $pharmacist->registration_number }}
                                    @if ($pharmacist->registration_council)
                                        &bull; {{ $pharmacist->registration_council }}
                                    @endif
                                </div>
                            </div>
                        @empty
                            <p class="text-xs text-slate-400">Pharmacist details will appear here once assigned.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </main>

        @if ($pages->isNotEmpty())
            <section class="max-w-5xl mx-auto px-4 sm:px-6 pb-10 space-y-6">
                @foreach ($pages as $page)
                    <div class="bg-white rounded-2xl ring-1 ring-slate-950/5 p-6 shadow-xs">
                        <h2 class="text-lg font-bold text-slate-950 mb-2">
                            {{ data_get($page->content, 'heading') ?: $page->title }}
                        </h2>
                        <div class="prose prose-sm max-w-none text-slate-600">
                            {!! data_get($page->content, 'body') !!}
                        </div>
                    </div>
                @endforeach
            </section>
        @endif

        <footer class="max-w-5xl mx-auto px-4 sm:px-6 py-6 text-center text-xs text-slate-400">
            &copy; {{ date('Y') }} {{ $settings?->website_name ?: $store->name }} &bull; Powered by {{ config('app.name') }}
        </footer>
    @endif
</body>
</html>
