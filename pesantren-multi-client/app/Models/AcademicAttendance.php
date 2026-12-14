<?php

namespace App\Models;

use App\Concerns\ScopedToClient;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AcademicAttendance extends Model
{
    use HasFactory, ScopedToClient;

    protected $fillable = [
        'client_id',
        'schedule_id',
        'student_id',
        'class_id',
        'status',
        'date',
        'notes',
        'note',
        'recorded_by',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $attendance): void {
            if (empty($attendance->class_id)) {
                $attendance->class_id = $attendance->schedule?->class_id
                    ?? $attendance->student?->class_id
                    ?? 0;
            }

            if (empty($attendance->recorded_by) && auth()->check()) {
                $attendance->recorded_by = auth()->id();
            }
        });
    }

    public function setStatusAttribute(?string $value): void
    {
        $map = [
            'hadir' => 'present',
            'izin' => 'permission',
            'sakit' => 'sick',
            'alpa' => 'absent',
        ];

        $normalized = strtolower((string) $value);
        $this->attributes['status'] = $map[$normalized] ?? $normalized;
    }

    public function setNoteAttribute(?string $value): void
    {
        $this->attributes['notes'] = $value;
    }

    public function getNoteAttribute(): ?string
    {
        return $this->attributes['notes'] ?? null;
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class)->withoutGlobalScopes();
    }

    public function schedule(): BelongsTo
    {
        return $this->belongsTo(Schedule::class)->withoutGlobalScopes();
    }

    public function classRoom(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class, 'class_id')->withoutGlobalScopes();
    }
}