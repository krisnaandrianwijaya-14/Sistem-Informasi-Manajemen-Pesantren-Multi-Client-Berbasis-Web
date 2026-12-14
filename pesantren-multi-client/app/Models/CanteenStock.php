<?php

namespace App\Models;

use App\Concerns\ScopedToClient;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class CanteenStock extends Model
{
    protected $fillable = [
        'tenant_id',
        'category',
        'name',
        'initial_stock',
        'stock',
    ];

    protected $casts = [
        'initial_stock' => 'integer',
        'stock' => 'integer',
    ];

    protected static function booted(): void
    {
        static::creating(function (CanteenStock $stock): void {
            $tenantId = $stock->tenant_id ?: ScopedToClient::currentClientId();
            $stock->tenant_id = (int) $tenantId;
        });

        static::addGlobalScope('tenant', function (Builder $builder): void {
            $builder->where(
                $builder->getModel()->getTable().'.tenant_id',
                ScopedToClient::currentClientId()
            );
        });
    }
}
