<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PermitPdfController;
use App\Http\Controllers\Api\PermitController;

Route::get('/', function () {
    if (Auth::check()) {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        return match ($user->role) {
            'platform_admin'  => redirect('/platform'),
            'admin_pesantren' => redirect('/client/'.$user->defaultClientSlug().'/admin/dashboard'),
            'guru'            => redirect('/client/'.$user->defaultClientSlug().'/guru/dashboard'),
            'wali_asrama'     => redirect('/client/'.$user->defaultClientSlug().'/asrama/dashboard'),
            'wali_santri'     => redirect('/client/'.$user->defaultClientSlug().'/wali/dashboard'),
            'santri'          => redirect('/client/'.$user->defaultClientSlug().'/santri/dashboard'),
            default => abort(403, 'Role Anda tidak dikenali sistem. Hubungi Admin.'),
        };
    }

    return view('auth.login');
})->name('root');

Route::get('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/login');
})->middleware('auth')->name('logout.get');

Route::get('/qr-image/{path}', function (string $path) {
    $fullPath = storage_path('app/public/' . $path);

    if (! file_exists($fullPath)) {
        abort(404, 'QR image not found');
    }

    return response()->file($fullPath);
})->where('path', '.*')->name('qr.image');

Route::get('/students/{student}/qr', function (\App\Models\Student $student) {
    if (! $student->qr_image_path) {
        abort(404, 'QR belum dibuat untuk santri ini');
    }

    $fullPath = storage_path('app/public/' . $student->qr_image_path);

    if (! file_exists($fullPath)) {
        abort(404, 'File QR tidak ditemukan di storage');
    }

    return response()->file($fullPath);
})->name('students.qr');

Route::get('/permits/{permit}/pdf', [PermitPdfController::class, 'show'])
    ->name('permits.pdf');

Route::middleware('auth:sanctum')->prefix('permits')->group(function () {
    Route::post('/initiate', [PermitController::class, 'initiate']);
    Route::post('/depart',   [PermitController::class, 'depart']);
    Route::post('/report',   [PermitController::class, 'report']);
});
Route::middleware(['auth'])->group(function () {
    Route::get('/client/{client}/admin/profile/edit', function ($client) {
        return view('admin.profile.edit');
    })->name('admin.profile.edit.fallback');

    Route::put('/client/{client}/admin/profile', function (\Illuminate\Http\Request $request, $client) {
        $user = $request->user();
        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255', \Illuminate\Validation\Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $payload = [
            'name'  => $validated['name'],
            'email' => $validated['email'],
        ];
        if (!empty($validated['password'])) {
            $payload['password'] = \Illuminate\Support\Facades\Hash::make($validated['password']);
        }

        $user->forceFill($payload)->save();

        return back()->with('success', 'Profil admin berhasil diperbarui.');
    })->name('admin.profile.update.fallback');
});

Route::middleware(['web', 'auth', 'client', 'role:admin_pesantren'])->group(function () {
    Route::get('/client/{client}/admin/subjects/{id}/edit', [\App\Http\Controllers\Admin\SubjectController::class, 'edit'])
        ->name('admin.subjects.edit.direct');
    Route::put('/client/{client}/admin/subjects/{id}', [\App\Http\Controllers\Admin\SubjectController::class, 'update'])
        ->name('admin.subjects.update.direct');
});
