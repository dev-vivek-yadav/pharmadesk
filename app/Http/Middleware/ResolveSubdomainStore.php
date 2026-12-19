<?php

namespace App\Http\Middleware;

use App\Http\Controllers\PublicStoreController;
use App\Models\Store;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class ResolveSubdomainStore
{
    public function handle(Request $request, Closure $next): Response
    {
        $host = strtolower($request->getHost());

        // Skip main app hosts (no subdomain)
        if (in_array($host, ['localhost', '127.0.0.1', 'aushadhisaas.com', 'www.aushadhisaas.com'], true)) {
            return $next($request);
        }

        // Only intercept root/public storefront paths on subdomains
        if ($request->is('store*') || $request->is('admin*') || $request->is('livewire*')) {
            return $next($request);
        }

        $storeId = null;

        // 1. Check exact custom domain or subdomain in store_domains
        $domainRecord = DB::table('store_domains')
            ->where('domain', $host)
            ->whereNull('deleted_at')
            ->first();

        if ($domainRecord) {
            $storeId = $domainRecord->store_id;
        } else {
            // 2. Extract subdomain (e.g. "yadav.localhost" -> "yadav")
            $parts = explode('.', $host);
            if (count($parts) >= 2) {
                $subdomain = $parts[0];
                $store = Store::where('slug', $subdomain)->first();
                if ($store) {
                    $storeId = $store->id;
                } else {
                    $matchedDomain = DB::table('store_domains')
                        ->where('domain', 'like', $subdomain . '.%')
                        ->whereNull('deleted_at')
                        ->first();
                    $storeId = $matchedDomain?->store_id;
                }
            }
        }

        if ($storeId) {
            $store = Store::find($storeId);
            if ($store) {
                return response(app(PublicStoreController::class)->show($store));
            }
        }

        return $next($request);
    }
}
