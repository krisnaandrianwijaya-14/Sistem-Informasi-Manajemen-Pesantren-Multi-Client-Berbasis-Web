<?php

use App\Models\Client;
use App\Modules\Platform\Support\ClientContext;
use App\Modules\Platform\Support\PortalRoutes;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// 1. Rute Admin (Superadmin Platform)
PortalRoutes::admin(function () {
    Route::view('/dashboard', 'platform::dashboard')->name('dashboard');
    Route::get('/clients', fn () => view('platform::clients'))->name('clients.index');
    Route::get('/clients/{client}', fn (Client $client) => view('platform::client-detail', ['client' => $client]))->name('clients.show');
    Route::get('/users', fn () => view('platform::users'))->name('users.index');
    Route::get('/audit-logs', fn () => view('platform::audit'))->name('audit.index');
});

// 2. Rute Tenant / Pesantren (Dashboard)
PortalRoutes::client(function () {
    Route::get('/dashboard', function () {
        $client = app(ClientContext::class)->get();

        /** @var \App\Models\User $user */
        $user = Auth::user();
        $role = $user->roleForClient($client);

        return view('platform::tenant.dashboard', [
            'client' => $client,
            'role' => $role,
        ]);
    })->name('dashboard');
});

// 3. Rute Publik (Landing Page SiSantri & Profil Pesantren)
PortalRoutes::public(function () {
    Route::get('/', fn () => view('platform::public.landing'))->name('home');

    Route::get('/{client:slug}', function (Client $client) {
        return view('platform::public.tenant-profile', ['client' => $client]);
    })
        ->where('client', '^(?!dashboard|login|register|logout|forgot-password|reset-password|two-factor-challenge|user|settings|admin|up)[^/]+$')
        ->name('tenant.profile');
});
