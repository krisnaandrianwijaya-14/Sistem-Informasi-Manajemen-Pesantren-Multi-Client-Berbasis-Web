<?php

namespace App\Models;

use App\Concerns\ScopedToClient;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WalletTransaction extends Model
{
    use HasFactory;
    use ScopedToClient;

    protected $fillable = [
        'client_id',
        'tenant_id',
        'wallet_id',
        'topup_id',
        'reference_code',
        'reference',
        'type',
        'amount',
        'balance_before',
        'balance_after',
        'status',
        'payment_method',
        'proof_path',
        'description',
        'created_by',
        'verified_by',
        'verified_at',
        'rejection_reason',
    ];

    protected static function booted(): void
    {
        static::creating(function (WalletTransaction $transaction): void {
            $tenantId = $transaction->tenant_id ?: $transaction->client_id ?: ScopedToClient::currentClientId();
            $transaction->tenant_id = (int) $tenantId;
            $transaction->client_id = (int) $tenantId;
        });

        static::addGlobalScope('tenant', function (Builder $builder): void {
            $tenantId = ScopedToClient::currentClientId();
            $builder->where(
                $builder->getModel()->getTable().'.tenant_id',
                $tenantId
            );
        });
    }

    protected $casts = [
        'amount' => 'integer',
        'balance_before' => 'integer',
        'balance_after' => 'integer',
        'verified_at' => 'datetime',
    ];

    public function wallet(): BelongsTo
    {
        return $this->belongsTo(Wallet::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
