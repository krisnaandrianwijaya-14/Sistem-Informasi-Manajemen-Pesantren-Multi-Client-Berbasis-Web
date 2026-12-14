<?php

namespace App\Modules\Dormitory\Roles\Admin\Policies;

use App\Models\Room;
use App\Models\User;

class RoomPolicy
{
    public function delete(User $user, Room $room): bool
    {
        $userClientId = $user->getAttribute('client_id');
        $sameClient = $userClientId === null
            || (int) $userClientId === (int) $room->client_id;

        if (! $sameClient) {
            return false;
        }

        $role = $user->getAttribute('role');
        $roleValue = $role instanceof \BackedEnum ? $role->value : (string) $role;

        return in_array($roleValue, ['admin', 'admin_pesantren', 'client_admin', 'super_admin', 'wali_asrama'], true);
    }
}
