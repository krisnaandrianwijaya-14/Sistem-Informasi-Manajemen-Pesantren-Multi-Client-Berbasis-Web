<?php

use App\Models\Dormitory;
use App\Models\Room;
use App\Models\RoomAssignment;
use App\Models\User;
use App\Models\WalletTransaction;
use App\Modules\Dormitory\Roles\Kamtib\Services\StudentQrService;
use App\Modules\Dormitory\Roles\WaliAsrama\Services\RoomAssignmentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;

uses(RefreshDatabase::class);

test('isolates dormitories and rooms strictly by client_id', function () {
    app()->instance('current_client_id', 1);
    $dormA = Dormitory::create([
        'client_id' => 1,
        'name' => 'Gedung Al-Farabi',
        'code' => 'GD-01',
        'gender' => 'putra',
    ]);
    Room::create([
        'client_id' => 1,
        'dormitory_id' => $dormA->id,
        'number' => '101',
        'floor' => 1,
        'capacity' => 6,
    ]);

    app()->instance('current_client_id', 2);
    Dormitory::create([
        'client_id' => 2,
        'name' => 'Gedung Khadijah',
        'code' => 'GD-02',
        'gender' => 'putri',
    ]);

    app()->instance('current_client_id', 1);
    expect(Dormitory::count())->toBe(1)
        ->and(Dormitory::first()->name)->toBe('Gedung Al-Farabi')
        ->and(Room::count())->toBe(1);
});

test('room with active assignment cannot be deleted and remains in database', function () {
    app()->instance('current_client_id', 1);

    $dormitory = Dormitory::create([
        'client_id' => 1,
        'name' => 'Gedung Pengujian',
        'code' => 'GD-TST',
        'gender' => 'putra',
    ]);

    $room = Room::create([
        'client_id' => 1,
        'dormitory_id' => $dormitory->id,
        'number' => '201',
        'floor' => 2,
        'capacity' => 4,
    ]);

    RoomAssignment::create([
        'client_id' => 1,
        'student_id' => 501,
        'room_id' => $room->id,
        'status' => RoomAssignment::STATUS_ACTIVE,
        'start_date' => today(),
    ]);

    $service = app(RoomAssignmentService::class);

    expect(fn () => $service->deleteRoom($room->id))
        ->toThrow(DomainException::class, 'masih memiliki santri aktif');

    expect(Room::withTrashed()->find($room->id))->not->toBeNull()
        ->and(Room::find($room->id))->not->toBeNull();
});

test('empty room or room whose residents have left can be deleted', function () {
    app()->instance('current_client_id', 1);

    $dormitory = Dormitory::create([
        'client_id' => 1,
        'name' => 'Gedung Kosong',
        'code' => 'GD-EMPTY',
        'gender' => 'putri',
    ]);

    $emptyRoom = Room::create([
        'client_id' => 1,
        'dormitory_id' => $dormitory->id,
        'number' => '301',
        'floor' => 3,
        'capacity' => 4,
    ]);

    app(RoomAssignmentService::class)->deleteRoom($emptyRoom->id);

    expect(Room::find($emptyRoom->id))->toBeNull();

    $releasedRoom = Room::create([
        'client_id' => 1,
        'dormitory_id' => $dormitory->id,
        'number' => '302',
        'floor' => 3,
        'capacity' => 4,
    ]);

    RoomAssignment::create([
        'client_id' => 1,
        'student_id' => 502,
        'room_id' => $releasedRoom->id,
        'status' => RoomAssignment::STATUS_ENDED,
        'start_date' => today()->subDays(2),
        'end_date' => today(),
    ]);

    app(RoomAssignmentService::class)->deleteRoom($releasedRoom->id);

    expect(Room::find($releasedRoom->id))->toBeNull();
});

test('student cards use dump-compatible tenant and qr columns', function () {
    expect(Schema::hasColumns('student_cards', [
        'tenant_id',
        'student_id',
        'qr_code',
        'issued_at',
        'revoked_at',
    ]))->toBeTrue();
});

test('canteen transactions support qr and cash payment methods without a wallet', function () {
    expect(Schema::hasColumns('wallet_transactions', ['payment_method', 'wallet_id']))
        ->toBeTrue();

    app()->instance('current_client_id', 1);
    $cashTransaction = WalletTransaction::create([
        'tenant_id' => 1,
        'wallet_id' => null,
        'reference_code' => 'CASH-TEST-001',
        'reference' => 'CASH-TEST-001',
        'type' => 'purchase',
        'amount' => 5000,
        'balance_before' => 0,
        'balance_after' => 0,
        'status' => 'completed',
        'payment_method' => 'cash',
        'description' => 'Snack & Minuman - Pembeli Tunai',
    ]);

    expect($cashTransaction->payment_method)->toBe('cash')
        ->and($cashTransaction->wallet_id)->toBeNull();
});

test('issuing a new qr card revokes previous active card and supports token regeneration', function () {
    $service = app(StudentQrService::class);

    $firstCard = $service->issueCard(
        clientId: 1,
        studentId: 101,
        studentName: 'Ahmad Zaki',
        studentNis: '20260101',
    );

    expect($firstCard->status)->toBe('active')
        ->and($service->resolveActiveCardByToken(1, $firstCard->qr_token))->not->toBeNull();

    $secondCard = $service->issueCard(
        clientId: 1,
        studentId: 101,
        studentName: 'Ahmad Zaki',
        studentNis: '20260101',
    );

    expect($firstCard->fresh()->status)->toBe('revoked')
        ->and($service->resolveActiveCardByToken(1, $firstCard->qr_token))->toBeNull()
        ->and($secondCard->status)->toBe('active');

    $oldToken = $secondCard->qr_token;
    $regenerated = $service->regenerateToken(1, $secondCard->id);

    expect($regenerated->qr_token)->not->toBe($oldToken)
        ->and($service->resolveActiveCardByToken(1, $oldToken))->toBeNull()
        ->and($service->resolveActiveCardByToken(1, $regenerated->qr_token))->not->toBeNull();
});

test('admin can access dormitory pages', function () {
    $user = User::factory()->create(['role' => 'admin']);

    $this->actingAs($user)->get(route('dormitory.admin.rooms'))->assertOk();
    $this->actingAs($user)->get(route('dormitory.admin.cards'))->assertOk();
    $this->actingAs($user)->get(route('dormitory.kamtib.leaves'))->assertOk();
    $this->actingAs($user)->get(route('dormitory.wali-santri.wallets'))->assertOk();
    $this->actingAs($user)->get(route('dormitory.kamtib.scanner'))->assertOk();
});
