<?php

use App\Concerns\ScopedToClient;
use App\Models\LeaveRequest;
use App\Models\RoomAssignment;
use App\Models\StudentCard;
use App\Models\User;
use App\Modules\Dormitory\Roles\Kamtib\Services\LeaveWorkflowService;
use App\Modules\Dormitory\Roles\Kamtib\Services\StudentQrService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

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

Route::middleware(['web', 'auth'])
    ->prefix('dormitory')
    ->name('dormitory.')
    ->group(function (): void {
        Route::livewire('/rooms', 'pages::dormitory.admin.rooms')->name('admin.rooms')->middleware('role:admin,wali_asrama');

        Route::livewire('/cards', 'pages::dormitory.admin.cards')->name('admin.cards')->middleware('role:admin,wali_asrama');
        Route::get('/cards/print', function (Request $request) {
            $ids = array_filter(array_map('intval', explode(',', (string) $request->query('ids', ''))));

            $cards = StudentCard::query()
                ->when(count($ids) > 0, fn ($q) => $q->whereIn('id', $ids), fn ($q) => $q->where('status', 'active'))
                ->orderBy('id')
                ->get();

            return view('dormitory::Admin.Views.cards-print', ['cards' => $cards]);
        })->name('admin.cards.print')->middleware('role:admin,wali_asrama');

        Route::livewire('/assignments', 'pages::dormitory.wali-asrama.assignments')->name('wali-asrama.assignments')->middleware('role:wali_asrama');
        Route::livewire('/attendance', 'pages::dormitory.wali-asrama.attendance')->name('wali-asrama.attendance')->middleware('role:wali_asrama');
        Route::livewire('/parent/wallet', 'pages::dormitory.wali-santri.parent-wallet')->name('wali-santri.wallet')->middleware('role:wali_santri');
        Route::livewire('/parent/leaves', 'pages::dormitory.wali-santri.parent-leaves')->name('wali-santri.parent-leaves')->middleware('role:wali_santri');
        Route::livewire('/leaves', 'pages::dormitory.kamtib.leaves')->name('kamtib.leaves')->middleware('role:wali_asrama,pengasuh,kamtib');
        Route::livewire('/wallets', 'pages::dormitory.wali-santri.wallets')->name('wali-santri.wallets')->middleware('role:admin');
        Route::livewire('/scanner', 'pages::dormitory.kamtib.scanner')->name('kamtib.scanner')->middleware('role:kamtib,admin,super_admin');
        Route::livewire('/cashier-pos', 'pages::dormitory.kamtib.scanner')->name('kasir-kantin.pos')->middleware('role:kasir');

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
        })->name('kamtib.leaves.print')->middleware('role:wali_asrama,pengasuh,kamtib,admin,super_admin');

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
        })->name('kamtib.permits.verify')->middleware('role:kamtib');
    });

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
