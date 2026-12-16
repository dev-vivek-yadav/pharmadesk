<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class EnsureOnboardingCompleted
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || is_null($user->phone_verified_at)) {
            return $next($request);
        }

        if ($request->routeIs('store.onboarding', 'store.otp.verify')) {
            return $next($request);
        }

        $hasStore = DB::table('stores')
            ->join('organizations', 'stores.organization_id', '=', 'organizations.id')
            ->leftJoin('organization_members', function ($join) use ($user) {
                $join->on('organization_members.organization_id', '=', 'organizations.id')
                    ->where('organization_members.user_id', '=', $user->id)
                    ->where('organization_members.status', '=', 'active');
            })
            ->whereNull('stores.deleted_at')
            ->whereNull('organizations.deleted_at')
            ->where(function ($q) use ($user) {
                $q->where('organizations.owner_user_id', $user->id)
                    ->orWhereNotNull('organization_members.id');
            })
            ->exists();

        if (! $hasStore) {
            return redirect()->route('store.onboarding');
        }

        return $next($request);
    }
}
