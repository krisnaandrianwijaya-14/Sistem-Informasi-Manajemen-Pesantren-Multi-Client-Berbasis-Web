<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PlatformAdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'superadmin@pesantren.id'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password'),
                'role' => 'platform_admin',
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );
    }
}