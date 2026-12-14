<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property Carbon|null $email_verified_at
 * @property string $password
 * @property string|null $two_factor_secret
 * @property string|null $two_factor_recovery_codes
 * @property Carbon|null $two_factor_confirmed_at
 * @property string|null $remember_token
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['name', 'email', 'password', 'role', 'status', 'client_id', 'email_verified_at'])]
#[Hidden(['password', 'two_factor_secret', 'two_factor_recovery_codes', 'remember_token'])]
class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function initials(): string
    {
        $initials = Str::initials($this->name, true);

        return Str::length($initials) > 1
            ? Str::substr($initials, 0, 1).Str::substr($initials, -1)
            : $initials;
    }

    public function clients(): BelongsToMany
    {
        return $this->belongsToMany(Client::class)
            ->withPivot('role')
            ->withTimestamps();
    }

    public function hasAccessToClient(int $clientId): bool
    {
        if (in_array($this->role, ['platform_admin', 'finance_admin', 'support_specialist', 'saas_auditor'], true)) {
            return true;
        }

        return $this->clients()->where('clients.id', $clientId)->exists();
    }

    public function defaultClientSlug(): ?string
    {
        return $this->clients()->value('slug');
    }

    public function roleForClient(\App\Models\Client $client): ?string
    {
        $membership = $this->clients()
            ->where('clients.id', $client->id)
            ->first();

        if (! $membership) {
            return null;
        }

        return $membership->pivot->role ?: $this->role;
    }

    public function hasClientRole(\App\Models\Client $client, string|array $roles): bool
    {
        $currentRole = $this->roleForClient($client);

        if (! $currentRole) {
            return false;
        }

        return in_array($currentRole, (array) $roles, true);
    }
}