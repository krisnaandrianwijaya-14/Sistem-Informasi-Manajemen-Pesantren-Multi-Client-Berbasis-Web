<?php

namespace App\Models;

use App\Concerns\ScopedToClient;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LeaveRequest extends Model
{
    use HasFactory;

    public const STATUS_SUBMITTED = 'submitted';

    public const STATUS_REVIEWED = 'reviewed';

    public const STATUS_APPROVED = 'approved';

    public const STATUS_VALIDATED_KAMTIB = 'validated_kamtib';

    public const STATUS_RETURNED = 'returned';

    public const STATUS_REJECTED = 'rejected';

    public const STATUS_CANCELLED = 'cancelled';

    protected $fillable = [
        'client_id',
        'tenant_id',
        'requested_by',
        'type',
        'student_id',
        'student_name_snapshot',
        'student_nis_snapshot',
        'guardian_user_id',
        'permit_code',
        'leave_type',
        'destination',
        'reason',
        'start_at',
        'end_at',
        'status',
        'reviewed_by',
        'reviewed_at',
        'approved_by',
        'approved_at',
        'validated_by',
        'validated_at',
        'returned_at',
        'rejection_reason',
    ];

    protected $casts = [
        'start_at' => 'datetime',
        'end_at' => 'datetime',
        'reviewed_at' => 'datetime',
        'approved_at' => 'datetime',
        'validated_at' => 'datetime',
        'returned_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (LeaveRequest $leave): void {
            $tenantId = $leave->tenant_id ?: $leave->client_id ?: ScopedToClient::currentClientId();
            $leave->tenant_id = (int) $tenantId;
            $leave->client_id = (int) $tenantId;
        });

        static::addGlobalScope('tenant', function (Builder $builder): void {
            $tenantId = ScopedToClient::currentClientId();
            $builder->where(
                $builder->getModel()->getTable().'.tenant_id',
                $tenantId
            );
        });
    }

    public function actions(): HasMany
    {
        return $this->hasMany(LeaveAction::class)->orderBy('id');
    }

    public function displayStudentName(): string
    {
        return $this->student_name_snapshot ?: "Santri #{$this->student_id}";
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_SUBMITTED => 'Diajukan Wali',
            self::STATUS_REVIEWED => 'Direview Wali Asrama',
            self::STATUS_APPROVED => 'Disetujui Pengasuh',
            self::STATUS_VALIDATED_KAMTIB => 'Divalidasi Kamtib (Keluar)',
            self::STATUS_RETURNED => 'Sudah Kembali',
            self::STATUS_REJECTED => 'Ditolak',
            self::STATUS_CANCELLED => 'Dibatalkan',
            default => ucfirst($this->status),
        };
    }

    public function isValidForGateExit(): bool
    {
        if (! in_array($this->status, [self::STATUS_APPROVED, self::STATUS_VALIDATED_KAMTIB], true)) {
            return false;
        }

        return now()->betweenIncluded($this->start_at->copy()->subMinutes(30), $this->end_at);
    }
}
