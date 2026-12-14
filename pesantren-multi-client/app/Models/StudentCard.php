<?php

namespace App\Models;

use App\Concerns\ScopedToClient;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class StudentCard extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'tenant_id',
        'student_id',
        'student_name_snapshot',
        'student_nis_snapshot',
        'card_number',
        'qr_token',
        'status',
        'issued_at',
        'expires_at',
        'revoked_at',
        'revoked_reason',
        'qr_code',
    ];

    protected $casts = [
        'issued_at' => 'datetime',
        'expires_at' => 'datetime',
        'revoked_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (StudentCard $card): void {
            $tenantId = $card->tenant_id ?: $card->client_id ?: ScopedToClient::currentClientId();
            $card->tenant_id = (int) $tenantId;
            $card->client_id = (int) $tenantId;
        });

        static::addGlobalScope('tenant', function (Builder $builder): void {
            $tenantId = ScopedToClient::currentClientId();
            $builder->where(
                $builder->getModel()->getTable().'.tenant_id',
                $tenantId
            );
        });
    }

    public function getQrTokenAttribute(): ?string
    {
        return $this->attributes['qr_code'] ?? null;
    }

    public function setQrTokenAttribute(?string $value): void
    {
        $this->attributes['qr_code'] = $value;
        if (Schema::hasColumn($this->getTable(), 'qr_token')) {
            $this->attributes['qr_token'] = $value;
        }
    }

    public function getStatusAttribute(): string
    {
        return $this->revoked_at === null ? 'active' : 'revoked';
    }

    public function isUsable(): bool
    {
        if ($this->status !== 'active') {
            return false;
        }

        if ($this->expires_at !== null && $this->expires_at->isPast()) {
            return false;
        }

        return true;
    }

    public function displayStudentName(): string
    {
        return $this->student_name_snapshot ?: "Santri #{$this->student_id}";
    }

    public function displayStudentNis(): string
    {
        return $this->student_nis_snapshot ?: '-';
    }
}
