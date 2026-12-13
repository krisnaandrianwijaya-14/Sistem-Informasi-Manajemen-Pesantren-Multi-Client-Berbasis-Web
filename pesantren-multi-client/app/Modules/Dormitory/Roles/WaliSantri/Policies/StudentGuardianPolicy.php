<?php

namespace App\Modules\Dormitory\Roles\WaliSantri\Policies;

use App\Concerns\ScopedToClient;
use App\Models\LeaveRequest;
use App\Models\RoomAssignment;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Support\Facades\Schema;

/**
 * Hak akses terhadap data seorang santri (berdasarkan ID santri).
 * Catatan: wali asrama saat ini dibatasi pada santri penghuni asrama;
 * pemetaan wali asrama ke gedung/kamar tertentu belum ada di data.
 */
class StudentGuardianPolicy
{
    public function view(User $user, int $studentId): bool
    {
        $tenantId = (int) ScopedToClient::currentClientId();

        return match ($user->role) {
            'admin', 'super_admin' => true,
            'wali_santri' => Wallet::withoutGlobalScopes()
                ->where('guardian_user_id', $user->id)
                ->where('student_id', $studentId)
                ->where(function ($query) use ($tenantId): void {
                    $query->where('tenant_id', $tenantId)->orWhere('client_id', $tenantId);
                })
                ->exists()
                || LeaveRequest::withoutGlobalScopes()
                    ->where('guardian_user_id', $user->id)
                    ->where('student_id', $studentId)
                    ->where(function ($query) use ($tenantId): void {
                        $query->where('tenant_id', $tenantId)->orWhere('client_id', $tenantId);
                    })
                    ->exists(),
            'wali_asrama' => RoomAssignment::withoutGlobalScopes()
                ->where('student_id', $studentId)
                ->where('status', RoomAssignment::STATUS_ACTIVE)
                ->where(function ($query) use ($tenantId): void {
                    if (Schema::hasColumn('room_assignments', 'tenant_id')) {
                        $query->where('tenant_id', $tenantId)->orWhere('client_id', $tenantId);
                    } else {
                        $query->where('client_id', $tenantId);
                    }
                })
                ->exists(),
            'kamtib' => LeaveRequest::withoutGlobalScopes()
                ->where('student_id', $studentId)
                ->whereIn('status', [LeaveRequest::STATUS_APPROVED, LeaveRequest::STATUS_VALIDATED_KAMTIB])
                ->where(function ($query) use ($tenantId): void {
                    $query->where('tenant_id', $tenantId)->orWhere('client_id', $tenantId);
                })->exists(),
            default => false,
        };
    }
}
