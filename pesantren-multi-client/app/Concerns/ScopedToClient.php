<?php

namespace App\Concerns;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

trait ScopedToClient
{
    public static function currentClientId(): int
    {
        if (app()->bound('current_client_id')) {
            return (int) app('current_client_id');
        }

        $user = auth()->user();
        if ($user && isset($user->client_id) && $user->client_id) {
            return (int) $user->client_id;
        }

        if (session()->has('client_id')) {
            return (int) session('client_id');
        }

        return 1;
    }

    public static function bootScopedToClient(): void
    {
        static::creating(function (Model $model): void {
            if (empty($model->getAttribute('client_id'))) {
                $model->setAttribute('client_id', static::currentClientId());
            }
        });

        static::addGlobalScope('client', function (Builder $builder): void {
            $table = $builder->getModel()->getTable();
            $builder->where("{$table}.client_id", static::currentClientId());
        });
    }
}
