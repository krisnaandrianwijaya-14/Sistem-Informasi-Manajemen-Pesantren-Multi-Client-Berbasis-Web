<?php

use App\Models\DormAttendance;
use App\Models\Dormitory;
use App\Models\Room;
use App\Models\User;
use App\Modules\Dormitory\Roles\WaliAsrama\Services\DormAttendanceService;
use App\Modules\Dormitory\Roles\WaliAsrama\Services\RoomAssignmentService;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function makeRoom(int $capacity = 2, string $number = '01'): Room
{
    $dorm = Dormitory::firstOrCreate(['client_id' => 1, 'code' => 'GZL'], ['name' => 'Al-Ghazali', 'gender' => 'putra']);

    return Room::create(['client_id' => 1, 'dormitory_id' => $dorm->id, 'number' => $number, 'capacity' => $capacity]);
}

test('a student can only have one active room', function () {
    $service = app(RoomAssignmentService::class);
    $a = makeRoom(2, '01');
    $b = makeRoom(2, '02');

    $service->assign($a->id, 10, 'Ahmad');

    expect(fn () => $service->assign($b->id, 10, 'Ahmad'))->toThrow(DomainException::class);
    expect(fn () => $service->assign($a->id, 10, 'Ahmad'))->toThrow(DomainException::class);
});

test('room capacity cannot be exceeded', function () {
    $service = app(RoomAssignmentService::class);
    $room = makeRoom(1);

    $service->assign($room->id, 1, 'Ahmad');

    expect(fn () => $service->assign($room->id, 2, 'Budi'))->toThrow(DomainException::class);
    expect($room->fresh()->status)->toBe('full');
});

test('moving a student closes the old assignment and respects target capacity', function () {
    $service = app(RoomAssignmentService::class);
    $a = makeRoom(2, '01');
    $b = makeRoom(1, '02');

    $service->assign($a->id, 1, 'Ahmad');
    $service->assign($b->id, 2, 'Budi');

    expect(fn () => $service->move(1, $b->id))->toThrow(DomainException::class);

    $b->activeAssignments()->first()->update(['status' => 'ended']);
    $service->move(1, $b->id);

    expect($a->activeAssignments()->count())->toBe(0)
        ->and($b->activeAssignments()->count())->toBe(1);
});

test('recapitulates dormitory attendance accurately per student and room', function () {
    app()->instance('current_client_id', 1);

    $dorm = Dormitory::create([
        'client_id' => 1,
        'name' => 'Gedung Rekap',
        'code' => 'GD-RKP',
        'gender' => 'putra',
    ]);
    $room = Room::create([
        'client_id' => 1,
        'dormitory_id' => $dorm->id,
        'number' => '401',
        'floor' => 4,
        'capacity' => 6,
    ]);

    foreach ([
        ['date' => '2026-12-01', 'status' => 'present'],
        ['date' => '2026-12-02', 'status' => 'late'],
        ['date' => '2026-12-03', 'status' => 'permission'],
        ['date' => '2026-12-04', 'status' => 'sick'],
        ['date' => '2026-12-05', 'status' => 'absent'],
    ] as $item) {
        DormAttendance::create([
            'tenant_id' => 1,
            'client_id' => 1,
            'student_id' => 601,
            'student_name_snapshot' => 'Fahmi Rekap',
            'room_id' => $room->id,
            'session' => 'malam',
            'status' => $item['status'],
            'date' => $item['date'],
        ]);
    }

    $service = app(DormAttendanceService::class);
    $studentRecap = $service->recapitulateByStudent(
        1,
        '2026-12-01',
        '2026-12-31',
        $room->id,
        601,
    );
    $roomRecap = $service->recapitulateByRoom(
        1,
        '2026-12-01',
        '2026-12-31',
        $room->id,
    );

    expect($studentRecap)->toHaveCount(1)
        ->and($studentRecap[0]['hadir'])->toBe(1)
        ->and($studentRecap[0]['terlambat'])->toBe(1)
        ->and($studentRecap[0]['izin'])->toBe(1)
        ->and($studentRecap[0]['sakit'])->toBe(1)
        ->and($studentRecap[0]['alpa'])->toBe(1)
        ->and($studentRecap[0]['total'])->toBe(5)
        ->and($roomRecap)->toHaveCount(1)
        ->and($roomRecap[0]['total'])->toBe(5);
});

test('dormitory attendance recapitulation is isolated by tenant', function () {
    app()->instance('current_client_id', 1);

    $dormA = Dormitory::create([
        'client_id' => 1,
        'name' => 'Gedung Tenant A',
        'code' => 'GD-A-RKP',
        'gender' => 'putra',
    ]);
    $roomA = Room::create([
        'client_id' => 1,
        'dormitory_id' => $dormA->id,
        'number' => '501',
        'capacity' => 4,
    ]);

    DormAttendance::create([
        'tenant_id' => 1,
        'client_id' => 1,
        'student_id' => 701,
        'room_id' => $roomA->id,
        'session' => 'malam',
        'status' => 'present',
        'date' => '2026-12-10',
    ]);

    app()->instance('current_client_id', 2);
    $dormB = Dormitory::create([
        'client_id' => 2,
        'name' => 'Gedung Tenant B',
        'code' => 'GD-B-RKP',
        'gender' => 'putri',
    ]);
    $roomB = Room::create([
        'client_id' => 2,
        'dormitory_id' => $dormB->id,
        'number' => '502',
        'capacity' => 4,
    ]);

    DormAttendance::create([
        'tenant_id' => 2,
        'client_id' => 2,
        'student_id' => 702,
        'room_id' => $roomB->id,
        'session' => 'malam',
        'status' => 'absent',
        'date' => '2026-12-10',
    ]);

    $service = app(DormAttendanceService::class);
    $tenantBRecap = $service->recapitulateByStudent(
        2,
        '2026-12-01',
        '2026-12-31',
    );

    expect($tenantBRecap)->toHaveCount(1)
        ->and($tenantBRecap[0]['student_id'])->toBe(702)
        ->and($tenantBRecap[0]['alpa'])->toBe(1)
        ->and($tenantBRecap[0]['hadir'])->toBe(0);

    $tenantARecap = $service->recapitulateByStudent(
        1,
        '2026-12-01',
        '2026-12-31',
    );

    expect($tenantARecap)->toHaveCount(1)
        ->and($tenantARecap[0]['student_id'])->toBe(701);
});

test('pages are limited by role', function () {
    $wali = User::factory()->create(['role' => 'wali_santri']);
    $kamtib = User::factory()->create(['role' => 'kamtib']);
    $kasir = User::factory()->create(['role' => 'kasir']);
    $asrama = User::factory()->create(['role' => 'wali_asrama']);

    $this->actingAs($wali)->get(route('dormitory.admin.rooms'))->assertForbidden();
    $this->actingAs($wali)->get(route('dormitory.kamtib.scanner'))->assertForbidden();
    $this->actingAs($kamtib)->get(route('dormitory.wali-santri.wallets'))->assertForbidden();
    $this->actingAs($kamtib)->get(route('dormitory.kamtib.scanner'))->assertOk();
    $this->actingAs($kasir)->get(route('dormitory.kasir-kantin.pos'))->assertOk();
    $this->actingAs($kasir)->get(route('dormitory.wali-asrama.assignments'))->assertForbidden();
    $this->actingAs($asrama)->get(route('dormitory.wali-asrama.assignments'))->assertOk();
    $this->actingAs($asrama)->get(route('dormitory.wali-asrama.attendance'))->assertOk();
    $this->actingAs($asrama)->get(route('dormitory.kamtib.scanner'))->assertForbidden();
});

test('assignment and manual attendance pages work end to end', function () {
    $asrama = User::factory()->create(['role' => 'wali_asrama']);
    $room = makeRoom(2);
    $this->actingAs($asrama);

    Livewire\Livewire::test('pages::dormitory.wali-asrama.assignments')
        ->set('roomId', $room->id)->set('studentId', '5')->set('studentName', 'Fauzan')
        ->call('assign')->assertSet('ok', true);

    Livewire\Livewire::test('pages::dormitory.wali-asrama.attendance')
        ->set('roomId', $room->id)->set('status.5', 'sick')->call('save');

    expect(DormAttendance::where('student_id', 5)->value('status'))->toBe('sick');
});
