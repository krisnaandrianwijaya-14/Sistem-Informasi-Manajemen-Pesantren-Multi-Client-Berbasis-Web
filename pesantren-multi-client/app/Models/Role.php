<?php

namespace App\Models;

class Role
{
    public const ADMIN_PESANTREN = 'admin_pesantren';
    public const WALI_ASRAMA = 'wali_asrama';
    public const KAMTIB = 'kamtib';
    public const KASIR = 'kasir';

    public static function labels(): array
    {
        return [
            self::ADMIN_PESANTREN => 'Admin Pesantren',
            self::WALI_ASRAMA => 'Wali Asrama',
            self::KAMTIB => 'Kamtib',
            self::KASIR => 'Kasir',
        ];
    }

    public static function tenantSlugs(): array
    {
        return array_keys(self::labels());
    }
}
