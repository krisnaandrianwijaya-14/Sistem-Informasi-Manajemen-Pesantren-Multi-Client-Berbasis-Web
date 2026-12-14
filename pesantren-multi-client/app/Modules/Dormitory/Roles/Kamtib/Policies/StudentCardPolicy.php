<?php

namespace App\Modules\Dormitory\Roles\Kamtib\Policies;

use App\Models\StudentCard;
use App\Models\User;

class StudentCardPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, StudentCard $card): bool
    {
        return $this->sameClient($user, (int) ($card->tenant_id ?: $card->client_id));
    }

    public function create(User $user): bool
    {
        return $this->hasRole($user, ['admin', 'admin_pesantren', 'client_admin', 'platform_admin', 'super_admin', 'wali_asrama']);
    }

    public function update(User $user, StudentCard $card): bool
    {
        return $this->sameClient($user, (int) ($card->tenant_id ?: $card->client_id))
            && $this->hasRole($user, ['admin', 'admin_pesantren', 'client_admin', 'platform_admin', 'super_admin', 'wali_asrama']);
    }

    public function revoke(User $user, StudentCard $card): bool
    {
        return $this->update($user, $card);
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
