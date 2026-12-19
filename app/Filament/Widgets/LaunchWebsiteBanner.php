<?php

namespace App\Filament\Widgets;

use Filament\Facades\Filament;
use Filament\Widgets\Widget;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class LaunchWebsiteBanner extends Widget
{
    protected string $view = 'filament.widgets.launch-website-banner';

    protected int | string | array $columnSpan = 'full';

    protected static ?int $sort = -10;

    public function toggleQrStatus(): void
    {
        $store = $this->resolveStore();
        if (! $store) {
            return;
        }

        $qr = DB::table('qr_codes')
            ->where('store_id', $store->id)
            ->whereNull('deleted_at')
            ->first();

        if ($qr) {
            $newStatus = $qr->status === 'active' ? 'disabled' : 'active';
            DB::table('qr_codes')
                ->where('id', $qr->id)
                ->update(['status' => $newStatus, 'updated_at' => now()]);
        }
    }

    protected function resolveStore()
    {
        $store = Filament::getTenant();
        if ($store) {
            return $store;
        }

        $user = Auth::user();
        if (! $user) {
            return null;
        }

        return DB::table('stores')
            ->join('organizations', 'stores.organization_id', '=', 'organizations.id')
            ->whereNull('stores.deleted_at')
            ->where('organizations.owner_user_id', $user->id)
            ->orderByDesc('stores.is_primary')
            ->orderBy('stores.id')
            ->select('stores.*')
            ->first();
    }

    public function getViewData(): array
    {
        $store = $this->resolveStore();
        $website = null;
        $domain = null;
        $qrCode = null;
        $totalScans = 0;
        $visitorsCount = 0;
        $complianceScore = null;
        $hasBranding = false;
        $hasLicense = false;
        $hasDomain = false;
        $pendingDocsCount = 0;

        if ($store) {
            $website = DB::table('website_settings')->where('store_id', $store->id)->first();
            $hasBranding = (bool) ($website && ! empty($website->website_name));

            $domain = DB::table('store_domains')
                ->where('store_id', $store->id)
                ->whereNull('deleted_at')
                ->orderByDesc('is_primary')
                ->first();
            $hasDomain = (bool) $domain;

            $hasLicense = DB::table('drug_licenses')
                ->where('store_id', $store->id)
                ->whereNull('deleted_at')
                ->exists();

            if (Schema::hasTable('documents')) {
                $pendingDocsCount = DB::table('documents')
                    ->where('store_id', $store->id)
                    ->where('status', 'pending_verification')
                    ->whereNull('deleted_at')
                    ->count();
            }

            $qrCode = DB::table('qr_codes')
                ->where('store_id', $store->id)
                ->whereNull('deleted_at')
                ->first();

            if ($qrCode) {
                $totalScans = Schema::hasTable('qr_scans')
                    ? DB::table('qr_scans')->where('qr_code_id', $qrCode->id)->count()
                    : (int) ($qrCode->scan_count ?? 0);
            }

            if (Schema::hasTable('website_analytics_events')) {
                $visitorsCount = DB::table('website_analytics_events')
                    ->where('store_id', $store->id)
                    ->distinct('visitor_hash')
                    ->count('visitor_hash');
            }

            if (Schema::hasTable('compliance_assessments')) {
                $assessment = DB::table('compliance_assessments')
                    ->where('store_id', $store->id)
                    ->orderByDesc('id')
                    ->first();
                $complianceScore = $assessment?->score;
            }
        }

        $isPublished = $website && $website->status === 'published';
        $websiteUrl = $domain ? ('https://' . $domain->domain) : ($store ? route('public.store', $store->slug) : null);

        return [
            'storeName' => $store->name ?? 'Your Medical Store',
            'storeStatus' => $store->status ?? 'draft',
            'isPublished' => $isPublished,
            'websiteUrl' => $websiteUrl,
            'domain' => $domain,
            'qrCode' => $qrCode,
            'totalScans' => $totalScans,
            'visitorsCount' => $visitorsCount,
            'complianceScore' => $complianceScore,
            'hasBranding' => $hasBranding,
            'hasLicense' => $hasLicense,
            'hasDomain' => $hasDomain,
            'pendingDocsCount' => $pendingDocsCount,
            'setupUrl' => \App\Filament\Pages\WebsiteSetup::getUrl(),
        ];
    }
}
