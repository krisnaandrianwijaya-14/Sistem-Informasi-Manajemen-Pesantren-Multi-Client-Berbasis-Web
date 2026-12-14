<?php

namespace App\Models;

use App\Concerns\ScopedToClient;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Wallet extends Model
{
    use HasFactory;
    use ScopedToClient;

    protected $fillable = [
        'client_id',
        'tenant_id',
        'student_id',
        'student_name_snapshot',
        'student_nis_snapshot',
        'guardian_user_id',
        'balance',
        'daily_limit',
        'is_active',
    ];

    protected static function booted(): void
    {
        static::creating(function (Wallet $wallet): void {
            $tenantId = $wallet->tenant_id ?: $wallet->client_id ?: ScopedToClient::currentClientId();
            $wallet->tenant_id = (int) $tenantId;
            $wallet->client_id = (int) $tenantId;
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
        'balance' => 'integer',
        'daily_limit' => 'integer',
        'is_active' => 'boolean',
    ];

    public function transactions(): HasMany
    {
        return $this->hasMany(WalletTransaction::class)->latest('id');
    }

    public function displayStudentName(): string
    {
        return $this->student_name_snapshot ?: "Santri #{$this->student_id}";
    }
}
