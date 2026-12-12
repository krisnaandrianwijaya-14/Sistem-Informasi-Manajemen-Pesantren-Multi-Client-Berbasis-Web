<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;


class Client extends Model
{
    protected $fillable = [
        'name', 'slug', 'address', 'city', 'estimated_students', 'active_modules', 'status',
        'nsp',
'address',
'city',
'estimated_students',
'pic_name',
'pic_position',
'pic_phone',
'pic_email',
'trial_ends_at',
'subscription_ends_at',
'rejection_reason',
    ];

    protected $casts = [
        'active_modules' => 'array',
        'trial_ends_at' => 'datetime',
        'subscription_ends_at' => 'datetime',
        'estimated_students' => 'integer',
    ];

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class)->withPivot('role')->withTimestamps();
    }

    public function payments()
{
    return $this->hasMany(SubscriptionPayment::class);
}

public function hasValidSubscription(): bool
{
    if ($this->status === 'trial') {
        return $this->trial_ends_at !== null && $this->trial_ends_at->isFuture();
    }

    if ($this->status === 'active') {
        return $this->subscription_ends_at === null || $this->subscription_ends_at->isFuture();
    }

    return false;
}
}
