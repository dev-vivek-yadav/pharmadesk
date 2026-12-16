<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePhoneVerified
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return $next($request);
        }

        // Loop rokne ke liye VerifyOtp page ko bypass karein
        if ($request->routeIs('store.otp.verify')) {
            return $next($request);
        }

        if (is_null($user->phone_verified_at)) {
            return redirect()->route('store.otp.verify');
        }

        return $next($request);
    }
}
