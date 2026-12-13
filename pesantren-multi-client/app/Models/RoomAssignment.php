<?php

namespace App\Models;

use App\Concerns\ScopedToClient;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RoomAssignment extends Model
{
    use ScopedToClient;

    public const STATUS_ACTIVE = 'active';

    public const STATUS_ENDED = 'ended';

    protected $fillable = [
        'client_id', 'student_id', 'student_name_snapshot', 'room_id',
        'status', 'start_date', 'end_date', 'assigned_by',
    ];

    protected $casts = ['start_date' => 'date', 'end_date' => 'date'];

    protected static function booted(): void
    {
        static::saving(function (self $a): void {
            $a->active_student_id = $a->status === self::STATUS_ACTIVE ? $a->student_id : null;
        });
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }
}
