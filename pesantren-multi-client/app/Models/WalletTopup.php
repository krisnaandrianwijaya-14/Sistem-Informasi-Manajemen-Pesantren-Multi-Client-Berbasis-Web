<?php

namespace App\Models;

use App\Concerns\ScopedToClient;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WalletTopup extends Model
{
    use HasFactory;

    protected $fillable = [
        'tenant_id',
        'wallet_id',
        'student_id',
        'submitted_by',
        'amount',
        'proof_path',
        'sender_note',
        'status',
        'verified_by',
        'verified_at',
        'review_note',
    ];

    protected $casts = [
        'amount' => 'integer',
        'verified_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (WalletTopup $topup): void {
            $topup->tenant_id = (int) ($topup->tenant_id ?: ScopedToClient::currentClientId());
        });

        static::addGlobalScope('tenant', function (Builder $builder): void {
            $tenantId = ScopedToClient::currentClientId();
            $builder->where(
                $builder->getModel()->getTable().'.tenant_id',
                $tenantId
            );
        });
    }

    public function wallet(): BelongsTo
    {
        return $this->belongsTo(Wallet::class);
    }

    public function submitter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}
