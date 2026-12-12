<?php

use App\Models\Client;
use App\Modules\Platform\Support\ClientContext;
use App\Modules\Platform\Support\PortalRoutes;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Models\SubscriptionPlan;
use App\Models\Role;
use App\Modules\Platform\Http\Controllers\TenantApprovalController;
use App\Modules\Platform\Http\Controllers\TenantRegistrationController;
use App\Modules\Platform\Http\Controllers\BillingController;
use App\Modules\Platform\Http\Controllers\PaymentWebhookController;
use App\Modules\Platform\Http\Controllers\SubscriptionTransactionController;

// 1. Rute Admin (Superadmin Platform)
PortalRoutes::admin(function () {
    Route::view('/dashboard', 'platform::dashboard')->name('dashboard');
    Route::get('/clients', fn () => view('platform::clients'))->name('clients.index');
    Route::get('/clients/{client}', fn (Client $client) => view('platform::client-detail', ['client' => $client]))->name('clients.show');
    Route::get('/users', fn () => view('platform::users'))->name('users.index');
    Route::get('/audit-logs', fn () => view('platform::audit'))->name('audit.index');
    Route::get('/registrations', [TenantApprovalController::class, 'index'])->name('registrations.index');
    Route::post('/clients/{client}/approve', [TenantApprovalController::class, 'approve'])->name('clients.approve');
    Route::post('/clients/{client}/reject', [TenantApprovalController::class, 'reject'])->name('clients.reject');
    Route::get('/transactions', [SubscriptionTransactionController::class, 'index'])->name('transactions.index');
});

// 2. Rute Tenant / Pesantren (Dashboard, Billing, Suspended)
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

Route::get('/billing', [BillingController::class, 'index'])->name('billing');
    Route::post('/billing/checkout/{plan}', [BillingController::class, 'checkout'])->name('billing.checkout');
    Route::post('/billing/payments/{payment}/sync', [BillingController::class, 'syncStatus'])->name('billing.sync');

    Route::get('/suspended', function () {
        $client = app(ClientContext::class)->get();

        if ($client->status !== 'expired') {
            return redirect()->route('client.dashboard', ['client' => $client->slug]);
        }

        return view('platform::tenant.suspended', [
            'client' => $client,
        ]);
    })->name('suspended');
});

Route::post('/webhooks/xendit', [PaymentWebhookController::class, 'handleXendit'])
    ->name('webhooks.xendit');

// 3. Rute Publik (Landing Page SiSantri & Profil Pesantren)
PortalRoutes::public(function () {
Route::get('/', fn () => view('platform::public.landing'))->name('home');
Route::get('/daftar-pesantren', [TenantRegistrationController::class, 'create'])->name('tenant.register');
Route::post('/daftar-pesantren', [TenantRegistrationController::class, 'store'])->name('tenant.register.store');

Route::get('/{client:slug}', function (Client $client) {
    return view('platform::public.tenant-profile', ['client' => $client]);
})
    ->where('client', '^(?!dashboard|login|register|logout|forgot-password|reset-password|two-factor-challenge|user|settings|admin|up|daftar-pesantren|webhooks)[^/]+$')
    ->name('tenant.profile');
});
