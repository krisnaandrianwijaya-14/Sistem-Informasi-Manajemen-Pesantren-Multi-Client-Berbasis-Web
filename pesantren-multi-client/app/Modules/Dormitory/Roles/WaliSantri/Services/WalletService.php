<?php

namespace App\Modules\Dormitory\Roles\WaliSantri\Services;

use App\Models\Wallet;
use App\Models\WalletTopup;
use App\Models\WalletTransaction;
use App\Modules\Dormitory\Roles\Kamtib\Services\StudentQrService;
use DomainException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class WalletService
{
    public function __construct(
        private readonly StudentQrService $qrService
    ) {}

    public function getOrCreateWallet(
        int $clientId,
        int $studentId,
        ?string $studentName = null,
        ?string $studentNis = null,
        ?int $guardianUserId = null,
    ): Wallet {
        $wallet = Wallet::withoutGlobalScopes()->firstOrCreate(
            [
                'tenant_id' => $clientId,
                'student_id' => $studentId,
            ],
            [
                'student_name_snapshot' => $studentName,
                'student_nis_snapshot' => $studentNis,
                'guardian_user_id' => $guardianUserId,
                'balance' => 0,
                'is_active' => true,
            ]
        );

        if ($studentName && ! $wallet->student_name_snapshot) {
            $wallet->update(['student_name_snapshot' => $studentName]);
        }

        return $wallet;
    }

    public function requestTopUp(
        int $clientId,
        int $studentId,
        int $amount,
        ?int $guardianUserId = null,
        ?string $studentName = null,
        ?string $proofPath = null,
        string $paymentMethod = 'QRIS',
        ?string $description = null,
    ): WalletTransaction {
        $paymentChannel = match (strtolower($paymentMethod)) {
            'bca', 'transfer_bca', 'va_bca' => 'VA_BCA',
            'bri', 'transfer_bri', 'va_bri' => 'VA_BRI',
            'mandiri', 'transfer_mandiri', 'va_mandiri' => 'VA_MANDIRI',
            default => $paymentMethod === 'transfer_bank' ? 'QRIS' : strtoupper($paymentMethod),
        };

        return $this->instantTopUp(
            clientId: $clientId,
            studentId: $studentId,
            amount: $amount,
            paymentChannel: $paymentChannel,
            guardianUserId: $guardianUserId,
            studentName: $studentName,
            proofPath: $proofPath,
            description: $description,
        );
    }

    public function instantTopUp(
        int $clientId,
        int $studentId,
        int $amount,
        string $paymentChannel,
        ?int $guardianUserId = null,
        ?string $studentName = null,
        ?string $proofPath = null,
        ?string $description = null,
    ): WalletTransaction {
        if ($amount < 1000) {
            throw new DomainException('Nominal top-up minimal Rp 1.000.');
        }

        $allowedChannels = ['QRIS', 'VA_BCA', 'VA_BRI', 'VA_MANDIRI'];
        if (! in_array($paymentChannel, $allowedChannels, true)) {
            throw new DomainException('Metode pembayaran tidak valid.');
        }

        return DB::transaction(function () use (
            $clientId,
            $studentId,
            $amount,
            $paymentChannel,
            $guardianUserId,
            $studentName,
            $proofPath,
            $description
        ): WalletTransaction {
            $wallet = Wallet::withoutGlobalScopes()
                ->where('tenant_id', $clientId)
                ->where('student_id', $studentId)
                ->lockForUpdate()
                ->first();

            if (! $wallet) {
                $wallet = $this->getOrCreateWallet($clientId, $studentId, $studentName, null, $guardianUserId);
                $wallet = Wallet::withoutGlobalScopes()
                    ->where('tenant_id', $clientId)
                    ->where('student_id', $studentId)
                    ->lockForUpdate()
                    ->firstOrFail();
            }

            if (! $wallet->is_active) {
                throw new DomainException('Dompet digital santri sedang dibekukan.');
            }

            $topup = WalletTopup::withoutGlobalScopes()->create([
                'tenant_id' => $clientId,
                'wallet_id' => $wallet->id,
                'student_id' => $studentId,
                'submitted_by' => $guardianUserId ?: 0,
                'amount' => $amount,
                'proof_path' => $proofPath,
                'sender_note' => $description,
                'status' => 'approved',
                'verified_by' => $guardianUserId,
                'verified_at' => now(),
            ]);

            $before = (int) $wallet->balance;
            $after = $before + $amount;
            $wallet->update(['balance' => $after]);

            $reference = $this->generatePaymentReference();

            return WalletTransaction::withoutGlobalScopes()->create([
                'client_id' => $clientId,
                'tenant_id' => $clientId,
                'wallet_id' => $wallet->id,
                'topup_id' => $topup->id,
                'reference_code' => $reference,
                'reference' => $reference,
                'type' => 'topup',
                'amount' => $amount,
                'balance_before' => $before,
                'balance_after' => $after,
                'status' => 'completed',
                'payment_method' => $paymentChannel,
                'proof_path' => $proofPath,
                'description' => $description ?: 'Top-up saldo melalui payment gateway',
                'created_by' => $guardianUserId,
                'verified_by' => $guardianUserId,
                'verified_at' => now(),
            ]);
        });
    }

    public function approveTopUp(int $clientId, int $transactionId, int $verifierId): WalletTransaction
    {
        return DB::transaction(function () use ($clientId, $transactionId, $verifierId): WalletTransaction {
            $tx = WalletTransaction::withoutGlobalScopes()
                ->where('tenant_id', $clientId)
                ->where('id', $transactionId)
                ->lockForUpdate()
                ->firstOrFail();

            if ($tx->type !== 'topup' || $tx->status !== 'pending') {
                throw new DomainException('Transaksi top-up ini sudah diproses sebelumnya.');
            }

            $wallet = Wallet::withoutGlobalScopes()
                ->where('tenant_id', $clientId)
                ->where('id', $tx->wallet_id)
                ->lockForUpdate()
                ->firstOrFail();

            $before = (int) $wallet->balance;
            $after = $before + (int) $tx->amount;

            $wallet->update(['balance' => $after]);

            $tx->update([
                'balance_before' => $before,
                'balance_after' => $after,
                'status' => 'completed',
                'verified_by' => $verifierId,
                'verified_at' => now(),
            ]);

            if ($tx->topup_id) {
                WalletTopup::withoutGlobalScopes()
                    ->where('tenant_id', $clientId)
                    ->where('id', $tx->topup_id)
                    ->update([
                        'status' => 'completed',
                        'verified_by' => $verifierId,
                        'verified_at' => now(),
                    ]);
            }

            return $tx->fresh();
        });
    }

    public function rejectTopUp(int $clientId, int $transactionId, int $verifierId, string $reason): WalletTransaction
    {
        return DB::transaction(function () use ($clientId, $transactionId, $verifierId, $reason): WalletTransaction {
            $tx = WalletTransaction::withoutGlobalScopes()
                ->where('tenant_id', $clientId)
                ->where('id', $transactionId)
                ->lockForUpdate()
                ->firstOrFail();

            if ($tx->type !== 'topup' || $tx->status !== 'pending') {
                throw new DomainException('Transaksi top-up ini sudah diproses sebelumnya.');
            }

            $tx->update([
                'status' => 'rejected',
                'verified_by' => $verifierId,
                'verified_at' => now(),
                'rejection_reason' => $reason,
            ]);

            if ($tx->topup_id) {
                WalletTopup::withoutGlobalScopes()
                    ->where('tenant_id', $clientId)
                    ->where('id', $tx->topup_id)
                    ->update([
                        'status' => 'rejected',
                        'verified_by' => $verifierId,
                        'verified_at' => now(),
                        'review_note' => $reason,
                    ]);
            }

            return $tx->fresh();
        });
    }

    public function deductByQrToken(
        int $clientId,
        string $qrToken,
        int $amount,
        ?int $cashierUserId = null,
        string $description = 'Transaksi Kantin / Koperasi',
    ): WalletTransaction {
        $card = $this->qrService->resolveActiveCardByToken($clientId, $qrToken);

        if (! $card) {
            throw new DomainException('Kartu QR tidak valid, kedaluwarsa, atau sudah dinonaktifkan.');
        }

        return $this->deduct($clientId, (int) $card->student_id, $amount, $cashierUserId, $description);
    }

    public function deduct(
        int $clientId,
        int $studentId,
        int $amount,
        ?int $cashierUserId = null,
        string $description = 'Pembelian Kantin',
    ): WalletTransaction {
        if ($amount <= 0) {
            throw new DomainException('Nominal transaksi harus lebih dari Rp 0.');
        }

        return DB::transaction(function () use ($clientId, $studentId, $amount, $cashierUserId, $description): WalletTransaction {
            $wallet = Wallet::withoutGlobalScopes()
                ->where('tenant_id', $clientId)
                ->where('student_id', $studentId)
                ->lockForUpdate()
                ->first();

            if (! $wallet) {
                throw new DomainException('Dompet digital santri belum terdaftar.');
            }

            if (! $wallet->is_active) {
                throw new DomainException('Dompet digital santri sedang dibekukan.');
            }

            if ($wallet->balance < $amount) {
                throw new DomainException('Saldo E-Wallet tidak mencukupi (Sisa saldo: Rp '.number_format($wallet->balance, 0, ',', '.').').');
            }

            $before = (int) $wallet->balance;
            $after = $before - $amount;

            $wallet->update(['balance' => $after]);

            $reference = $this->generateReference('TRX');

            return WalletTransaction::withoutGlobalScopes()->create([
                'client_id' => $clientId,
                'tenant_id' => $clientId,
                'wallet_id' => $wallet->id,
                'reference_code' => $reference,
                'reference' => $reference,
                'type' => 'purchase',
                'amount' => $amount,
                'balance_before' => $before,
                'balance_after' => $after,
                'status' => 'completed',
                'payment_method' => 'qr',
                'description' => $description,
                'created_by' => $cashierUserId,
            ]);
        });
    }

    private function generateReference(string $prefix): string
    {
        return sprintf('%s-%s-%s', $prefix, now()->format('YmdHis'), strtoupper(Str::random(4)));
    }

    private function generatePaymentReference(): string
    {
        do {
            $reference = sprintf('PG-%s-%s', now()->format('Ymd'), strtoupper(Str::random(4)));
        } while (WalletTransaction::withoutGlobalScopes()->where(function ($query) use ($reference): void {
            $query->where('reference_code', $reference)->orWhere('reference', $reference);
        })->exists());

        return $reference;
    }
}
