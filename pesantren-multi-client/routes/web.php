<?php

use App\Models\Student;
use App\Modules\Platform\Support\PortalRoutes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\Rule;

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

// Rute Aset QR Santri (Modul Akademik)
Route::get('/qr-image/{path}', function (string $path) {
    $fullPath = storage_path('app/public/' . $path);

    if (! file_exists($fullPath)) {
        abort(404, 'QR image not found');
    }

    return response()->file($fullPath);
})->where('path', '.*')->name('qr.image');

Route::get('/students/{student}/qr', function (Student $student) {
    if (! $student->qr_image_path) {
        abort(404, 'QR belum dibuat untuk santri ini');
    }

    $fullPath = storage_path('app/public/' . $student->qr_image_path);

    if (! file_exists($fullPath)) {
        abort(404, 'File QR tidak ditemukan di storage');
    }

    return response()->file($fullPath);
})->name('students.qr');

// Rute Fallback Profil Admin Pesantren
Route::middleware(['auth'])->group(function () {
    Route::get('/client/{client}/admin/profile/edit', function ($client) {
        return view('admin.profile.edit');
    })->name('admin.profile.edit.fallback');

    Route::put('/client/{client}/admin/profile', function (Request $request, $client) {
        $user = $request->user();
        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $payload = [
            'name'  => $validated['name'],
            'email' => $validated['email'],
        ];
        if (! empty($validated['password'])) {
            $payload['password'] = Hash::make($validated['password']);
        }

        $user->forceFill($payload)->save();

        return back()->with('success', 'Profil admin berhasil diperbarui.');
    })->name('admin.profile.update.fallback');
});

// Integrasi Rute Akademik ke dalam PortalRoutes::client
PortalRoutes::client(function () {
    require __DIR__.'/client.php';
});

require __DIR__.'/settings.php';
