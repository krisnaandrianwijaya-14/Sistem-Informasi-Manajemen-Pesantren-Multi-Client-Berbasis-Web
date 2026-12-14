<?php

use App\Models\Client;
use App\Modules\Platform\Http\Controllers\BillingController;
use App\Modules\Platform\Http\Controllers\PaymentWebhookController;
use App\Modules\Platform\Http\Controllers\SubscriptionTransactionController;
use App\Modules\Platform\Http\Controllers\TenantApprovalController;
use App\Modules\Platform\Http\Controllers\TenantRegistrationController;
use App\Modules\Platform\Support\ClientContext;
use App\Modules\Platform\Support\PortalRoutes;
use Illuminate\Support\Facades\Route;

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

// 2. Rute Tenant / Pesantren (Billing, Checkout Xendit, Suspended)
PortalRoutes::client(function () {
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

// 3. Webhook Xendit
Route::post('/webhooks/xendit', [PaymentWebhookController::class, 'handleXendit'])
    ->name('webhooks.xendit');

// 4. Rute Publik (Landing Page SiSantri, Pendaftaran Pesantren, & Profil Pesantren)
PortalRoutes::public(function () {
    Route::get('/', fn () => view('platform::public.landing'))->name('home');
    Route::get('/daftar-pesantren', [TenantRegistrationController::class, 'create'])->name('tenant.register');
    Route::post('/daftar-pesantren', [TenantRegistrationController::class, 'store'])->name('tenant.register.store');

    Route::get('/{client:slug}', function (Client $client) {
        return view('platform::public.tenant-profile', ['client' => $client]);
    })
        ->where('client', '^(?!(dashboard|admin|login|register|logout|settings|dormitory|client|students|qr-image|webhooks|api|up|tes-modul-academic|forgot-password|reset-password|email|two-factor-challenge|daftar-pesantren|user)$)[a-z0-9-]+$')
        ->name('tenant.profile');
});