<?php

namespace App\Models;

use App\Concerns\ScopedToClient;
use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    use ScopedToClient;

    protected $table = 'subjects';

    protected $fillable = ['client_id', 'name', 'code'];

    public function schedules()
    {
        return $this->hasMany(Schedule::class, 'subject_id');
    }
}