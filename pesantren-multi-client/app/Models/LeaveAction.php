<?php

namespace App\Models;

use App\Concerns\ScopedToClient;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use LogicException;

class LeaveAction extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'client_id',
        'tenant_id',
        'leave_request_id',
        'actor_id',
        'actor_role',
        'action',
        'from_status',
        'to_status',
        'notes',
        'note',
        'created_at',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (LeaveAction $action): void {
            $tenantId = $action->tenant_id ?: $action->client_id ?: ScopedToClient::currentClientId();
            $action->tenant_id = (int) $tenantId;
            $action->client_id = (int) $tenantId;
        });

        static::addGlobalScope('tenant', function (Builder $builder): void {
            $tenantId = ScopedToClient::currentClientId();
            $builder->where(
                $builder->getModel()->getTable().'.tenant_id',
                $tenantId
            );
        });

        static::updating(function (): void {
            throw new LogicException('Audit trail leave_actions bersifat append-only dan tidak dapat diubah.');
        });

        static::deleting(function (): void {
            throw new LogicException('Audit trail leave_actions bersifat append-only dan tidak dapat dihapus.');
        });
    }

    public function leaveRequest(): BelongsTo
    {
        return $this->belongsTo(LeaveRequest::class);
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id');
    }
}
