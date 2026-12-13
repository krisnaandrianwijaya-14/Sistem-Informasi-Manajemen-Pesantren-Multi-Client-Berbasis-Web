<?php

namespace Database\Seeders;

use App\Models\Dormitory;
use App\Models\Room;
use App\Models\StudentCard;
use App\Models\User;
use App\Models\Wallet;
use App\Modules\Dormitory\Roles\Kamtib\Services\StudentQrService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(RoleSeeder::class);
        $wali = User::where('email', 'wali_santri@example.com')->firstOrFail();
        $pengasuh = User::where('email', 'pengasuh@example.com')->first();

        if ($pengasuh) {
            $phoneColumns = array_values(array_filter([
                'phone',
                'phone_number',
                'whatsapp',
                'whatsapp_number',
                'wa_number',
                'telepon',
            ], fn (string $column): bool => Schema::hasColumn('users', $column)));

            foreach ($phoneColumns as $column) {
                $pengasuh->forceFill([$column => '6287818731472'])->save();
            }
        }

        $dorm = Dormitory::withTrashed()->firstOrCreate(
            ['client_id' => 1, 'code' => 'GZL'],
            ['name' => 'Al-Ghazali', 'gender' => 'putra'],
        );
        Room::withTrashed()->firstOrCreate(['client_id' => 1, 'dormitory_id' => $dorm->id, 'number' => '03']);

        $card = StudentCard::where('student_id', 1)->where('status', 'active')->first()
            ?? app(StudentQrService::class)->issueCard(1, 1, 'Santri Contoh', '2026001');

        Wallet::firstOrCreate(
            ['client_id' => 1, 'student_id' => 1],
            ['student_name_snapshot' => 'Santri Contoh', 'guardian_user_id' => $wali->id, 'balance' => 50000],
        );

        $this->command?->info('Token QR uji: '.$card->qr_token);
    }
}
