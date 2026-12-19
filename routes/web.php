<?php

use App\Http\Controllers\PublicStoreController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->middleware(\App\Http\Middleware\ResolveSubdomainStore::class);

Route::get('/p/{store:slug}', [PublicStoreController::class, 'show'])->name('public.store');
Route::prefix('store')->name('store.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::livewire('/register', 'store.auth.register')->name('register');
        Route::livewire('/login', 'store.auth.login')->name('login');
    });

    Route::middleware('auth')->group(function () {
        Route::livewire('/verify-otp', 'store.auth.verify-otp')->name('otp.verify');
        Route::livewire('/onboarding', 'store.onboarding')
            ->middleware('phone.verified')
            ->name('onboarding');
        Route::livewire('/website-setup', 'store.store-website-setup')
            // ->middleware('store.onboarding.completed')
            ->name('website-setup');
    });
});

Route::get('/login', function () {
    return redirect()->route('store.login');
})->name('login');
