<?php

use App\Models\Dormitory;
use App\Models\LeaveRequest;
use App\Models\Room;
use App\Models\RoomAssignment;
use App\Models\StudentCard;
use App\Models\User;
use App\Models\Wallet;
use App\Modules\Dormitory\Roles\Kamtib\Services\StudentQrService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

function userWith(string $role, array $extra = []): User
{
    return User::factory()->create(['role' => $role] + $extra);
}

function leave(int $studentId, string $status, ?User $guardian = null): LeaveRequest
{
    return LeaveRequest::create([
        'client_id' => 1, 'student_id' => $studentId, 'student_name_snapshot' => 'Santri '.$studentId,
        'guardian_user_id' => $guardian?->id, 'permit_code' => 'IZN-'.uniqid(), 'leave_type' => 'keluar_sementara',
        'destination' => 'Kota', 'reason' => 'Keperluan keluarga', 'start_at' => now()->addHour(), 'end_at' => now()->addDay(), 'status' => $status,
    ]);
}

test('wali santri only sees their own child', function () {
    $a = userWith('wali_santri');
    $b = userWith('wali_santri');
    Wallet::create(['client_id' => 1, 'student_id' => 1, 'student_name_snapshot' => 'Anak A', 'guardian_user_id' => $a->id, 'balance' => 0]);
    Wallet::create(['client_id' => 1, 'student_id' => 2, 'student_name_snapshot' => 'Anak B', 'guardian_user_id' => $b->id, 'balance' => 0]);

    expect($a->can('view-santri', 1))->toBeTrue()
        ->and($a->can('view-santri', 2))->toBeFalse()
        ->and($b->can('view-santri', 1))->toBeFalse();
});

test('other roles get least-privilege access to a student', function () {
    $dorm = Dormitory::create(['client_id' => 1, 'code' => 'GZL', 'name' => 'Al-Ghazali', 'gender' => 'putra']);
    $room = Room::create(['client_id' => 1, 'dormitory_id' => $dorm->id, 'number' => '01', 'capacity' => 4]);
    RoomAssignment::create(['client_id' => 1, 'student_id' => 1, 'room_id' => $room->id, 'status' => 'active', 'start_date' => today()]);

    expect(userWith('admin')->can('view-santri', 99))->toBeTrue()
        ->and(userWith('wali_asrama')->can('view-santri', 1))->toBeTrue()
        ->and(userWith('wali_asrama')->can('view-santri', 2))->toBeFalse()
        ->and(userWith('kasir')->can('view-santri', 1))->toBeFalse()
        ->and(userWith('kamtib')->can('view-santri', 1))->toBeFalse();

    leave(1, 'approved');
    expect(userWith('kamtib')->can('view-santri', 1))->toBeTrue();
});

test('qr card actions are limited by role and tenant', function () {
    $card = app(StudentQrService::class)->issueCard(1, 1, 'Ahmad');

    expect(userWith('wali_asrama')->can('update', $card))->toBeTrue()
        ->and(userWith('wali_santri')->can('create', StudentCard::class))->toBeFalse()
        ->and(userWith('wali_santri')->can('revoke', $card))->toBeFalse()
        ->and(userWith('kasir')->can('update', $card))->toBeFalse()
        ->and(userWith('wali_asrama', ['client_id' => 2])->can('update', $card))->toBeFalse();
});

test('wallet permissions are separated per actor', function () {
    $wali = userWith('wali_santri');
    $other = userWith('wali_santri');
    $wallet = Wallet::create(['client_id' => 1, 'student_id' => 1, 'student_name_snapshot' => 'Ahmad', 'guardian_user_id' => $wali->id, 'balance' => 5000, 'is_active' => true]);

    expect($wali->can('requestTopUp', $wallet))->toBeTrue()
        ->and($other->can('requestTopUp', $wallet))->toBeFalse()
        ->and($wali->can('verifyTopUp', $wallet))->toBeFalse()
        ->and(userWith('wali_asrama')->can('verifyTopUp', $wallet))->toBeFalse()
        ->and(userWith('admin')->can('verifyTopUp', $wallet))->toBeTrue()
        ->and(userWith('kasir')->can('deduct', $wallet))->toBeTrue()
        ->and(userWith('kasir')->can('verifyTopUp', $wallet))->toBeFalse();
});

test('only the right actor can change leave status at each stage', function () {
    $reviewed = leave(1, 'reviewed');
    $approved = leave(2, 'approved');

    expect(userWith('wali_asrama')->can('approve', $reviewed))->toBeFalse()
        ->and(userWith('admin')->can('approve', $reviewed))->toBeTrue()
        ->and(userWith('kamtib')->can('validateKamtib', $reviewed))->toBeFalse()
        ->and(userWith('kamtib')->can('validateKamtib', $approved))->toBeTrue()
        ->and(userWith('wali_asrama')->can('validateKamtib', $approved))->toBeFalse();
});

test('components refuse actions the actor is not allowed to do', function () {
    $card = app(StudentQrService::class)->issueCard(1, 1, 'Ahmad');
    Livewire::actingAs(userWith('wali_santri'))->test('pages::dormitory.admin.cards')
        ->call('revokeCard', $card->id)->assertForbidden();
    expect($card->fresh()->status)->toBe('active');

    $leave = leave(1, 'reviewed');
    Livewire::actingAs(userWith('wali_asrama'))->test('pages::dormitory.kamtib.leaves')
        ->set('selectedLeaveId', $leave->id)->set('pendingAction', 'approve')
        ->call('processDecision')->assertForbidden();
    expect($leave->fresh()->status)->toBe('reviewed');
});
