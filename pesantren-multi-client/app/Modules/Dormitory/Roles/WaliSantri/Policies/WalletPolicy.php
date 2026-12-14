<?php

namespace App\Modules\Dormitory\Roles\WaliSantri\Policies;

use App\Models\User;
use App\Models\Wallet;

class WalletPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Wallet $wallet): bool
    {
        if (! $this->sameClient($user, (int) ($wallet->tenant_id ?: $wallet->client_id))) {
            return false;
        }

        if ($this->isRole($user, 'wali_santri')) {
            return (int) $wallet->guardian_user_id === (int) $user->id;
        }

        return true;
    }

    public function requestTopUp(User $user, Wallet $wallet): bool
    {
        if (! $this->sameClient($user, (int) ($wallet->tenant_id ?: $wallet->client_id))) {
            return false;
        }

        if ($this->isRole($user, 'wali_santri')) {
            return $wallet->guardian_user_id === null
                || (int) $wallet->guardian_user_id === (int) $user->id;
        }

        return $this->hasRole($user, ['admin', 'admin_pesantren', 'client_admin', 'platform_admin', 'super_admin']);
    }

    public function verifyTopUp(User $user, Wallet $wallet): bool
    {
        return $this->sameClient($user, (int) ($wallet->tenant_id ?: $wallet->client_id))
            && $this->hasRole($user, ['admin', 'admin_pesantren', 'client_admin', 'platform_admin', 'super_admin']);
    }

    public function deduct(User $user, Wallet $wallet): bool
    {
        return $this->sameClient($user, (int) ($wallet->tenant_id ?: $wallet->client_id))
            && $wallet->is_active
            && $this->hasRole($user, ['admin', 'admin_pesantren', 'client_admin', 'platform_admin', 'super_admin', 'kasir']);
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
