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

expect($topup->status)->toBe('pending')
    ->and($mirror->status)->toBe('pending')
    ->and($mirror->balance_before)->toBe(0)
    ->and($mirror->balance_after)->toBe(0)
    ->and($mirror->wallet->fresh()->balance)->toBe(0);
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


    // Pengajuan top-up belum boleh menambah saldo.
    expect($topUpTx->status)->toBe('pending')
        ->and($topUpTx->wallet->fresh()->balance)->toBe(0);

    // Admin menyetujui pengajuan.
    $approvedTopUpTx = $walletService->approveTopUp(
        clientId: 1,
        transactionId: $topUpTx->id,
        verifierId: $admin->id,
    );

    // Setelah disetujui, saldo baru bertambah.
    expect($approvedTopUpTx->status)->toBe('completed')
        ->and($approvedTopUpTx->wallet->fresh()->balance)->toBe(50000);


// Transaksi 40.000 berhasil (saldo 50.000 cukup)
$purchaseTx = $walletService->deductByQrToken(1, $card->qr_token, 40000, $cashier->id);

expect($purchaseTx->status)->toBe('completed')
    ->and($purchaseTx->amount)->toBe(40000)
    ->and($topUpTx->wallet->fresh()->balance)->toBe(10000);

// Transaksi berikutnya melebihi sisa saldo (10.000) harus ditolak
expect(fn () => $walletService->deductByQrToken(1, $card->qr_token, 15000, $cashier->id))
    ->toThrow(DomainException::class);

expect($topUpTx->wallet->fresh()->balance)->toBe(10000);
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
