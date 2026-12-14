<?php

namespace App\Modules\Dormitory\Roles\Kamtib\Policies;

use App\Models\LeaveRequest;
use App\Models\User;

class LeaveRequestPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, LeaveRequest $leave): bool
    {
        if (! $this->sameClient($user, (int) ($leave->tenant_id ?: $leave->client_id))) {
            return false;
        }

        if ($this->isRole($user, 'wali_santri')) {
            return (int) $leave->guardian_user_id === (int) $user->id;
        }

        return true;
    }

    public function create(User $user): bool
    {
        return $this->hasRole($user, ['admin', 'admin_pesantren', 'client_admin', 'platform_admin', 'super_admin', 'wali_asrama', 'wali_santri']);
    }

    public function review(User $user, LeaveRequest $leave): bool
    {
        return $this->sameClient($user, (int) ($leave->tenant_id ?: $leave->client_id))
            && $leave->status === LeaveRequest::STATUS_SUBMITTED
            && $this->hasRole($user, ['admin', 'admin_pesantren', 'client_admin', 'platform_admin', 'super_admin', 'wali_asrama']);
    }

    public function approve(User $user, LeaveRequest $leave): bool
    {
        return $this->sameClient($user, (int) ($leave->tenant_id ?: $leave->client_id))
            && $leave->status === LeaveRequest::STATUS_REVIEWED
            && $this->hasRole($user, ['admin', 'admin_pesantren', 'client_admin', 'platform_admin', 'super_admin', 'pengasuh']);
    }

    public function validateKamtib(User $user, LeaveRequest $leave): bool
    {
        return $this->sameClient($user, (int) ($leave->tenant_id ?: $leave->client_id))
            && in_array($leave->status, [LeaveRequest::STATUS_APPROVED, LeaveRequest::STATUS_VALIDATED_KAMTIB], true)
            && $this->hasRole($user, ['admin', 'admin_pesantren', 'client_admin', 'platform_admin', 'super_admin', 'kamtib']);
    }

    public function reject(User $user, LeaveRequest $leave): bool
    {
        return $this->sameClient($user, (int) ($leave->tenant_id ?: $leave->client_id))
            && in_array($leave->status, [LeaveRequest::STATUS_SUBMITTED, LeaveRequest::STATUS_REVIEWED], true)
            && $this->hasRole($user, ['admin', 'admin_pesantren', 'client_admin', 'platform_admin', 'super_admin', 'wali_asrama', 'pengasuh']);
    }

    public function cancel(User $user, LeaveRequest $leave): bool
    {
        if (! $this->sameClient($user, (int) ($leave->tenant_id ?: $leave->client_id))) {
            return false;
        }

        if ($leave->status !== LeaveRequest::STATUS_SUBMITTED) {
            return false;
        }

        return (int) $leave->guardian_user_id === (int) $user->id
            || $this->hasRole($user, ['admin', 'admin_pesantren', 'client_admin', 'platform_admin', 'super_admin']);
    }

    private function sameClient(User $user, int $modelClientId): bool
    {
        $userClientId = $user->getAttribute('client_id');

        if ($userClientId === null) {
            return true;
        }

        if ((int) $userClientId === $modelClientId) {
            return true;
        }

        return method_exists($user, 'hasAccessToClient') && $user->hasAccessToClient($modelClientId);
    }

    private function isRole(User $user, string $targetRole): bool
    {
        if (method_exists($user, 'hasRole')) {
            return $user->hasRole($targetRole);
        }

        $role = $user->getAttribute('role');
        if ($role === null || $role === '') {
            return false;
        }

        $roleValue = $role instanceof \BackedEnum ? $role->value : (string) $role;

        return $roleValue === $targetRole;
    }

    private function hasRole(User $user, array $allowedRoles): bool
    {
        if (method_exists($user, 'hasAnyRole')) {
            return $user->hasAnyRole($allowedRoles);
        }

        $role = $user->getAttribute('role');
        if ($role === null || $role === '') {
            return false;
        }

        $roleValue = $role instanceof \BackedEnum ? $role->value : (string) $role;

        return in_array($roleValue, $allowedRoles, true);
    }
}
