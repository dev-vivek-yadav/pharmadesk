<?php

namespace App\Http\Middleware;

use App\Filament\Pages\Auth\VerifyMobile;
use App\Models\User;
use Closure;
use Filament\Facades\Filament;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePhoneIsVerified
{
    public function handle(Request $request, Closure $next): Response
    {
        /** @var User|null $user */
        $user = Filament::auth()->user();

        if (
            $user
            && ! empty($user->phone)
            && ! $user->hasVerifiedPhone()
            && ! $request->routeIs('filament.store.pages.mobile-verification', 'filament.store.auth.logout')
        ) {
            return redirect()->to(url('/store/mobile-verification'));
        }

        return $next($request);
    }
}
