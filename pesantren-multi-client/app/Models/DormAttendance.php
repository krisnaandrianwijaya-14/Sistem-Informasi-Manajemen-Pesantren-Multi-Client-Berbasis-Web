<?php

namespace App\Models;

use App\Concerns\ScopedToClient;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DormAttendance extends Model
{
    use HasFactory;
    use ScopedToClient;

    protected $fillable = [
        'client_id',
        'tenant_id',
        'student_id',
        'student_name_snapshot',
        'room_id',
        'session',
        'status',
        'date',
        'notes',
        'recorded_by',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    protected static function booted(): void
    {
        static::creating(function (DormAttendance $attendance): void {
            $tenantId = $attendance->tenant_id ?: $attendance->client_id ?: ScopedToClient::currentClientId();
            $attendance->tenant_id = (int) $tenantId;
            $attendance->client_id = (int) $tenantId;
        });

        static::addGlobalScope('tenant', function (Builder $builder): void {
            $tenantId = ScopedToClient::currentClientId();
            $builder->where(
                $builder->getModel()->getTable().'.tenant_id',
                $tenantId
            );
        });
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function displayStudentName(): string
    {
        return $this->student_name_snapshot ?: "Santri #{$this->student_id}";
    }
}
