<?php

use App\Models\User;
use App\Models\WalletTopup;
use App\Modules\Dormitory\Roles\Kamtib\Services\StudentQrService;
use App\Modules\Dormitory\Roles\WaliAsrama\Services\DormAttendanceService;
use App\Modules\Dormitory\Roles\WaliSantri\Services\WalletService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;

uses(RefreshDatabase::class);

test('wallet tables use dump-compatible tenant and top-up columns', function () {
    expect(Schema::hasColumns('wallets', [
        'tenant_id',
        'student_id',
        'balance',
    ]))->toBeTrue()
        ->and(Schema::hasColumns('wallet_topups', [
            'tenant_id',
            'wallet_id',
            'student_id',
            'submitted_by',
            'amount',
            'proof_path',
            'status',
            'verified_by',
            'verified_at',
            'review_note',
        ]))->toBeTrue()
        ->and(Schema::hasColumns('wallet_transactions', [
            'tenant_id',
            'wallet_id',
            'type',
            'amount',
            'reference',
            'balance_after',
        ]))->toBeTrue();
});

test('wallet top-up is stored in wallet_topups and legacy transaction mirror', function () {
    $guardian = User::factory()->create();
    $walletService = app(WalletService::class);

    $mirror = $walletService->requestTopUp(
        clientId: 1,
        studentId: 303,
        amount: 25000,
        guardianUserId: $guardian->id,
        studentName: 'Yusuf Maulana',
    );

    $topup = WalletTopup::withoutGlobalScopes()->findOrFail($mirror->topup_id);

    expect($topup->tenant_id)->toBe(1)
        ->and($topup->student_id)->toBe(303)
        ->and($topup->amount)->toBe(25000)
        ->and($topup->status)->toBe('approved')
        ->and($mirror->status)->toBe('completed')
        ->and($mirror->proof_path)->toBeNull()
        ->and($mirror->reference_code)->toStartWith('PG-')
        ->and($mirror->wallet->fresh()->balance)->toBe(25000);
});

test('verifies top-up and deducts wallet balance atomically without allowing negative balance', function () {
    $guardian = User::factory()->create();
    $admin = User::factory()->create();
    $cashier = User::factory()->create();

    $qrService = app(StudentQrService::class);
    $walletService = app(WalletService::class);

    $card = $qrService->issueCard(1, 301, 'Nabil Al-Mubarok', '20260301');

    $topUpTx = $walletService->requestTopUp(
        clientId: 1,
        studentId: 301,
        amount: 50000,
        guardianUserId: $guardian->id,
        studentName: 'Nabil Al-Mubarok',
    );

    expect($topUpTx->status)->toBe('completed')
        ->and($topUpTx->wallet->fresh()->balance)->toBe(50000);

    $purchaseTx = $walletService->deductByQrToken(
        clientId: 1,
        qrToken: $card->qr_token,
        amount: 15000,
        cashierUserId: $cashier->id,
        description: 'Nasi Goreng Kantin',
    );

    expect($purchaseTx->balance_before)->toBe(50000)
        ->and($purchaseTx->balance_after)->toBe(35000)
        ->and($topUpTx->wallet->fresh()->balance)->toBe(35000);

    // Transaksi melebihi sisa saldo (35.000) harus ditolak
    expect(fn () => $walletService->deductByQrToken(1, $card->qr_token, 40000, $cashier->id))
        ->toThrow(DomainException::class);

    expect($topUpTx->wallet->fresh()->balance)->toBe(35000);
});

test('records dormitory attendance idempotently via qr token', function () {
    $ustadz = User::factory()->create();
    $qrService = app(StudentQrService::class);
    $attendanceService = app(DormAttendanceService::class);

    $card = $qrService->issueCard(1, 302, 'Ilham Maulana', '20260302');

    $firstScan = $attendanceService->recordByQrToken(1, $card->qr_token, 'malam', 'present', null, $ustadz->id);
    $secondScan = $attendanceService->recordByQrToken(1, $card->qr_token, 'malam', 'late', null, $ustadz->id);

    expect($firstScan->id)->toBe($secondScan->id)
        ->and($secondScan->status)->toBe('late');
});
