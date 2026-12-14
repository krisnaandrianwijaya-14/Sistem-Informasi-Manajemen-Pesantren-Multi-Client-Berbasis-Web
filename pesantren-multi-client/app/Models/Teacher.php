<?php

namespace App\Models;

use App\Concerns\ScopedToClient;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Teacher extends Model
{
    use ScopedToClient, SoftDeletes;

    protected $table = 'teachers';

    protected $fillable = [
        'client_id',
        'tenant_id',
        'user_id',
        'nip',
        'full_name',
        'email',
        'phone_number',
        'status_note',
    ];

    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }
}