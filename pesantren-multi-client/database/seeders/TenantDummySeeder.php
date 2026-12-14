<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class TenantDummySeeder extends Seeder
{
    public function run(): void
    {
        $tenants = [
            [
                'name' => 'Pondok Pesantren Al-Ikhlas',
                'slug' => 'ponpes-al-ikhlas',
                'domain' => 'alikhlas',
            ],
            [
                'name' => 'Pondok Pesantren Darussalam',
                'slug' => 'ponpes-darussalam',
                'domain' => 'darussalam',
            ],
        ];

        $accounts = [
            ['role' => Role::ADMIN_PESANTREN, 'prefix' => 'admin'],
            ['role' => Role::WALI_ASRAMA, 'prefix' => 'asrama'],
            ['role' => Role::KAMTIB, 'prefix' => 'kamtib'],
            ['role' => Role::KASIR, 'prefix' => 'kasir'],
        ];

        $hasStatusColumn = Schema::hasColumn('clients', 'status');

foreach ($tenants as $tenantData) {
            $defaults = ['name' => $tenantData['name']];
            if ($hasStatusColumn) {
                $defaults['status'] = 'active';
            }

            $client = Client::updateOrCreate(
                ['slug' => $tenantData['slug']],
                $defaults
            );

            foreach ($accounts as $account) {
                $label = Role::labels()[$account['role']];
                $email = "{$account['prefix']}@{$tenantData['domain']}.test";

                $user = User::updateOrCreate(
                    ['email' => $email],
                    [
                        'name' => "{$label} - {$tenantData['name']}",
                        'password' => Hash::make('password'),
                        'role' => $account['role'],
                        'email_verified_at' => now(),
                    ]
                );

                $client->users()->syncWithoutDetaching([
                    $user->id => ['role' => $account['role']],
                ]);
            }
        }
    }
}
