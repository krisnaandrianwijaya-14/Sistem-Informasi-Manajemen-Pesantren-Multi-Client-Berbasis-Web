<?php

namespace App\Modules\Dormitory\Roles\KasirKantin\Services;

use App\Models\CanteenStock;
use App\Models\WalletTransaction;
use App\Modules\Dormitory\Roles\WaliSantri\Services\WalletService;
use DomainException;
use Illuminate\Support\Facades\DB;

class CashierPosService
{
    public function __construct(
        private readonly WalletService $walletService,
    ) {}

    public function chargeQr(
        int $clientId,
        string $qrToken,
        int $amount,
        int $cashierUserId,
        string $description,
    ): WalletTransaction {
        return $this->walletService->deductByQrToken(
            $clientId,
            $qrToken,
            $amount,
            $cashierUserId,
            $description,
        );
    }

    public function chargeCash(
        int $clientId,
        int $amount,
        int $cashierUserId,
        string $description,
    ): WalletTransaction {
        if ($amount <= 0) {
            throw new DomainException('Nominal transaksi tunai harus lebih dari Rp 0.');
        }

        return DB::transaction(function () use ($clientId, $amount, $cashierUserId, $description): WalletTransaction {
            $reference = 'CSH-'.$clientId.'-'.now()->format('YmdHis').'-'.strtoupper(substr(bin2hex(random_bytes(4)), 0, 8));

            return WalletTransaction::create([
                'tenant_id' => $clientId,
                'client_id' => $clientId,
                'wallet_id' => null,
                'reference_code' => $reference,
                'reference' => $reference,
                'type' => 'purchase',
                'amount' => $amount,
                'balance_before' => 0,
                'balance_after' => 0,
                'status' => 'completed',
                'payment_method' => 'cash',
                'description' => $description,
                'created_by' => $cashierUserId,
                'verified_by' => $cashierUserId,
                'verified_at' => now(),
            ]);
        });
    }

    public function revenueSummary(int $clientId): array
    {
        $query = WalletTransaction::withoutGlobalScopes()
            ->where('tenant_id', $clientId)
            ->where('type', 'purchase')
            ->where('status', 'completed');

        return [
            'qr' => (int) (clone $query)->where('payment_method', 'qr')->sum('amount'),
            'cash' => (int) (clone $query)->where('payment_method', 'cash')->sum('amount'),
            'total' => (int) (clone $query)->sum('amount'),
        ];
    }

    public function stockItems(int $clientId)
    {
        return CanteenStock::withoutGlobalScopes()
            ->where('tenant_id', $clientId)
            ->orderBy('category')
            ->orderBy('name')
            ->get();
    }
}
