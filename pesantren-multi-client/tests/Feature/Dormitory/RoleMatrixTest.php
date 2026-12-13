<?php

use App\Models\Dormitory;
use App\Models\LeaveRequest;
use App\Models\Room;
use App\Models\User;
use App\Models\Wallet;
use App\Modules\Dormitory\Roles\Kamtib\Services\StudentQrService;
use App\Modules\Dormitory\Roles\WaliAsrama\Services\RoomAssignmentService;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function makeLeave(int $studentId, string $status): LeaveRequest
{
    return LeaveRequest::create([
        'client_id' => 1, 'student_id' => $studentId, 'student_name_snapshot' => 'Santri '.$studentId,
        'permit_code' => 'IZN-'.uniqid(), 'leave_type' => 'keluar_sementara', 'destination' => 'Kota',
        'reason' => 'Keperluan keluarga', 'start_at' => now()->addHour(), 'end_at' => now()->addDay(), 'status' => $status,
    ]);
}

test('each role sees the right dashboard and pages', function (string $role, array $ok, array $forbidden) {
    $user = User::factory()->create(['role' => $role]);
    $this->actingAs($user)->get(route('dashboard'))->assertOk();
    foreach ($ok as $r) {
        $this->actingAs($user)->get(route($r))->assertOk();
    }
    foreach ($forbidden as $r) {
        $this->actingAs($user)->get(route($r))->assertForbidden();
    }
})->with([
    'wali asrama' => ['wali_asrama', ['dormitory.admin.rooms', 'dormitory.wali-asrama.assignments', 'dormitory.wali-asrama.attendance', 'dormitory.admin.cards', 'dormitory.kamtib.leaves'], ['dormitory.kamtib.scanner', 'dormitory.wali-santri.wallets', 'dormitory.wali-santri.wallet']],
    'pengasuh' => ['pengasuh', ['dormitory.kamtib.leaves'], ['dormitory.admin.rooms', 'dormitory.kamtib.scanner', 'dormitory.wali-santri.wallets']],
    'kamtib' => ['kamtib', ['dormitory.kamtib.leaves', 'dormitory.kamtib.scanner'], ['dormitory.admin.rooms', 'dormitory.wali-santri.wallets', 'dormitory.admin.cards']],
    'kasir' => ['kasir', ['dormitory.kasir-kantin.pos'], ['dormitory.kamtib.leaves', 'dormitory.admin.rooms', 'dormitory.wali-santri.wallets']],
    'wali santri' => ['wali_santri', ['dormitory.wali-santri.wallet', 'dormitory.wali-santri.parent-leaves'], ['dormitory.kamtib.leaves', 'dormitory.admin.rooms', 'dormitory.kamtib.scanner']],
    'admin' => ['admin', ['dormitory.admin.rooms', 'dormitory.kamtib.leaves', 'dormitory.wali-santri.wallets', 'dormitory.kamtib.scanner'], []],
]);

test('pengasuh only approves or rejects, never reviews or validates', function () {
    $leave = makeLeave(1, 'reviewed');
    $pengasuh = User::factory()->create(['role' => 'pengasuh']);
    expect($pengasuh->can('approve', $leave))->toBeTrue()
        ->and($pengasuh->can('reject', $leave))->toBeTrue()
        ->and($pengasuh->can('review', makeLeave(2, 'submitted')))->toBeFalse()
        ->and($pengasuh->can('validateKamtib', makeLeave(3, 'approved')))->toBeFalse()
        ->and($pengasuh->can('create', LeaveRequest::class))->toBeFalse();
});

test('kamtib only validates exits and returns, not approvals', function () {
    $kamtib = User::factory()->create(['role' => 'kamtib']);
    expect($kamtib->can('validateKamtib', makeLeave(1, 'approved')))->toBeTrue()
        ->and($kamtib->can('approve', makeLeave(2, 'reviewed')))->toBeFalse()
        ->and($kamtib->can('create', LeaveRequest::class))->toBeFalse();
});

test('scanner shows only the actors own mode', function () {
    $this->actingAs(User::factory()->create(['role' => 'kamtib']))->get(route('dormitory.kamtib.scanner'))
        ->assertSee('Scan Izin Keluar/Masuk')->assertDontSee('Mode Kasir Kantin')->assertDontSee('Mode Pos Kamtib');
    $this->actingAs(User::factory()->create(['role' => 'kasir']))->get(route('dormitory.kasir-kantin.pos'))
        ->assertSee('Scan Kasir Kantin')->assertDontSee('Mode Pos Kamtib');
    $this->actingAs(User::factory()->create(['role' => 'admin']))->get(route('dormitory.kamtib.scanner'))
        ->assertSee('Mode Pos Kamtib')->assertSee('Mode Kasir Kantin');
});

test('scan result shows the students biodata for kamtib and cashier', function () {
    $dorm = Dormitory::create(['client_id' => 1, 'code' => 'GZL', 'name' => 'Al-Ghazali', 'gender' => 'putra']);
    $room = Room::create(['client_id' => 1, 'dormitory_id' => $dorm->id, 'number' => '03', 'capacity' => 8]);
    app(RoomAssignmentService::class)->assign($room->id, 1, 'Ahmad Fauzi');
    $card = app(StudentQrService::class)->issueCard(1, 1, 'Ahmad Fauzi', '2026001');
    Wallet::create(['client_id' => 1, 'student_id' => 1, 'student_name_snapshot' => 'Ahmad Fauzi', 'balance' => 25000, 'is_active' => true]);

    Livewire\Livewire::actingAs(User::factory()->create(['role' => 'kasir']))->test('pages::dormitory.kamtib.scanner')
        ->set('manualToken', $card->qr_token)->call('processToken')
        ->assertSee('Ahmad Fauzi')->assertSee('2026001')->assertSee('Al-Ghazali')->assertSee('25.000');

    $leave = makeLeave(1, 'approved');
    $leave->update(['start_at' => now()->subHour(), 'end_at' => now()->addHours(5)]);
    Livewire\Livewire::actingAs(User::factory()->create(['role' => 'kamtib']))->test('pages::dormitory.kamtib.scanner')
        ->set('manualToken', $leave->permit_code)->call('processToken')
        ->assertSee('Izin Valid')->assertSee('Validasi Keluar Gerbang')->assertSee('Kamar 03');
});
