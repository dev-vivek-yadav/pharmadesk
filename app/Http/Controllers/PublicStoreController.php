<?php

namespace App\Http\Controllers;

use App\Models\Store;
use App\Models\WebsitePage;
use App\Models\WebsiteSeoSetting;
use App\Models\WebsiteSetting;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PublicStoreController extends Controller
{
    public function show(Store $store): View
    {
        $settings = WebsiteSetting::where('store_id', $store->id)->first();
        $seo = WebsiteSeoSetting::where('store_id', $store->id)
            ->whereNull('website_page_id')
            ->first();

        $pages = WebsitePage::where('store_id', $store->id)
            ->where('status', 'published')
            ->where('is_homepage', true)
            ->orderBy('sort_order')
            ->get();

        $primaryAddress = $store->addresses()->first();
        $drugLicenses = $store->drug_licenses()
            ->where('status', 'active')
            ->orderByDesc('issued_at')
            ->get();

        $pharmacists = $store->pharmacist_assignments()
            ->with('pharmacist')
            ->where('status', 'active')
            ->get()
            ->pluck('pharmacist')
            ->filter();

        if ($pharmacists->isEmpty()) {
            $pharmacists = DB::table('pharmacists')
                ->where('organization_id', $store->organization_id)
                ->whereNull('deleted_at')
                ->where('status', 'active')
                ->get();
        }

        $config = $settings && $settings->configuration
            ? (is_array($settings->configuration) ? $settings->configuration : (json_decode((string) $settings->configuration, true) ?: []))
            : [];

        $qrCode = DB::table('qr_codes')
            ->where('store_id', $store->id)
            ->whereNull('deleted_at')
            ->first();

        return view('public.store-website', [
            'store' => $store,
            'settings' => $settings,
            'seo' => $seo,
            'pages' => $pages,
            'address' => $primaryAddress,
            'drugLicenses' => $drugLicenses,
            'pharmacists' => $pharmacists,
            'config' => $config,
            'qrCode' => $qrCode,
        ]);
    }
}
