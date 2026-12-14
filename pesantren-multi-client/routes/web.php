<?php

use App\Concerns\ScopedToClient;
use App\Models\LeaveRequest;
use App\Models\RoomAssignment;
use App\Models\Student;
use App\Models\StudentCard;
use App\Models\User;
use App\Modules\Dormitory\Roles\Kamtib\Services\LeaveWorkflowService;
use App\Modules\Dormitory\Roles\Kamtib\Services\StudentQrService;
use App\Modules\Platform\Support\PortalRoutes;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\Rule;

// Rute Dashboard Fallback (Setelah Login)
Route::middleware(['auth'])->group(function () {
    Route::get('dashboard', function () {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // 1. Jika staf platform (Superadmin)
        if (in_array($user->role, ['platform_admin', 'finance_admin', 'support_specialist', 'saas_auditor'])) {
            return redirect()->route('admin.dashboard');
        }

        // 2. Portal Dashboard khusus Wali Santri & Operasional Asrama
        if (in_array($user->role, ['wali_santri', 'wali_asrama', 'kamtib', 'kasir', 'pengasuh'], true)) {
            return view('dashboard');
        }

        // 3. Jika Admin Pesantren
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

// Rute Persetujuan Izin Pengasuh (Signed URL - Modul Dormitory)
Route::middleware(['web', 'signed'])->group(function (): void {
    Route::get('/dormitory/pengasuh/approval/{tenant}/{leave}', function (
        Request $request,
        LeaveWorkflowService $service,
        int $tenant,
        int $leave,
    ) {
        if (! $request->hasValidSignature()) {
            abort(403);
        }

        $permit = LeaveRequest::withoutGlobalScopes()
            ->where('tenant_id', $tenant)
            ->where('id', $leave)
            ->firstOrFail();

        if ($permit->status !== LeaveRequest::STATUS_REVIEWED) {
            abort(410, 'Tautan persetujuan ini sudah tidak dapat digunakan.');
        }

        return view('dormitory::Pengasuh.Views.pengasuh-approval', [
            'permit' => $permit,
            'signedActionUrl' => $request->fullUrl(),
        ]);
    })->name('dormitory.pengasuh.approval.show');

    Route::post('/dormitory/pengasuh/approval/{tenant}/{leave}', function (
        Request $request,
        LeaveWorkflowService $service,
        int $tenant,
        int $leave,
    ) {
        if (! $request->hasValidSignature()) {
            abort(403);
        }

        $validated = $request->validate([
            'decision' => ['required', 'in:approve,reject'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        try {
            $permit = $service->processPengasuhApproval(
                $tenant,
                $leave,
                $validated['decision'],
                $validated['notes'] ?? null,
            );

            return view('dormitory::Pengasuh.Views.pengasuh-approval-result', [
                'permit' => $permit,
                'message' => $validated['decision'] === 'approve'
                    ? 'Izin telah disetujui oleh Pengasuh.'
                    : 'Izin telah ditolak oleh Pengasuh.',
            ]);
        } catch (DomainException $e) {
            $permit = LeaveRequest::withoutGlobalScopes()
                ->where('tenant_id', $tenant)
                ->where('id', $leave)
                ->first();

            if (! $permit || $permit->status !== LeaveRequest::STATUS_REVIEWED) {
                abort(410, 'Tautan persetujuan ini sudah tidak dapat digunakan.');
            }

            return back()->withErrors(['notes' => $e->getMessage()]);
        }
    })->name('dormitory.pengasuh.approval.decide');
});

// Rute Modul Dormitory & Kamtib
Route::middleware(['web', 'auth'])
    ->prefix('dormitory')
    ->name('dormitory.')
    ->group(function (): void {
        Route::livewire('/rooms', 'pages::dormitory.admin.rooms')->name('admin.rooms')->middleware('role:admin,admin_pesantren,client_admin,wali_asrama,platform_admin,super_admin');

        Route::livewire('/cards', 'pages::dormitory.admin.cards')->name('admin.cards')->middleware('role:admin,admin_pesantren,client_admin,wali_asrama,platform_admin,super_admin');
        Route::get('/cards/print', function (Request $request) {
            $ids = array_filter(array_map('intval', explode(',', (string) $request->query('ids', ''))));

            $cards = StudentCard::query()
                ->when(count($ids) > 0, fn ($q) => $q->whereIn('id', $ids), fn ($q) => $q->where('status', 'active'))
                ->orderBy('id')
                ->get();

            return view('dormitory::Admin.Views.cards-print', ['cards' => $cards]);
        })->name('admin.cards.print')->middleware('role:admin,admin_pesantren,client_admin,wali_asrama,platform_admin,super_admin');

        Route::livewire('/assignments', 'pages::dormitory.wali-asrama.assignments')->name('wali-asrama.assignments')->middleware('role:wali_asrama,admin,admin_pesantren,client_admin,platform_admin,super_admin');
        Route::livewire('/attendance', 'pages::dormitory.wali-asrama.attendance')->name('wali-asrama.attendance')->middleware('role:wali_asrama,admin,admin_pesantren,client_admin,platform_admin,super_admin');
        Route::livewire('/parent/wallet', 'pages::dormitory.wali-santri.parent-wallet')->name('wali-santri.wallet')->middleware('role:wali_santri');
        Route::livewire('/parent/leaves', 'pages::dormitory.wali-santri.parent-leaves')->name('wali-santri.parent-leaves')->middleware('role:wali_santri');
        Route::livewire('/leaves', 'pages::dormitory.kamtib.leaves')->name('kamtib.leaves')->middleware('role:wali_asrama,pengasuh,kamtib,admin,admin_pesantren,client_admin,platform_admin,super_admin');
        Route::livewire('/wallets', 'pages::dormitory.wali-santri.wallets')->name('wali-santri.wallets')->middleware('role:admin,admin_pesantren,client_admin,platform_admin,super_admin');
        Route::livewire('/scanner', 'pages::dormitory.kamtib.scanner')->name('kamtib.scanner')->middleware('role:kamtib,admin,admin_pesantren,client_admin,super_admin,platform_admin');
        Route::livewire('/cashier-pos', 'pages::dormitory.kamtib.scanner')->name('kasir-kantin.pos')->middleware('role:kasiradminadmin_pesantrenclient_adminplatform_adminsuper_admin,admin,admin_pesantren,client_admin,platform_admin,super_admin');

        Route::get('/leaves/{leave}/print', function (
            LeaveRequest $leave,
            LeaveWorkflowService $service,
        ) {
            if ($leave->tenant_id !== ScopedToClient::currentClientId()) {
                abort(404);
            }

            if (! in_array($leave->status, [
                LeaveRequest::STATUS_APPROVED,
                LeaveRequest::STATUS_VALIDATED_KAMTIB,
                LeaveRequest::STATUS_RETURNED,
            ], true)) {
                abort(403);
            }

            $qrPayload = $leave->permit_code;
            $qrSvg = app(StudentQrService::class)
                ->renderQrSvg($qrPayload, 220);
            $assignment = RoomAssignment::withoutGlobalScopes()
                ->where('client_id', $leave->tenant_id)
                ->where('student_id', $leave->student_id)
                ->where('status', 'active')
                ->with('room.dormitory')
                ->first();
            $guardian = $leave->guardian_user_id
                ? User::withoutGlobalScopes()->find($leave->guardian_user_id)
                : null;
            $validator = $leave->validated_by
                ? User::withoutGlobalScopes()->find($leave->validated_by)
                : null;

            return view('dormitory::Kamtib.Views.leave-print', [
                'leave' => $leave,
                'qrSvg' => $qrSvg,
                'tenant' => [
                    'name' => config('tenant.name', 'SISANTRI'),
                    'address' => config('tenant.address'),
                    'phone' => config('tenant.phone'),
                ],
                'validator' => $validator,
                'biodata' => [
                    'dormitory' => $assignment?->room?->dormitory?->name ?: '-',
                    'room' => $assignment?->room?->number ?: '-',
                    'guardian' => $guardian?->name ?: '-',
                ],
            ]);
        })->name('kamtib.leaves.print')->middleware('role:wali_asrama,pengasuh,kamtib,admin,admin_pesantren,client_admin,super_admin,platform_admin');

        Route::get('/api/permits/verify', function (Request $request, LeaveWorkflowService $service): JsonResponse {
            $validated = $request->validate([
                'code' => ['required', 'string', 'max:128'],
            ]);

            $result = $service->checkPermitByTokenOrCode(ScopedToClient::currentClientId(), $validated['code']);
            $leave = $result['leave'];

            return response()->json([
                'valid' => $result['valid'],
                'message' => $result['message'],
                'student_id' => $result['student_id'],
                'student_name' => $result['student_name'],
                'permit' => $leave ? [
                    'id' => $leave->id,
                    'permit_code' => $leave->permit_code,
                    'leave_type' => $leave->leave_type,
                    'destination' => $leave->destination,
                    'status' => $leave->status,
                    'status_label' => $leave->statusLabel(),
                    'start_at' => $leave->start_at?->toIso8601String(),
                    'end_at' => $leave->end_at?->toIso8601String(),
                ] : null,
            ]);
        })->name('kamtib.permits.verify')->middleware('role:kamtibadminadmin_pesantrenclient_adminplatform_adminsuper_admin,admin,admin_pesantren,client_admin,platform_admin,super_admin');
    });

// Integrasi Rute Akademik ke dalam PortalRoutes::client (khusus Admin Pesantren & Guru)
PortalRoutes::client(function () {
    Route::middleware('role:admin,admin_pesantren,client_admin,guru,platform_admin,super_admin')->group(function () {
        require __DIR__.'/client.php';
    });
});

require __DIR__.'/settings.php';

Route::get('/logout', function (\Illuminate\Http\Request $request) {
    \Illuminate\Support\Facades\Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/');
})->name('logout.get');