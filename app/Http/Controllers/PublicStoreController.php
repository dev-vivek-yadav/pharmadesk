<?php

namespace App\Http\Controllers;

use App\Models\Store;
use App\Models\WebsitePage;
use App\Models\WebsiteSeoSetting;
use App\Models\WebsiteSetting;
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

        return view('public.store-website', [
            'store' => $store,
            'settings' => $settings,
            'seo' => $seo,
            'pages' => $pages,
            'address' => $primaryAddress,
            'drugLicenses' => $drugLicenses,
            'pharmacists' => $pharmacists,
        ]);
    }
}
