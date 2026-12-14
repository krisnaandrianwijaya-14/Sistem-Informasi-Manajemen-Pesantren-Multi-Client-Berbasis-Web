<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientUser extends Model
{
    protected $table = 'client_user';

    protected $fillable = [
        'client_id',
        'user_id',
        'role',
    ];
}
