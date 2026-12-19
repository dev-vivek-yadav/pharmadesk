<?php

namespace App\Filament\Widgets;

use Filament\Facades\Filament;
use Filament\Widgets\Widget;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StorefrontPreviewWidget extends Widget
{
    protected string $view = 'filament.widgets.storefront-preview-widget';

    protected int | string | array $columnSpan = 'full';

    protected static ?int $sort = 20;

    public function getViewData(): array
    {
        $store = Filament::getTenant();

        if (! $store && ($user = Auth::user())) {
            $store = DB::table('stores')
                ->join('organizations', 'stores.organization_id', '=', 'organizations.id')
                ->whereNull('stores.deleted_at')
                ->where('organizations.owner_user_id', $user->id)
                ->orderByDesc('stores.is_primary')
                ->orderBy('stores.id')
                ->select('stores.*')
                ->first();
        }

        $settings = $store ? DB::table('website_settings')->where('store_id', $store->id)->first() : null;
        $domain = $store ? DB::table('store_domains')->where('store_id', $store->id)->whereNull('deleted_at')->orderByDesc('is_primary')->first() : null;
        $config = $settings && $settings->configuration
            ? (json_decode((string) $settings->configuration, true) ?: [])
            : [];

        $license = $store ? DB::table('drug_licenses')->where('store_id', $store->id)->whereNull('deleted_at')->orderByDesc('id')->first() : null;
        $pharmacists = $store ? DB::table('pharmacists')->where('organization_id', $store->organization_id)->whereNull('deleted_at')->get() : collect();

        $storeName = $settings->website_name ?? $store->name ?? 'Medical Store';
        $previewUrl = $domain ? $domain->domain : (($store->slug ?? 'medical-store') . '.aushadhisaas.com');

        return [
            'storeName' => $storeName,
            'tagline' => $settings->tagline ?? 'Trusted Local Medical Store & Pharmacy Services',
            'primaryColor' => $settings->primary_color ?? '#059669',
            'phone' => $settings->contact_phone ?? $store->phone ?? '',
            'whatsapp' => $settings->whatsapp_number ?? '',
            'aboutText' => $config['about_text'] ?? "{$storeName} is a licensed retail medical store committed to providing genuine medicines and reliable care.",
            'services' => array_filter(array_map('trim', explode(',', $config['services_text'] ?? 'Retail Medicines, Prescription Assistance, Health Essentials'))),
            'weeklyHours' => $config['weekly_hours'] ?? null,
            'license' => $license,
            'pharmacists' => $pharmacists,
            'previewUrl' => $previewUrl,
        ];
    }
}
