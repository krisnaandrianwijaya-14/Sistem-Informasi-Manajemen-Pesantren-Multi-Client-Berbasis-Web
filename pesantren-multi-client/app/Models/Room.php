<?php

namespace App\Models;

use App\Concerns\ScopedToClient;
use DomainException;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Room extends Model
{
    use HasFactory;
    use ScopedToClient;
    use SoftDeletes;

    protected $fillable = [
        'client_id',
        'dormitory_id',
        'number',
        'floor',
        'capacity',
        'status',
        'notes',
    ];

    protected $casts = [
        'floor' => 'integer',
        'capacity' => 'integer',
    ];

    protected static function booted(): void
    {
        static::deleting(function (Room $room): void {
            if ($room->activeAssignments()->exists()) {
                throw new DomainException(
                    "Kamar {$room->number} masih memiliki santri aktif dan tidak boleh dihapus."
                );
            }
        });
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(RoomAssignment::class);
    }

    public function activeAssignments(): HasMany
    {
        return $this->assignments()->where('status', RoomAssignment::STATUS_ACTIVE);
    }

    public function dormitory(): BelongsTo
    {
        return $this->belongsTo(Dormitory::class);
    }
}
