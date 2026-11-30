<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// Rute Dashboard Fallback (Setelah Login)
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', function () {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // 1. Jika staf platform (Superadmin)
        if (in_array($user->role, ['platform_admin', 'finance_admin', 'support_specialist', 'saas_auditor'])) {
            return redirect()->route('admin.dashboard');
        }

        // 2. Jika Admin Pesantren
        $client = $user->clients()->first();
        if ($client) {
            return redirect("/{$client->slug}/dashboard");
        }

        return redirect('/');
    })->name('dashboard');
});

require __DIR__.'/settings.php';
