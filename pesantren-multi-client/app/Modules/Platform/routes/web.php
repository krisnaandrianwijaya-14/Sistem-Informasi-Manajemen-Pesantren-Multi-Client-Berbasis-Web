<?php

use Illuminate\Support\Facades\Route;
use App\Modules\Platform\Support\PortalRoutes;

// 1. Rute Publik (Landing Page SiSantri & Profil Pesantren)
PortalRoutes::public(function () {
    Route::get('/', fn() => view('platform::public.landing'))->name('home');

    Route::get('/{client:slug}', function (\App\Models\Client $client) {
        return view('platform::public.tenant-profile', ['client' => $client]);
    })
        ->where('client', '^(?!(dashboard|admin|login|register|logout|settings|dormitory|client|students|qr-image|webhooks|api|up|tes-modul-academic|forgot-password|reset-password|email|two-factor-challenge)$)[a-z0-9-]+$')
        ->name('tenant.profile');
});

// 2. Rute Admin (Superadmin)
PortalRoutes::admin(function () {
    Route::view('/dashboard', 'platform::dashboard')->name('dashboard');
    Route::get('/clients', fn() => view('platform::clients'))->name('clients.index');
    Route::get('/clients/{client}', fn(\App\Models\Client $client) => view('platform::client-detail', ['client' => $client]))->name('clients.show');
    Route::get('/users', fn() => view('platform::users'))->name('users.index');
    Route::get('/audit-logs', fn() => view('platform::audit'))->name('audit.index');
});

// 3. Rute Tenant / Pesantren (Dashboard)
PortalRoutes::client(function () {
    Route::get('/dashboard', function () {
        $client = app(\App\Modules\Platform\Support\ClientContext::class)->get();
        return view('platform::tenant-dummy', ['client' => $client]);
    })->name('dashboard');
});