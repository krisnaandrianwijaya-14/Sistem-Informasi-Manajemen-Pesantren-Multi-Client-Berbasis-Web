<?php

use App\Models\LeaveRequest;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('blocks cross-tenant and unauthorized guardian access via policies', function () {
    $guardianA = User::factory()->create();
    $guardianA->setRawAttributes(array_merge($guardianA->getAttributes(), [
        'client_id' => 1,
        'role' => 'wali_santri',
    ]), true);

    $guardianB = User::factory()->create();
    $guardianB->setRawAttributes(array_merge($guardianB->getAttributes(), [
        'client_id' => 1,
        'role' => 'wali_santri',
    ]), true);

    $adminTenant2 = User::factory()->create();
    $adminTenant2->setRawAttributes(array_merge($adminTenant2->getAttributes(), [
        'client_id' => 2,
        'role' => 'admin',
    ]), true);

    $walletA = Wallet::withoutGlobalScopes()->create([
        'client_id' => 1,
        'student_id' => 401,
        'student_name_snapshot' => 'Santri A',
        'guardian_user_id' => $guardianA->id,
        'balance' => 25000,
        'is_active' => true,
    ]);

    $leaveA = LeaveRequest::withoutGlobalScopes()->create([
        'client_id' => 1,
        'student_id' => 401,
        'student_name_snapshot' => 'Santri A',
        'guardian_user_id' => $guardianA->id,
        'permit_code' => 'IZN-2026-TEST01',
        'leave_type' => 'pulang',
        'destination' => 'Malang',
        'reason' => 'Keperluan keluarga',
        'start_at' => now()->addHour(),
        'end_at' => now()->addDay(),
        'status' => LeaveRequest::STATUS_SUBMITTED,
    ]);

    expect($guardianA->can('view', $walletA))->toBeTrue()
        ->and($guardianB->can('view', $walletA))->toBeFalse()
        ->and($adminTenant2->can('view', $walletA))->toBeFalse()
        ->and($guardianA->can('view', $leaveA))->toBeTrue()
        ->and($guardianB->can('view', $leaveA))->toBeFalse()
        ->and($guardianA->can('approve', $leaveA))->toBeFalse()
        ->and($adminTenant2->can('review', $leaveA))->toBeFalse();
});
