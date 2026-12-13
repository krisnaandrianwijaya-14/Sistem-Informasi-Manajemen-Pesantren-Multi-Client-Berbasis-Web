<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /** email => [role, nama tampilan] */
    private const ACCOUNTS = [
        'admin@example.com' => ['admin', 'Admin Pesantren'],
        'wali_asrama@example.com' => ['wali_asrama', 'Wali Asrama'],
        'pengasuh@example.com' => ['pengasuh', 'Pengasuh'],
        'kamtib@example.com' => ['kamtib', 'Petugas Kamtib'],
        'kasir@example.com' => ['kasir', 'Kasir Kantin'],
        'wali_santri@example.com' => ['wali_santri', 'Wali Santri'],
    ];

    public function run(): void
    {
        // Akun bawaan "Test User" (test@example.com) diubah menjadi akun admin yang jelas.
        $legacy = User::where('email', 'test@example.com')->first();
        if ($legacy && ! User::where('email', 'admin@example.com')->exists()) {
            $legacy->forceFill(['email' => 'admin@example.com'])->save();
        }

        foreach (self::ACCOUNTS as $email => [$role, $name]) {
            $user = User::firstOrNew(['email' => $email]);
            if (! $user->exists) {
                $user->password = 'password';
            }
            $user->forceFill(['name' => $name, 'role' => $role, 'client_id' => 1, 'email_verified_at' => now()])->save();
        }
    }
}
